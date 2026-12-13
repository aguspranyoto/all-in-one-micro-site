<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Page;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class LiteSpeedPurgeService
{
    public function forgetPageCache(Page $page, ?string $previousSlug = null): void
    {
        Cache::forget("page:slug:{$page->slug}");

        if ($previousSlug && $previousSlug !== $page->slug) {
            Cache::forget("page:slug:{$previousSlug}");
        }
    }

    public function attachPurgeHeader(Response $response, Page $page): Response
    {
        $response->headers->set('X-LiteSpeed-Purge', "tag=page_{$page->id}");

        return $response;
    }
}
