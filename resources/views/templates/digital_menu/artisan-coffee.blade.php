@php
    $outlet = (array) data_get($payload, 'outlet', []);
    $categories = (array) data_get($payload, 'categories', []);
    $cart = (array) data_get($payload, 'cart', []);
    $waPhone = preg_replace('/\D+/', '', (string) ($outlet['whatsapp_cashier'] ?? ''));
    $firstCatId = $categories[0]['id'] ?? 'all';
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-[#FAF6F0] text-[#2C1E14] pb-28" fonts="Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700">
    <div x-data="digitalMenuCart({
        firstCategory: 'all',
        slug: @json($page->slug),
        waNumber: @json($waPhone),
        waHeader: @json((string) ($cart['wa_header_template'] ?? ('Halo ' . ($outlet['name'] ?? '') . ', saya ingin memesan:'))),
        askTableNumber: {{ !empty($cart['ask_table_number']) ? 'true' : 'false' }}
    })">
        {{-- Roastery Header --}}
        <header class="bg-[#2C1E14] text-[#FAF6F0] px-4 py-8">
            <div class="mx-auto max-w-2xl flex items-center gap-4">
                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-2xl border border-amber-200/30">
                    @include('templates.partials.media-img', [
                        'path' => $outlet['logo_path'] ?? null,
                        'alt' => $outlet['name'] ?? $page->title,
                        'fallbackText' => $outlet['name'] ?? 'K',
                        'fallbackClass' => 'bg-[#92400E] text-white text-xl font-serif',
                    ])
                </div>
                <div class="min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-serif font-bold">{{ $outlet['name'] ?? $page->title }}</h1>
                    @if(!empty($outlet['description']))
                        <p class="mt-1 text-xs sm:text-sm text-[#E5D5C3]">{{ $outlet['description'] }}</p>
                    @endif
                    <div class="mt-2 flex flex-wrap gap-2 text-[11px] text-[#D4BEAA]">
                        @if(!empty($outlet['operating_hours']))<span>{{ $outlet['operating_hours'] }}</span>@endif
                        @foreach((array) ($outlet['service_modes'] ?? []) as $mode)
                            <span class="rounded-full bg-white/10 px-2 py-0.5 text-[#FAF6F0]">{{ $mode }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </header>

        {{-- Category Tabs --}}
        <div class="sticky top-0 z-30 border-b border-[#E7DAC9] bg-[#FAF6F0]/95 backdrop-blur">
            <div class="mx-auto max-w-2xl flex gap-2 overflow-x-auto px-4 py-3">
                <button type="button" @click="activeCategory = 'all'"
                        class="min-h-[38px] shrink-0 rounded-full px-4 text-xs font-bold transition cursor-pointer"
                        :class="activeCategory === 'all' ? 'text-white' : 'bg-white border border-[#DFCEB8] text-[#5C4332]'"
                        :style="activeCategory === 'all' ? 'background-color: var(--accent)' : ''">
                    Semua Menu
                </button>
                @foreach($categories as $cat)
                    @php $cid = (string) ($cat['id'] ?? $loop->index); @endphp
                    <button type="button" @click="activeCategory = @json($cid)"
                            class="min-h-[38px] shrink-0 rounded-full px-4 text-xs font-bold transition cursor-pointer"
                            :class="activeCategory === @json($cid) ? 'text-white' : 'bg-white border border-[#DFCEB8] text-[#5C4332]'"
                            :style="activeCategory === @json($cid) ? 'background-color: var(--accent)' : ''">
                        {{ $cat['name'] ?? 'Menu' }}
                    </button>
                @endforeach
            </div>
        </div>

        <main class="mx-auto max-w-2xl px-4 py-6 space-y-8">
            @foreach($categories as $cat)
                @php $cid = (string) ($cat['id'] ?? $loop->index); @endphp
                <section x-show="activeCategory === 'all' || activeCategory === @json($cid)">
                    <h2 class="text-xl font-serif font-bold text-[#2C1E14] mb-3">{{ $cat['name'] ?? 'Menu' }}</h2>
                    <div class="space-y-3">
                        @foreach((array) ($cat['items'] ?? []) as $item)
                            @php
                                $itemId = (string) ($item['id'] ?? ($cid . '_' . $loop->index));
                                $available = ($item['is_available'] ?? true) !== false;
                            @endphp
                            <article class="rounded-2xl border border-[#E7DAC9] bg-white p-3.5 sm:p-4 flex items-center gap-4 {{ $available ? '' : 'opacity-60' }}">
                                <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-[#F3EADF]">
                                    @include('templates.partials.media-img', [
                                        'path' => $item['image_path'] ?? null,
                                        'alt' => $item['name'] ?? '',
                                        'fallbackText' => $item['name'] ?? 'M',
                                        'fallbackClass' => 'bg-[#EADACA] text-[#6B4423] text-lg font-serif',
                                    ])
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <h3 class="text-sm sm:text-base font-bold text-[#2C1E14]">{{ $item['name'] ?? '' }}</h3>
                                        @if(!empty($item['badge']))
                                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-900">{{ $item['badge'] }}</span>
                                        @endif
                                        @if(!$available)
                                            <span class="rounded-full bg-slate-200 px-2 py-0.5 text-[10px] font-bold text-slate-600">Habis</span>
                                        @endif
                                    </div>
                                    @if(!empty($item['description']))
                                        <p class="mt-0.5 text-xs text-[#6B5748] line-clamp-2">{{ $item['description'] }}</p>
                                    @endif
                                    <div class="mt-2.5 flex items-center justify-between gap-2">
                                        <p class="text-sm font-extrabold tabular-nums" style="color: var(--accent);">
                                            Rp {{ number_format((int) ($item['price'] ?? 0), 0, ',', '.') }}
                                        </p>
                                        @if($available && !empty($cart['enabled']))
                                            <div class="flex items-center gap-1.5">
                                                <template x-if="qtyOf(@json($itemId)) > 0">
                                                    <div class="flex items-center gap-1.5">
                                                        <button type="button" @click="decrement(@json($itemId))" class="h-8 w-8 rounded-lg border border-[#D4BEAA] font-bold cursor-pointer">−</button>
                                                        <span class="w-5 text-center text-xs font-extrabold tabular-nums" x-text="qtyOf(@json($itemId))"></span>
                                                    </div>
                                                </template>
                                                <button type="button" @click="add({ id: @json($itemId), name: @json((string) ($item['name'] ?? '')), price: {{ (int) ($item['price'] ?? 0) }} })"
                                                        class="min-h-[34px] rounded-lg px-3 text-xs font-bold text-white cursor-pointer" style="background-color: var(--accent);">
                                                    + Tambah
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <x-watermark-footer :page="$page" :isPreview="$isPreview" />
        </main>

        @if(!empty($cart['enabled']))
            @include('templates.partials.digital-menu-cart', ['page' => $page, 'payload' => $payload, 'isPreview' => $isPreview, 'barBg' => 'bg-[#2C1E14] text-[#FAF6F0]'])
        @endif
    </div>
</x-layouts.microsite>
