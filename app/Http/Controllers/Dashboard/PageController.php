<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dashboard;

use App\Enums\PageType;
use App\Enums\PlanTier;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Page;
use App\Rules\NotReservedSlug;
use App\Services\DefaultPayloadFactory;
use App\Services\LiteSpeedPurgeService;
use App\Services\PayloadSanitizerService;
use App\Services\TemplateRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        private readonly TemplateRegistry $templates,
        private readonly PayloadSanitizerService $sanitizer,
        private readonly LiteSpeedPurgeService $purge,
    ) {}

    public function create(Request $request): View
    {
        $requestedType = PageType::tryFrom((string) $request->query('type', '')) ?? PageType::LINKS_HUB;
        $requestedTheme = (string) $request->query('theme', $requestedType->defaultTheme());
        if (! $this->templates->exists($requestedType, $requestedTheme)) {
            $requestedTheme = $requestedType->defaultTheme();
        }

        $defaultPayloads = [];
        foreach (PageType::cases() as $case) {
            $defaultPayloads[$case->value] = DefaultPayloadFactory::forType($case);
        }

        return view('dashboard.pages.create', [
            'pageTypes' => PageType::cases(),
            'initialType' => $requestedType->value,
            'initialTheme' => $requestedTheme,
            'templatesByType' => $this->templates->all(),
            'defaultPayloads' => $defaultPayloads,
            'audioPresets' => config('moderation.audio_presets', []),
        ]);
    }

    public function store(StorePageRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $type = PageType::from($validated['type']);
        $theme = $validated['theme'];

        $page = Page::create([
            'user_id' => $request->user()->id,
            'slug' => $validated['slug'],
            'type' => $type,
            'theme' => $theme,
            'plan_tier' => PlanTier::FREE,
            'title' => $validated['title'],
            'meta_description' => $validated['meta_description'] ?? null,
            'og_image' => $validated['og_image'] ?? null,
            'payload' => $this->sanitizer->normalize($type, $theme, $validated['payload']),
            'is_active' => $validated['is_active'],
            'is_indexable' => $validated['is_indexable'],
            'is_suspended' => false,
        ]);

        return redirect()->route('dashboard.pages.edit', $page)
            ->with('success', 'Halaman berhasil dibuat! Tautan Anda sekarang aktif di '.$page->publicUrl());
    }

    public function edit(Page $page): View
    {
        Gate::authorize('update', $page);

        return view('dashboard.pages.edit', [
            'page' => $page,
            'templatesByType' => [$page->type->value => $this->templates->forType($page->type)],
            'audioPresets' => config('moderation.audio_presets', []),
        ]);
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        Gate::authorize('update', $page);

        $validated = $request->validated();
        $previousSlug = $page->slug;

        $page->update([
            'slug' => $validated['slug'],
            'theme' => $validated['theme'],
            'title' => $validated['title'],
            'meta_description' => $validated['meta_description'] ?? null,
            'og_image' => $validated['og_image'] ?? null,
            'payload' => $this->sanitizer->normalize($page->type, $validated['theme'], $validated['payload']),
            'is_active' => $validated['is_active'],
            'is_indexable' => $validated['is_indexable'],
        ]);

        $this->purge->forgetPageCache($page, $previousSlug);

        $response = redirect()->route('dashboard.pages.edit', $page)
            ->with('success', 'Perubahan halaman berhasil disimpan dan dipublikasikan.');

        return $this->purge->attachPurgeHeader($response, $page);
    }

    public function toggleActive(Page $page): RedirectResponse
    {
        Gate::authorize('update', $page);

        $page->update(['is_active' => ! $page->is_active]);
        $this->purge->forgetPageCache($page);

        $status = $page->is_active ? 'diaktifkan kembali' : 'dinonaktifkan sementara';
        $response = redirect()->route('dashboard')->with('success', "Halaman /{$page->slug} berhasil {$status}.");

        return $this->purge->attachPurgeHeader($response, $page);
    }

    public function destroy(Page $page): RedirectResponse
    {
        Gate::authorize('delete', $page);

        $this->purge->forgetPageCache($page);
        $page->delete();

        $response = redirect()->route('dashboard')->with('success', "Halaman /{$page->slug} telah dihapus.");

        return $this->purge->attachPurgeHeader($response, $page);
    }

    public function analytics(Page $page): View
    {
        Gate::authorize('view', $page);

        $days = $page->plan_tier->isPaid() ? 90 : 7;
        $series = $page->analytics()
            ->where('date', '>=', now()->subDays($days - 1)->toDateString())
            ->orderBy('date')
            ->get();

        return view('dashboard.pages.analytics', [
            'page' => $page,
            'days' => $days,
            'series' => $series,
            'totalViews' => (int) $series->sum('views_count'),
            'totalWaClicks' => (int) $series->sum('wa_clicks_count'),
        ]);
    }

    public function checkSlug(Request $request): JsonResponse
    {
        $slug = Str::lower(trim((string) $request->query('slug', '')));
        $ignoreId = $request->integer('ignore_id') ?: null;

        $validator = Validator::make(
            ['slug' => $slug],
            ['slug' => ['required', 'string', new NotReservedSlug]]
        );

        if ($validator->fails()) {
            return response()->json([
                'available' => false,
                'slug' => $slug,
                'message' => $validator->errors()->first('slug'),
            ]);
        }

        $exists = Page::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        return response()->json([
            'available' => ! $exists,
            'slug' => $slug,
            'message' => $exists
                ? 'Slug ini sudah dipakai pengguna lain.'
                : 'Slug tersedia! Alamat Anda: '.url('/'.$slug),
        ]);
    }
}
