@php
    $profile = (array) data_get($payload, 'profile', []);
    $products = (array) data_get($payload, 'products', []);
    $calc = (array) data_get($payload, 'calculator', []);
    $waPhone = preg_replace('/\D+/', '', (string) ($profile['whatsapp'] ?? ''));
    $firstPrice = (int) ($products[0]['price'] ?? 150000000);
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-white text-slate-900 pb-24">
    <div x-data="creditCalculator({
        price: {{ $firstPrice }},
        dpPercent: {{ (int) ($calc['default_dp_percent'] ?? 20) }},
        interestRate: {{ (float) ($calc['default_interest_rate'] ?? 5.5) }},
        tenors: {{ json_encode($calc['tenor_options'] ?? [12, 24, 36, 48, 60]) }}
    })">
        <main class="mx-auto max-w-2xl px-4 py-10 sm:px-6 space-y-8">
            {{-- Crisp Swiss Executive Card --}}
            <header class="border-l-4 pl-5 py-1" style="border-color: var(--accent);">
                <div class="flex items-center gap-4">
                    <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl border border-slate-200">
                        @include('templates.partials.media-img', [
                            'path' => $profile['avatar_path'] ?? null,
                            'alt' => $profile['full_name'] ?? $page->title,
                            'fallbackText' => $profile['full_name'] ?? 'C',
                            'fallbackClass' => 'bg-slate-900 text-white text-xl',
                        ])
                    </div>
                    <div>
                        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">{{ $profile['full_name'] ?? $page->title }}</h1>
                        <p class="text-sm font-semibold" style="color: var(--accent);">{{ $profile['job_title'] ?? '' }}</p>
                        <p class="text-xs text-slate-500">{{ $profile['company'] ?? '' }} @if(!empty($profile['location'])) &middot; {{ $profile['location'] }} @endif</p>
                    </div>
                </div>
                @if(!empty($profile['bio']))
                    <p class="mt-4 text-sm leading-relaxed text-slate-600">{{ $profile['bio'] }}</p>
                @endif
            </header>

            @if(count($products) > 0)
                <section>
                    <h2 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2">Solusi &amp; Paket Produk</h2>
                    <div class="mt-4 divide-y divide-slate-200 border border-slate-200 rounded-2xl overflow-hidden">
                        @foreach($products as $prod)
                            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-sm font-bold text-slate-900">{{ $prod['name'] ?? '' }}</h3>
                                        @if(!empty($prod['badge']))
                                            <span class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ $prod['badge'] }}</span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-base font-extrabold tabular-nums" style="color: var(--accent);">
                                        {{ $prod['price_label'] ?? ('Rp ' . number_format((int) ($prod['price'] ?? 0), 0, ',', '.')) }}
                                    </p>
                                    @if(!empty($prod['specs']))
                                        <p class="mt-1 text-xs text-slate-500">{{ implode(' • ', array_slice((array) $prod['specs'], 0, 4)) }}</p>
                                    @endif
                                </div>
                                @if($waPhone !== '')
                                    <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode((string) ($prod['wa_message'] ?? ('Halo, mohon informasi ' . ($prod['name'] ?? '')))) }}" target="_blank" rel="noopener noreferrer"
                                       @if(!$isPreview) onclick="window.sliraTrackWaClick(@json($page->slug))" @endif
                                       class="shrink-0 min-h-[42px] inline-flex items-center justify-center rounded-xl px-4 text-xs font-bold text-white" style="background-color: var(--accent);">
                                        Hubungi Sales
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @include('templates.partials.sales-widgets', ['page' => $page, 'payload' => $payload, 'isPreview' => $isPreview])

            <x-watermark-footer :page="$page" :isPreview="$isPreview" />
        </main>
    </div>
</x-layouts.microsite>
