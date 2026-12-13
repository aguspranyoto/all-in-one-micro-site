@php
    $profile = (array) data_get($payload, 'profile', []);
    $products = (array) data_get($payload, 'products', []);
    $calc = (array) data_get($payload, 'calculator', []);
    $waPhone = preg_replace('/\D+/', '', (string) ($profile['whatsapp'] ?? ''));
    $firstPrice = (int) ($products[0]['price'] ?? 275000000);
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-[#F1F5F9] text-slate-900 pb-24">
    <div x-data="creditCalculator({
        price: {{ $firstPrice }},
        dpPercent: {{ (int) ($calc['default_dp_percent'] ?? 20) }},
        interestRate: {{ (float) ($calc['default_interest_rate'] ?? 5.5) }},
        tenors: {{ json_encode($calc['tenor_options'] ?? [12, 24, 36, 48, 60]) }}
    })">
        {{-- Dark Automotive Showroom Hero --}}
        <header class="bg-[#0B1324] text-white">
            <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <div class="h-20 w-20 shrink-0 overflow-hidden rounded-2xl border-2 border-white/20 shadow-lg">
                        @include('templates.partials.media-img', [
                            'path' => $profile['avatar_path'] ?? null,
                            'alt' => $profile['full_name'] ?? $page->title,
                            'fallbackText' => $profile['full_name'] ?? 'S',
                            'fallbackClass' => 'bg-slate-800 text-white text-2xl',
                        ])
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $profile['full_name'] ?? $page->title }}</h1>
                            @if(!empty($profile['is_verified_display']))
                                <span class="inline-flex items-center gap-1 rounded-full bg-sky-500/20 px-2.5 py-0.5 text-xs font-semibold text-sky-300 border border-sky-400/30">
                                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/></svg>
                                    Terverifikasi
                                </span>
                            @endif
                        </div>
                        <p class="mt-1 text-sm font-medium text-slate-300">{{ $profile['job_title'] ?? '' }} @if(!empty($profile['company'])) — {{ $profile['company'] }} @endif</p>
                        @if(!empty($profile['location']))
                            <p class="mt-1 text-xs text-slate-400">{{ $profile['location'] }}</p>
                        @endif
                    </div>
                </div>

                @if(!empty($profile['bio']))
                    <p class="mt-5 text-sm leading-relaxed text-slate-300 max-w-2xl">{{ $profile['bio'] }}</p>
                @endif

                <div class="mt-6 flex flex-wrap gap-2">
                    @if(!$isPreview && $waPhone !== '')
                        <a href="{{ route('public.vcard', $page->slug) }}" class="inline-flex min-h-[40px] items-center rounded-xl border border-white/20 bg-white/10 px-4 text-xs font-semibold text-white hover:bg-white/20 transition">
                            Unduh Kartu Kontak (.vcf)
                        </a>
                    @endif
                    @if(!empty($calc['enabled']))
                        <a href="#simulasi-kredit" class="inline-flex min-h-[40px] items-center rounded-xl px-4 text-xs font-semibold text-white transition" style="background-color: var(--accent);">
                            Hitung Simulasi Cicilan
                        </a>
                    @endif
                    @foreach((array) ($profile['social_links'] ?? []) as $social)
                        @if(!empty($social['url']))
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[40px] items-center rounded-xl border border-white/15 px-3.5 text-xs font-medium text-slate-200 hover:bg-white/10 capitalize">
                                {{ $social['platform'] ?? 'Tautan' }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-3xl px-4 py-8 sm:px-6 space-y-8">
            {{-- Showroom Catalog --}}
            @if(count($products) > 0)
                <section>
                    <div class="mb-4 flex items-baseline justify-between">
                        <h2 class="text-xl font-extrabold text-slate-900">Katalog Unit &amp; Promo</h2>
                        <span class="text-xs font-medium text-slate-500">{{ count($products) }} pilihan</span>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        @foreach($products as $prod)
                            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs flex flex-col justify-between">
                                <div>
                                    <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                                        @include('templates.partials.media-img', [
                                            'path' => $prod['image_path'] ?? null,
                                            'alt' => $prod['name'] ?? 'Unit',
                                            'fallbackText' => $prod['name'] ?? 'U',
                                            'fallbackClass' => 'bg-gradient-to-br from-slate-800 to-slate-900 text-white text-2xl',
                                        ])
                                        @if(!empty($prod['badge']))
                                            <span class="absolute top-3 left-3 rounded-full px-2.5 py-1 text-[11px] font-bold text-white shadow-sm" style="background-color: var(--accent);">
                                                {{ $prod['badge'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="p-4 sm:p-5">
                                        <h3 class="text-base font-bold text-slate-900">{{ $prod['name'] ?? '' }}</h3>
                                        <p class="mt-1 text-lg font-extrabold tabular-nums" style="color: var(--accent);">
                                            {{ $prod['price_label'] ?? ('Rp ' . number_format((int) ($prod['price'] ?? 0), 0, ',', '.')) }}
                                        </p>
                                        @if(!empty($prod['specs']))
                                            <ul class="mt-3 space-y-1 text-xs text-slate-600">
                                                @foreach(array_slice((array) $prod['specs'], 0, 5) as $spec)
                                                    <li class="flex items-start gap-1.5">
                                                        <span class="mt-1 h-1.5 w-1.5 rounded-full shrink-0" style="background-color: var(--accent);"></span>
                                                        <span>{{ $spec }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>

                                <div class="px-4 pb-4 sm:px-5 sm:pb-5 flex items-center gap-2">
                                    @if(!empty($calc['enabled']) && !empty($prod['price']))
                                        <a href="#simulasi-kredit" @click="selectProduct({{ (int) $prod['price'] }})"
                                           class="inline-flex min-h-[40px] items-center justify-center rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Simulasi
                                        </a>
                                    @endif
                                    @if($waPhone !== '')
                                        <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode((string) ($prod['wa_message'] ?? ('Halo, saya tertarik dengan ' . ($prod['name'] ?? '')))) }}"
                                           target="_blank" rel="noopener noreferrer"
                                           @if(!$isPreview) onclick="window.sliraTrackWaClick(@json($page->slug))" @endif
                                           class="flex-1 inline-flex min-h-[40px] items-center justify-center rounded-xl bg-emerald-600 px-3 text-xs font-bold text-white hover:bg-emerald-700">
                                            Tanya Unit via WA
                                        </a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @include('templates.partials.sales-widgets', ['page' => $page, 'payload' => $payload, 'isPreview' => $isPreview])

            <x-watermark-footer :page="$page" :isPreview="$isPreview" />
        </main>
    </div>
</x-layouts.microsite>
