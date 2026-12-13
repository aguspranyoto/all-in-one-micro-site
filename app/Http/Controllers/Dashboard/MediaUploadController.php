<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadMediaRequest;
use App\Models\Page;
use App\Models\PageMedia;
use App\Services\MediaOptimizerService;
use App\Services\PlanQuotaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class MediaUploadController extends Controller
{
    public function __construct(
        private readonly MediaOptimizerService $optimizer,
        private readonly PlanQuotaService $quotas,
    ) {}

    public function store(UploadMediaRequest $request): JsonResponse
    {
        $user = $request->user();
        $page = null;

        if ($pageId = $request->integer('page_id')) {
            $page = Page::query()->findOrFail($pageId);
            Gate::authorize('update', $page);
        }

        $kind = (string) $request->input('kind', 'image');

        if ($kind === 'pdf') {
            $media = $this->optimizer->storeCvPdf($request->file('file'), $user, $page);
        } else {
            $maxPhotos = $this->quotas->maxPhotosForPage($page, $user);
            $currentCount = PageMedia::query()
                ->where('user_id', $user->id)
                ->when($page, fn ($q) => $q->where('page_id', $page->id))
                ->where('mime_type', 'image/webp')
                ->count();

            if ($currentCount >= $maxPhotos) {
                return response()->json([
                    'message' => "Kuota unggahan foto ({$maxPhotos} foto) untuk halaman ini sudah tercapai. Hapus foto lama atau upgrade paket.",
                ], 422);
            }

            $media = $this->optimizer->storeOptimizedImage($request->file('file'), $user, $page);
        }

        return response()->json([
            'id' => $media->id,
            'disk_path' => $media->disk_path,
            'url' => $media->publicUrl(),
            'mime_type' => $media->mime_type,
            'size_bytes' => $media->size_bytes,
        ], 201);
    }

    public function destroy(PageMedia $media): JsonResponse
    {
        Gate::authorize('delete', $media);

        $this->optimizer->deleteMedia($media);

        return response()->json(['deleted' => true]);
    }
}
