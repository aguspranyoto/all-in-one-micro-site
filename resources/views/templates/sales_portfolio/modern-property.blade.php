@php
    $profile = (array) data_get($payload, 'profile', []);
    $products = (array) data_get($payload, 'products', []);
    $calc = (array) data_get($payload, 'calculator', []);
    $waPhone = preg_replace('/\D+/', '', (string) ($profile['whatsapp'] ?? ''));
    $firstPrice = (int) ($products[0]['price'] ?? 850000000);
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-[#F6F4EF] text-[#1C1917] pb-24" fonts="DM+Serif+Display:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700">
    <div x-data="creditCalculator({
        price: {{ $firstPrice }},
        dpPercent: {{ (int) ($calc['default_dp_percent'] ?? 20) }},
        interestRate: {{ (float) ($calc['default_interest_rate'] ?? 5.5) }},
        tenors: {{ json_encode($calc['tenor_options'] ?? [12, 24, 36, 48, 60]) }}
    })">
        <main class="mx-auto max-w-3xl px-4 py-10 sm:px-6 space-y-10">
            {{-- Architectural Editorial Header --}}
            <header class="rounded-3xl border border-[#E5DFD3] bg-white p-6 sm:p-9">
                <div class="flex flex-col sm:flex-row sm:items-center gap-6">
                    <div class="h-24 w-24 shrink-0 overflow-hidden rounded-full border border-[#D8CFC0]">
                        @include('templates.partials.media-img', [
                            'path' => $profile['avatar_path'] ?? null,
                            'alt' => $profile['full_name'] ?? $page->title,
                            'fallbackText' => $profile['full_name'] ?? 'P',
                            'fallbackClass' => 'bg-[#1E3A2F] text-[#F6F4EF] text-2xl font-serif',
                        ])
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-[#57534E]">{{ $profile['company'] ?? 'Property Advisor' }}</p>
                        <h1 class="mt-1 text-3xl sm:text-4xl font-serif tracking-tight text-[#1C1917]">{{ $profile['full_name'] ?? $page->title }}</h1>
                        <p class="mt-1 text-sm font-medium" style="color: var(--accent);">{{ $profile['job_title'] ?? '' }} @if(!empty($profile['location'])) &bull; {{ $profile['location'] }} @endif</p>
                    </div>
                </div>
                @if(!empty($profile['bio']))
                    <p class="mt-5 border-t border-[#ECE7DC] pt-5 text-sm leading-relaxed text-[#44403C]">{{ $profile['bio'] }}</p>
                @endif
            </header>

            {{-- Gallery-style Property Listing --}}
            @if(count($products) > 0)
                <section class="space-y-5">
                    <h2 class="text-2xl font-serif text-[#1C1917]">Properti &amp; Pilihan Unit</h2>
                    @foreach($products as $prod)
                        <article class="overflow-hidden rounded-3xl border border-[#E5DFD3] bg-white grid sm:grid-cols-12">
                            <div class="sm:col-span-5 aspect-[4/3] sm:aspect-auto bg-[#EBE6DC] relative">
                                @include('templates.partials.media-img', [
                                    'path' => $prod['image_path'] ?? null,
                                    'alt' => $prod['name'] ?? '',
                                    'fallbackText' => $prod['name'] ?? 'P',
                                    'fallbackClass' => 'bg-[#1E3A2F] text-[#F6F4EF] text-2xl font-serif',
                                ])
                                @if(!empty($prod['badge']))
                                    <span class="absolute top-3 left-3 rounded-lg bg-[#1C1917]/85 px-2.5 py-1 text-[11px] font-semibold text-white">{{ $prod['badge'] }}</span>
                                @endif
                            </div>
                            <div class="sm:col-span-7 p-5 sm:p-6 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-xl font-serif text-[#1C1917]">{{ $prod['name'] ?? '' }}</h3>
                                    <p class="mt-1 text-lg font-extrabold tabular-nums" style="color: var(--accent);">
                                        {{ $prod['price_label'] ?? ('Rp ' . number_format((int) ($prod['price'] ?? 0), 0, ',', '.')) }}
                                    </p>
                                    @if(!empty($prod['specs']))
                                        <div class="mt-3 flex flex-wrap gap-1.5">
                                            @foreach(array_slice((array) $prod['specs'], 0, 5) as $spec)
                                                <span class="rounded-md bg-[#F6F4EF] px-2.5 py-1 text-xs text-[#44403C]">{{ $spec }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <div class="mt-5 flex items-center gap-2">
                                    @if(!empty($calc['enabled']) && !empty($prod['price']))
                                        <a href="#simulasi-kredit" @click="selectProduct({{ (int) $prod['price'] }})" class="min-h-[42px] inline-flex items-center rounded-xl border border-[#D8CFC0] px-3.5 text-xs font-semibold text-[#1C1917]">Simulasi KPR</a>
                                    @endif
                                    @if($waPhone !== '')
                                        <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode((string) ($prod['wa_message'] ?? ('Halo, saya ingin info ' . ($prod['name'] ?? '')))) }}" target="_blank" rel="noopener noreferrer"
                                           @if(!$isPreview) onclick="window.sliraTrackWaClick(@json($page->slug))" @endif
                                           class="flex-1 min-h-[42px] inline-flex items-center justify-center rounded-xl px-4 text-xs font-bold text-white" style="background-color: var(--accent);">
                                            Jadwalkan Kunjungan
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>
            @endif

            @include('templates.partials.sales-widgets', [
                'page' => $page,
                'payload' => $payload,
                'isPreview' => $isPreview,
                'cardClass' => 'bg-white border border-[#E5DFD3] rounded-3xl',
                'mutedClass' => 'text-[#57534E]',
            ])

            <x-watermark-footer :page="$page" :isPreview="$isPreview" />
        </main>
    </div>
</x-layouts.microsite>
