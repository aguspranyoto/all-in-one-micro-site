<x-app-layout title="Buat Halaman Baru">
    <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-brand-600 hover:underline">&larr; Kembali ke Dashboard</a>
        <h1 class="mt-1 text-xl font-bold text-ink">Buat Micro-Site Baru</h1>
        <p class="text-sm text-ink-muted">Pilih kategori, tentukan tautan slug, atur konten, dan lihat pratinjau langsung sebelum terbit.</p>
    </div>

    @include('dashboard.pages._form', [
        'mode' => 'create',
        'action' => route('dashboard.pages.store'),
        'page' => null,
        'initialType' => old('type', $initialType),
        'initialTheme' => old('theme', $initialTheme),
        'initialSlug' => old('slug', ''),
        'initialTitle' => old('title', ''),
        'initialMeta' => old('meta_description', ''),
        'initialActive' => (bool) old('is_active', true),
        'initialIndexable' => (bool) old('is_indexable', true),
        'initialPayload' => old('payload')
            ? (is_string(old('payload')) ? (json_decode(old('payload'), true) ?: ($defaultPayloads[old('type', $initialType)] ?? [])) : old('payload'))
            : ($defaultPayloads[$initialType] ?? []),
        'templatesByType' => $templatesByType,
        'defaultPayloads' => $defaultPayloads,
        'pageTypes' => $pageTypes,
        'audioPresets' => $audioPresets,
    ])
</x-app-layout>
