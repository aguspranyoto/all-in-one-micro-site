@php
    $profile = (array) data_get($payload, 'profile', []);
    $links = (array) data_get($payload, 'links', []);
    $org = (array) data_get($payload, 'modules.organization', []);
    $umkm = (array) data_get($payload, 'modules.umkm', []);
    $waPhone = preg_replace('/\D+/', '', (string) ($profile['whatsapp'] ?? ''));
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-[#F0F7F5] text-[#134E4A]">
    <main class="mx-auto max-w-xl px-4 py-8 sm:py-12 space-y-6">
        {{-- Sanctuary Arch Header --}}
        <header class="relative overflow-hidden rounded-3xl bg-[#0F766E] px-6 py-8 text-center text-white shadow-sm" style="background-color: var(--accent);">
            <div class="mx-auto h-20 w-20 overflow-hidden rounded-2xl border-2 border-white/30 bg-white/15">
                @include('templates.partials.media-img', [
                    'path' => $profile['logo_path'] ?? null,
                    'alt' => $profile['display_name'] ?? $page->title,
                    'fallbackText' => $profile['display_name'] ?? 'M',
                    'fallbackClass' => 'bg-white/20 text-white text-2xl',
                ])
            </div>
            <h1 class="mt-4 text-2xl font-extrabold tracking-tight">{{ $profile['display_name'] ?? $page->title }}</h1>
            @if(!empty($profile['bio']))
                <p class="mt-2 text-sm text-white/90 leading-relaxed">{{ $profile['bio'] }}</p>
            @endif
            @if(!empty($profile['address']) || !empty($profile['operating_hours']))
                <div class="mt-4 inline-flex flex-col gap-0.5 rounded-xl bg-black/15 px-4 py-2 text-xs text-white/90">
                    @if(!empty($profile['address']))<span>{{ $profile['address'] }}</span>@endif
                    @if(!empty($profile['operating_hours']))<span class="opacity-80">{{ $profile['operating_hours'] }}</span>@endif
                </div>
            @endif
        </header>

        {{-- Announcement Banner --}}
        @if(!empty($org['enabled']) && !empty($org['announcement']))
            <section class="rounded-2xl border border-teal-200 bg-white p-4 shadow-xs flex items-start gap-3">
                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-white text-xs font-bold" style="background-color: var(--accent);">Info</span>
                <div>
                    <h2 class="text-xs font-bold text-[#134E4A]">Pengumuman Terbaru</h2>
                    <p class="mt-1 text-sm text-slate-700 leading-relaxed">{{ $org['announcement'] }}</p>
                </div>
            </section>
        @endif

        {{-- Action Links --}}
        @if(count($links) > 0)
            <section class="space-y-2.5" aria-label="Tautan Utama">
                @foreach($links as $link)
                    @if(!empty($link['url']))
                        <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
                           @if(!$isPreview && str_contains((string) $link['url'], 'wa.me')) onclick="window.sliraTrackWaClick(@json($page->slug))" @endif
                           class="flex min-h-[52px] items-center justify-between gap-3 rounded-2xl px-5 py-3.5 text-sm font-semibold transition {{ !empty($link['highlight']) ? 'text-white shadow-sm hover:opacity-95' : 'bg-white border border-teal-200/80 text-[#134E4A] hover:bg-teal-50' }}"
                           @if(!empty($link['highlight'])) style="background-color: var(--accent);" @endif>
                            <span>{{ $link['label'] ?? $link['url'] }}</span>
                            <svg class="h-4 w-4 shrink-0 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </a>
                    @endif
                @endforeach
            </section>
        @endif

        {{-- Schedules (Kajian / Kegiatan Rutin) --}}
        @if(!empty($org['enabled']) && !empty($org['schedules']))
            <section class="rounded-2xl border border-teal-200/80 bg-white p-5 sm:p-6">
                <h2 class="text-base font-extrabold text-[#134E4A]">Jadwal Kajian &amp; Kegiatan</h2>
                <div class="mt-4 divide-y divide-teal-100">
                    @foreach($org['schedules'] as $sched)
                        <div class="py-3 first:pt-0 last:pb-0">
                            <p class="text-xs font-bold" style="color: var(--accent);">{{ $sched['day'] ?? '' }}</p>
                            <h3 class="mt-0.5 text-sm font-bold text-slate-900">{{ $sched['title'] ?? '' }}</h3>
                            <p class="text-xs text-slate-600">{{ $sched['speaker'] ?? '' }} @if(!empty($sched['location'])) &bull; {{ $sched['location'] }} @endif</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Donation / Kotak Infaq --}}
        @if(!empty($org['enabled']) && !empty($org['donation']['enabled']))
            <section class="rounded-2xl border border-teal-200/80 bg-white p-5 sm:p-6" x-data="copyHelper()">
                <h2 class="text-base font-extrabold text-[#134E4A]">{{ $org['donation']['label'] ?? 'Infaq & Donasi Digital' }}</h2>
                <div class="mt-4 space-y-2.5">
                    @foreach((array) ($org['donation']['accounts'] ?? []) as $acc)
                        <div class="flex items-center justify-between gap-3 rounded-xl bg-[#F0F7F5] p-3.5">
                            <div>
                                <p class="text-xs font-bold" style="color: var(--accent);">{{ $acc['bank_name'] ?? '' }}</p>
                                <p class="font-mono text-base font-extrabold text-slate-900">{{ $acc['account_number'] ?? '' }}</p>
                                <p class="text-xs text-slate-600">a.n. {{ $acc['account_holder'] ?? '' }}</p>
                            </div>
                            <button type="button" @click="copy(@json((string) ($acc['account_number'] ?? '')))"
                                    class="min-h-[40px] rounded-xl px-3.5 text-xs font-bold text-white cursor-pointer shrink-0" style="background-color: var(--accent);">
                                <span x-text="copied ? 'Tersalin!' : 'Salin'"></span>
                            </button>
                        </div>
                    @endforeach
                </div>
                @if(!empty($org['donation']['qris_image_path']))
                    <div class="mt-4 mx-auto max-w-[200px] rounded-xl border border-teal-100 p-2 bg-white">
                        @include('templates.partials.media-img', ['path' => $org['donation']['qris_image_path'], 'alt' => 'QRIS Infaq', 'class' => 'w-full h-auto rounded-lg'])
                    </div>
                @endif
            </section>
        @endif

        {{-- Optional UMKM Mini Catalog --}}
        @if(!empty($umkm['enabled']) && !empty($umkm['mini_catalog']))
            <section class="rounded-2xl border border-teal-200/80 bg-white p-5">
                <h2 class="text-base font-extrabold text-[#134E4A] mb-4">Katalog Produk</h2>
                <div class="grid grid-cols-2 gap-3">
                    @foreach($umkm['mini_catalog'] as $item)
                        <article class="rounded-xl border border-slate-200 overflow-hidden bg-slate-50 flex flex-col justify-between">
                            <div>
                                <div class="aspect-square bg-slate-100">
                                    @include('templates.partials.media-img', ['path' => $item['image_path'] ?? null, 'alt' => $item['name'] ?? '', 'fallbackText' => $item['name'] ?? 'P'])
                                </div>
                                <div class="p-3">
                                    <h3 class="text-xs font-bold text-slate-900">{{ $item['name'] ?? '' }}</h3>
                                    <p class="mt-1 text-xs font-extrabold" style="color: var(--accent);">{{ $item['price_label'] ?? '' }}</p>
                                </div>
                            </div>
                            @if($waPhone !== '')
                                <div class="px-3 pb-3">
                                    <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode((string) ($item['wa_message'] ?? ('Halo, saya tertarik ' . ($item['name'] ?? '')))) }}" target="_blank" rel="noopener noreferrer"
                                       @if(!$isPreview) onclick="window.sliraTrackWaClick(@json($page->slug))" @endif
                                       class="flex min-h-[36px] items-center justify-center rounded-lg text-[11px] font-bold text-white" style="background-color: var(--accent);">Pesan WA</a>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <x-watermark-footer :page="$page" :isPreview="$isPreview" />
    </main>
</x-layouts.microsite>
