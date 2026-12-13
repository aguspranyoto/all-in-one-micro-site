<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Page;
use App\Models\PageMedia;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupOrphanMediaCommand extends Command
{
    protected $signature = 'media:cleanup-orphans';

    protected $description = 'Delete uploaded media files older than 24 hours that are no longer referenced by any page.';

    public function handle(): int
    {
        $referenced = [];

        Page::withTrashed()
            ->select(['id', 'og_image', 'payload'])
            ->chunkById(200, function ($pages) use (&$referenced): void {
                foreach ($pages as $page) {
                    if ($page->og_image) {
                        $referenced[$page->og_image] = true;
                    }
                    $payload = $page->payload ?? [];
                    array_walk_recursive($payload, static function (mixed $val) use (&$referenced): void {
                        if (is_string($val) && str_starts_with($val, 'pages/')) {
                            $referenced[$val] = true;
                        }
                    });
                }
            });

        $deleted = 0;

        PageMedia::query()
            ->where('created_at', '<', now()->subDay())
            ->chunkById(200, function ($items) use ($referenced, &$deleted): void {
                foreach ($items as $media) {
                    if (! isset($referenced[$media->disk_path])) {
                        if (Storage::disk('public')->exists($media->disk_path)) {
                            Storage::disk('public')->delete($media->disk_path);
                        }
                        $media->delete();
                        $deleted++;
                    }
                }
            });

        $this->info("Cleaned up {$deleted} orphan media file(s).");

        return self::SUCCESS;
    }
}
