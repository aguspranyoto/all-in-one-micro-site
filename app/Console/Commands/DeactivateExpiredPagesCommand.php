<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Page;
use App\Services\LiteSpeedPurgeService;
use Illuminate\Console\Command;

class DeactivateExpiredPagesCommand extends Command
{
    protected $signature = 'pages:deactivate-expired';

    protected $description = 'Deactivate paid micro-sites whose expires_at timestamp has passed and purge cache.';

    public function handle(LiteSpeedPurgeService $purge): int
    {
        $count = 0;

        Page::query()
            ->where('is_active', true)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->chunkById(200, function ($pages) use ($purge, &$count): void {
                foreach ($pages as $page) {
                    $page->update(['is_active' => false]);
                    $purge->forgetPageCache($page);
                    $count++;
                }
            });

        $this->info("Deactivated {$count} expired page(s).");

        return self::SUCCESS;
    }
}
