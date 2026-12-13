<x-layouts.marketing
    title="Katalog Template Micro-Site — slira.id"
    description="Pratinjau langsung 18 desain template micro-site slira.id untuk Sales Portfolio, Undangan Pernikahan, Links Hub Masjid & UMKM, Digital Menu, Freelancer CV, dan Promo Landing."
>
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-ink">Katalog Template Micro-Site</h1>
                <p class="mt-2 text-base text-ink-muted">Setiap template dirancang dengan karakter visual berbeda dan dapat dicoba pratinjaunya langsung.</p>
            </div>
            <x-button :href="auth()->check() ? route('dashboard.pages.create') : route('register')" variant="cta">
                Buat Halaman Sekarang
            </x-button>
        </div>

        {{-- Filter Chips --}}
        <div class="mt-8 flex flex-wrap gap-2">
            <a href="{{ route('marketing.templates') }}"
               class="inline-flex min-h-[40px] items-center rounded-full border px-4 text-xs font-semibold transition-colors {{ $selectedType === null ? 'border-brand-600 bg-brand-600 text-white' : 'border-line bg-surface text-ink-secondary hover:bg-surface-muted' }}">
                Semua Kategori
            </a>
            @foreach($pageTypes as $type)
                <a href="{{ route('marketing.templates', ['type' => $type->value]) }}"
                   class="inline-flex min-h-[40px] items-center rounded-full border px-4 text-xs font-semibold transition-colors {{ $selectedType === $type->value ? 'border-brand-600 bg-brand-600 text-white' : 'border-line bg-surface text-ink-secondary hover:bg-surface-muted' }}">
                    {{ $type->shortLabel() }}
                </a>
            @endforeach
        </div>

        {{-- Template Grid --}}
        <div class="mt-10 space-y-12">
            @foreach($pageTypes as $type)
                @if($selectedType === null || $selectedType === $type->value)
                    @php $themes = $templates[$type->value] ?? []; @endphp
                    <section>
                        <div class="mb-4 flex items-baseline justify-between gap-4 border-b border-line pb-3">
                            <div>
                                <h2 class="text-xl font-bold text-ink">{{ $type->label() }}</h2>
                                <p class="text-sm text-ink-muted">{{ $type->description() }}</p>
                            </div>
                            <span class="text-xs font-semibold text-ink-muted shrink-0">{{ count($themes) }} desain</span>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($themes as $themeKey => $meta)
                                <div class="group overflow-hidden rounded-[var(--radius-card)] border border-line bg-surface shadow-[var(--shadow-card)] flex flex-col justify-between">
                                    <div>
                                        {{-- Visual Swatch Preview --}}
                                        <div class="relative h-40 p-5 flex flex-col justify-between border-b border-line"
                                             style="background-color: {{ $meta['preview_bg'] ?? '#F8FAFC' }}; color: {{ $meta['preview_ink'] ?? '#0F172A' }};">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="inline-flex h-2.5 w-10 rounded-full" style="background-color: {{ $meta['default_accent'] ?? '#2563EB' }};"></span>
                                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ ($meta['tier'] ?? 'free') === 'premium' ? 'bg-amber-500/20 text-amber-300 border border-amber-400/30' : 'bg-emerald-600 text-white' }}">
                                                    {{ ($meta['tier'] ?? 'free') === 'premium' ? 'Premium' : 'Gratis' }}
                                                </span>
                                            </div>
                                            <div>
                                                <p class="text-lg font-extrabold leading-tight">{{ $meta['label'] }}</p>
                                                <p class="mt-1 text-xs opacity-80 font-mono">{{ $themeKey }}</p>
                                            </div>
                                        </div>

                                        <div class="p-5">
                                            <h3 class="text-base font-bold text-ink">{{ $meta['label'] }}</h3>
                                            <p class="mt-1.5 text-sm text-ink-muted leading-relaxed">{{ $meta['tagline'] ?? '' }}</p>
                                        </div>
                                    </div>

                                    <div class="px-5 pb-5 flex items-center gap-2">
                                        <x-button :href="route('marketing.templates.preview', [$type->value, $themeKey])" variant="secondary" size="sm" class="flex-1">
                                            Pratinjau Live
                                        </x-button>
                                        <x-button :href="auth()->check() ? route('dashboard.pages.create', ['type' => $type->value, 'theme' => $themeKey]) : route('register')" variant="primary" size="sm" class="flex-1">
                                            Pakai Desain
                                        </x-button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        </div>
    </section>
</x-layouts.marketing>
