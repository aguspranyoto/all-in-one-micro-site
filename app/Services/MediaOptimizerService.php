<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Page;
use App\Models\PageMedia;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Laravel\Facades\Image;
use Throwable;

class MediaOptimizerService
{
    public const MAX_WEBP_BYTES = 256_000; // 250 KB

    public const MAX_PDF_BYTES = 2_097_152; // 2 MB

    public function storeOptimizedImage(UploadedFile $file, User $user, ?Page $page = null): PageMedia
    {
        $realPath = $file->getRealPath();
        if (! $realPath || ! is_file($realPath)) {
            throw ValidationException::withMessages(['file' => 'File gambar tidak dapat dibaca.']);
        }

        // Tolak SVG secara eksplisit bahkan jika ekstensi dipalsukan
        $mime = strtolower((string) $file->getMimeType());
        if (str_contains($mime, 'svg') || ! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw ValidationException::withMessages(['file' => 'Hanya gambar JPG, PNG, atau WebP yang diizinkan. Format SVG ditolak demi keamanan.']);
        }

        try {
            $image = Image::decodePath($realPath);
        } catch (Throwable) {
            throw ValidationException::withMessages(['file' => 'File gambar rusak atau tidak valid.']);
        }

        $image->scaleDown(width: 1200, height: 1200);
        $encoded = $this->encodeUnderLimit($image);

        if (strlen($encoded) > self::MAX_WEBP_BYTES) {
            $image->scaleDown(width: 900, height: 900);
            $encoded = $this->encodeUnderLimit($image);
        }

        if (strlen($encoded) > self::MAX_WEBP_BYTES) {
            throw ValidationException::withMessages([
                'file' => 'Ukuran gambar setelah kompresi WebP masih melebihi 250 KB. Gunakan gambar dengan detail/resolusi lebih ringan.',
            ]);
        }

        $folder = $page ? "pages/{$page->id}" : "pages/u{$user->id}";
        $diskPath = "{$folder}/".Str::uuid()->toString().'.webp';

        Storage::disk('public')->put($diskPath, $encoded);

        return PageMedia::create([
            'user_id' => $user->id,
            'page_id' => $page?->id,
            'disk_path' => $diskPath,
            'mime_type' => 'image/webp',
            'size_bytes' => strlen($encoded),
        ]);
    }

    public function storeCvPdf(UploadedFile $file, User $user, ?Page $page = null): PageMedia
    {
        $realPath = $file->getRealPath();
        if (! $realPath || ! is_file($realPath)) {
            throw ValidationException::withMessages(['file' => 'File PDF tidak dapat dibaca.']);
        }

        $size = (int) $file->getSize();
        if ($size <= 0 || $size > self::MAX_PDF_BYTES) {
            throw ValidationException::withMessages(['file' => 'Ukuran CV PDF maksimal 2 MB.']);
        }

        // Verifikasi magic bytes %PDF
        $handle = fopen($realPath, 'rb');
        $header = $handle ? fread($handle, 4) : '';
        if ($handle) {
            fclose($handle);
        }

        if ($header !== '%PDF') {
            throw ValidationException::withMessages(['file' => 'File yang diunggah bukan dokumen PDF yang valid.']);
        }

        $folder = $page ? "pages/{$page->id}/cv" : "pages/u{$user->id}/cv";
        $diskPath = "{$folder}/".Str::uuid()->toString().'.pdf';

        Storage::disk('public')->putFileAs($folder, $file, basename($diskPath));

        return PageMedia::create([
            'user_id' => $user->id,
            'page_id' => $page?->id,
            'disk_path' => $diskPath,
            'mime_type' => 'application/pdf',
            'size_bytes' => $size,
        ]);
    }

    public function deleteMedia(PageMedia $media): void
    {
        if (Storage::disk('public')->exists($media->disk_path)) {
            Storage::disk('public')->delete($media->disk_path);
        }

        $media->delete();
    }

    private function encodeUnderLimit(mixed $image): string
    {
        $quality = 82;
        $binary = '';

        do {
            $binary = (string) $image->encode(new WebpEncoder(quality: $quality, strip: true));
            $quality -= 8;
        } while (strlen($binary) > self::MAX_WEBP_BYTES && $quality >= 42);

        return $binary;
    }
}
