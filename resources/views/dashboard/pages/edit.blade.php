<x-app-layout :title="'Edit — ' . $page->title">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-brand-600 hover:underline">&larr; Kembali ke Dashboard</a>
            <h1 class="mt-1 text-xl font-bold text-ink">Edit Micro-Site: {{ $page->title }}</h1>
            <p class="text-xs text-ink-muted">Kategori: <strong>{{ $page->type->label() }}</strong> &bull; Paket: <strong>{{ $page->plan_tier->label() }}</strong></p>
        </div>
        <div class="flex gap-2">
            <x-button :href="$page->publicUrl()" target="_blank" rel="noopener" variant="secondary" size="sm">Buka Halaman Live</x-button>
            <x-button :href="route('dashboard.pages.analytics', $page)" variant="secondary" size="sm">Analitik &amp; QR</x-button>
        </div>
    </div>

    @include('dashboard.pages._form', [
        'mode' => 'edit',
        'action' => route('dashboard.pages.update', $page),
        'page' => $page,
        'initialType' => $page->type->value,
        'initialTheme' => old('theme', $page->theme),
        'initialSlug' => old('slug', $page->slug),
        'initialTitle' => old('title', $page->title),
        'initialMeta' => old('meta_description', $page->meta_description ?? ''),
        'initialActive' => (bool) old('is_active', $page->is_active),
        'initialIndexable' => (bool) old('is_indexable', $page->is_indexable),
        'initialPayload' => old('payload')
            ? (is_string(old('payload')) ? (json_decode(old('payload'), true) ?: ($page->payload ?? [])) : old('payload'))
            : ($page->payload ?? []),
        'templatesByType' => $templatesByType,
        'defaultPayloads' => [],
        'pageTypes' => [$page->type],
        'audioPresets' => $audioPresets,
    ])
</x-app-layout>
