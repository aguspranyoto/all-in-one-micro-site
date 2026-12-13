<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\LiteSpeedPurgeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPageController extends Controller
{
    public function __construct(
        private readonly LiteSpeedPurgeService $purge,
    ) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');

        $pages = Page::query()
            ->with('user:id,name,email')
            ->withSum('analytics as total_views', 'views_count')
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q): void {
                $sub->where('slug', 'like', "%{$q}%")
                    ->orWhere('title', 'like', "%{$q}%");
            }))
            ->when(PageType::tryFrom($type) !== null, fn ($query) => $query->where('type', $type))
            ->when($status === 'suspended', fn ($query) => $query->where('is_suspended', true))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true)->where('is_suspended', false))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.pages', [
            'pages' => $pages,
            'pageTypes' => PageType::cases(),
            'q' => $q,
            'selectedType' => $type,
            'selectedStatus' => $status,
        ]);
    }

    public function toggleSuspend(Page $page): RedirectResponse
    {
        $page->update(['is_suspended' => ! $page->is_suspended]);
        $this->purge->forgetPageCache($page);

        $msg = $page->is_suspended
            ? "Halaman /{$page->slug} berhasil di-takedown (suspend) dan cache dibersihkan."
            : "Suspensi halaman /{$page->slug} telah dicabut.";

        $response = back()->with('success', $msg);

        return $this->purge->attachPurgeHeader($response, $page);
    }
}
