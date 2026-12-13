<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PageAnalyticsService
{
    public function incrementViews(int $pageId): void
    {
        $this->atomicIncrement($pageId, 'views_count');
    }

    public function incrementWaClicks(int $pageId): void
    {
        $this->atomicIncrement($pageId, 'wa_clicks_count');
    }

    private function atomicIncrement(int $pageId, string $column): void
    {
        if (! in_array($column, ['views_count', 'wa_clicks_count'], true)) {
            return;
        }

        $date = now('Asia/Jakarta')->toDateString();
        $views = $column === 'views_count' ? 1 : 0;
        $waClicks = $column === 'wa_clicks_count' ? 1 : 0;
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement(
                "INSERT INTO page_analytics (page_id, date, views_count, wa_clicks_count)
                 VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE {$column} = {$column} + 1",
                [$pageId, $date, $views, $waClicks]
            );

            return;
        }

        DB::statement(
            "INSERT INTO page_analytics (page_id, date, views_count, wa_clicks_count)
             VALUES (?, ?, ?, ?)
             ON CONFLICT(page_id, date) DO UPDATE SET {$column} = {$column} + 1",
            [$pageId, $date, $views, $waClicks]
        );
    }
}
