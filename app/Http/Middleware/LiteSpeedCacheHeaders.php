<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Page;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LiteSpeedCacheHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        if ($request->isMethod('GET') && Auth::guest() && $response->getStatusCode() === 200) {
            $page = $request->attributes->get('resolved_page');

            if ($page instanceof Page) {
                $maxAge = $page->type->hasPublicForm() ? 300 : 3600;
                $response->headers->set('X-LiteSpeed-Cache-Control', "public, max-age={$maxAge}");
                $response->headers->set('X-LiteSpeed-Tag', "page_{$page->id},slug_{$page->slug}");
                $response->headers->set('Vary', 'Accept-Encoding');

                return $response;
            }
        }

        $response->headers->set('X-LiteSpeed-Cache-Control', 'no-cache');

        return $response;
    }
}
