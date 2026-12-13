@props([
    'page',
    'isPreview' => false,
    'bodyClass' => 'bg-white text-slate-900',
    'fonts' => 'Plus+Jakarta+Sans:wght@400;500;600;700;800',
])
@php
    $accent = $page->accentColor();
    $robots = $isPreview ? 'noindex, nofollow' : ($page->shouldBeIndexed() ? 'index, follow' : 'noindex, nofollow');
    $canonical = $isPreview ? url()->current() : $page->publicUrl();
    $fallbackDesc = $page->type->label() . ' — ' . $page->title . ' di slira.id';
    $ogType = match ($page->type) {
        \App\Enums\PageType::SALES_PORTFOLIO, \App\Enums\PageType::FREELANCER_CV => 'profile',
        \App\Enums\PageType::PROMO_LANDING => 'product',
        default => 'website',
    };
@endphp
<!DOCTYPE html>
<html lang="id" style="--accent: {{ $accent }};">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-head
        :title="$page->title"
        :description="$page->meta_description ?: $fallbackDesc"
        :canonical="$canonical"
        :robots="$robots"
        :ogType="$ogType"
        :ogImage="$page->ogImageUrl()"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family={{ $fonts }}&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(!$isPreview)
        <x-json-ld :page="$page" />
    @endif
</head>
<body class="min-h-screen antialiased {{ $bodyClass }}">
    @if($isPreview)
        <div class="sticky top-0 z-50 flex flex-wrap items-center justify-between gap-2 bg-slate-900 px-4 py-2.5 text-xs text-white shadow">
            <span>Mode Pratinjau Template — <strong>{{ $page->type->shortLabel() }}</strong> ({{ $page->theme }})</span>
            <div class="flex items-center gap-2">
                <a href="{{ route('marketing.templates') }}" class="rounded-md border border-white/25 px-3 py-1 font-semibold hover:bg-white/10">Semua Template</a>
                <a href="{{ auth()->check() ? route('dashboard.pages.create', ['type' => $page->type->value, 'theme' => $page->theme]) : route('register') }}"
                   class="rounded-md bg-cta-600 px-3 py-1 font-semibold text-white hover:bg-cta-700">Gunakan Template Ini</a>
            </div>
        </div>
    @endif

    @if(session('public_success'))
        <div class="mx-auto max-w-xl px-4 pt-4">
            <div role="alert" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 shadow-xs">
                {{ session('public_success') }}
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="mx-auto max-w-xl px-4 pt-4">
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 shadow-xs">
                <p class="font-semibold mb-1">Mohon periksa formulir Anda:</p>
                <ul class="list-disc pl-4 space-y-0.5 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{ $slot }}

    @if(!$isPreview)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof window.sliraTrackView === 'function') {
                    window.sliraTrackView(@json($page->slug));
                }
            });
        </script>
    @endif
</body>
</html>
