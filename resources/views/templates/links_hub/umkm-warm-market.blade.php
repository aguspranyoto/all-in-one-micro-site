@php
    $profile = (array) data_get($payload, 'profile', []);
    $links = (array) data_get($payload, 'links', []);
    $org = (array) data_get($payload, 'modules.organization', []);
    $umkm = (array) data_get($payload, 'modules.umkm', []);
    $waPhone = preg_replace('/\D+/', '', (string) ($profile['whatsapp'] ?? ''));
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-[#FFFBF5] text-[#292524]">
    <main class="mx-auto max-w-xl px-4 py-8 sm:py-12 space-y-6">
        {{-- Warm Storefront Header --}}
        <header class="rounded-3xl border border-[#F2E4D2] bg-white p-6 sm:p-8 text-center shadow-xs">
            <div class="mx-auto h-20 w-20 overflow-hidden rounded-full border-4 border-[#FFF3E3] shadow-sm">
                @include('templates.partials.media-img', [
                    'path' => $profile['logo_path'] ?? null,
                    'alt' => $profile['display_name'] ?? $page->title,
                    'fallbackText' => $profile['display_name'] ?? 'U',
                    'fallbackClass' => 'bg-[#C2410C] text-white text-2xl',
                ])
            </div>
            <h1 class="mt-4 text-2xl font-extrabold text-[#292524]">{{ $profile['display_name'] ?? $page->title }}</h1>
            @if(!empty($profile['bio']))
                <p class="mt-2 text-sm text-[#57534E] leading-relaxed">{{ $profile['bio'] }}</p>
            @endif
            @if(!empty($profile['operating_hours']) || !empty($profile['address']))
                <p class="mt-3 text-xs text-[#78716C]">{{ $profile['address'] ?? '' }} @if(!empty($profile['operating_hours'])) &bull; {{ $profile['operating_hours'] }} @endif</p>
            @endif
        </header>

        {{-- Storefront Links --}}
        @if(count($links) > 0)
            <section class="space-y-2.5">
                @foreach($links as $link)
                    @if(!empty($link['url']))
                        <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
                           @if(!$isPreview && str_contains((string) $link['url'], 'wa.me')) onclick="window.sliraTrackWaClick(@json($page->slug))" @endif
                           class="flex min-h-[52px] items-center justify-between rounded-2xl px-5 py-3 text-sm font-bold transition {{ !empty($link['highlight']) ? 'text-white shadow-sm' : 'bg-white border border-[#EADBC8] text-[#292524] hover:border-[#C2410C]/40' }}"
                           @if(!empty($link['highlight'])) style="background-color: var(--accent);" @endif>
                            <span>{{ $link['label'] ?? $link['url'] }}</span>
                            <span aria-hidden="true">&rsaquo;</span>
                        </a>
                    @endif
                @endforeach
            </section>
        @endif

        {{-- Mini Catalog --}}
        @if(!empty($umkm['enabled']) && !empty($umkm['mini_catalog']))
            <section>
                <h2 class="text-lg font-extrabold text-[#292524] mb-3">Produk Unggulan</h2>
                <div class="grid grid-cols-2 gap-3.5">
                    @foreach($umkm['mini_catalog'] as $item)
                        <article class="overflow-hidden rounded-2xl border border-[#F2E4D2] bg-white flex flex-col justify-between">
                            <div>
                                <div class="aspect-square bg-[#FAF2E8]">
                                    @include('templates.partials.media-img', ['path' => $item['image_path'] ?? null, 'alt' => $item['name'] ?? '', 'fallbackText' => $item['name'] ?? 'P', 'fallbackClass' => 'bg-[#FDE6CE] text-[#9A3412] text-xl'])
                                </div>
                                <div class="p-3.5">
                                    <h3 class="text-sm font-bold text-[#292524]">{{ $item['name'] ?? '' }}</h3>
                                    <p class="mt-1 text-sm font-extrabold" style="color: var(--accent);">{{ $item['price_label'] ?? '' }}</p>
                                </div>
                            </div>
                            @if($waPhone !== '')
                                <div class="px-3.5 pb-3.5">
                                    <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode((string) ($item['wa_message'] ?? ('Halo, saya ingin memesan ' . ($item['name'] ?? '')))) }}" target="_blank" rel="noopener noreferrer"
                                       @if(!$isPreview) onclick="window.sliraTrackWaClick(@json($page->slug))" @endif
                                       class="flex min-h-[38px] items-center justify-center rounded-xl text-xs font-bold text-white" style="background-color: var(--accent);">Order WhatsApp</a>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Testimonials --}}
        @if(!empty($umkm['enabled']) && !empty($umkm['testimonials']))
            <section class="rounded-3xl border border-[#F2E4D2] bg-white p-5 sm:p-6">
                <h2 class="text-base font-extrabold text-[#292524] mb-3">Kata Pelanggan</h2>
                <div class="space-y-3">
                    @foreach($umkm['testimonials'] as $testi)
                        <blockquote class="rounded-xl bg-[#FFFBF5] p-3.5 text-sm text-[#44403C]">
                            &ldquo;{{ $testi['quote'] ?? '' }}&rdquo;
                            <footer class="mt-1.5 text-xs font-bold" style="color: var(--accent);">&mdash; {{ $testi['name'] ?? '' }}</footer>
                        </blockquote>
                    @endforeach
                </div>
            </section>
        @endif

        @if(!empty($org['enabled']) && !empty($org['schedules']))
            <section class="rounded-3xl border border-[#F2E4D2] bg-white p-5">
                <h2 class="text-base font-extrabold text-[#292524] mb-3">Jadwal Kegiatan</h2>
                <div class="space-y-2.5">
                    @foreach($org['schedules'] as $sched)
                        <div class="rounded-xl bg-[#FFFBF5] p-3">
                            <p class="text-xs font-bold" style="color: var(--accent);">{{ $sched['day'] ?? '' }}</p>
                            <p class="text-sm font-bold">{{ $sched['title'] ?? '' }}</p>
                            <p class="text-xs text-[#78716C]">{{ $sched['speaker'] ?? '' }} {{ !empty($sched['location']) ? '• '.$sched['location'] : '' }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <x-watermark-footer :page="$page" :isPreview="$isPreview" />
    </main>
</x-layouts.microsite>
