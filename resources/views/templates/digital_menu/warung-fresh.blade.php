@php
    $outlet = (array) data_get($payload, 'outlet', []);
    $categories = (array) data_get($payload, 'categories', []);
    $cart = (array) data_get($payload, 'cart', []);
    $waPhone = preg_replace('/\D+/', '', (string) ($outlet['whatsapp_cashier'] ?? ''));
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-white text-slate-900 pb-28">
    <div x-data="digitalMenuCart({
        firstCategory: 'all',
        slug: @json($page->slug),
        waNumber: @json($waPhone),
        waHeader: @json((string) ($cart['wa_header_template'] ?? ('Halo ' . ($outlet['name'] ?? '') . ', saya ingin memesan:'))),
        askTableNumber: {{ !empty($cart['ask_table_number']) ? 'true' : 'false' }}
    })">
        <header class="border-b border-slate-200 bg-emerald-50/60 px-4 py-7">
            <div class="mx-auto max-w-2xl">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $outlet['name'] ?? $page->title }}</h1>
                @if(!empty($outlet['description']))
                    <p class="mt-1 text-sm text-slate-600">{{ $outlet['description'] }}</p>
                @endif
                <p class="mt-2 text-xs font-medium text-emerald-800">
                    {{ $outlet['address'] ?? '' }} @if(!empty($outlet['operating_hours'])) &bull; {{ $outlet['operating_hours'] }} @endif
                </p>
            </div>
        </header>

        <div class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
            <div class="mx-auto max-w-2xl flex gap-2 overflow-x-auto px-4 py-2.5">
                <button type="button" @click="activeCategory = 'all'"
                        class="min-h-[38px] shrink-0 rounded-lg px-3.5 text-xs font-bold cursor-pointer"
                        :class="activeCategory === 'all' ? 'text-white' : 'bg-slate-100 text-slate-700'"
                        :style="activeCategory === 'all' ? 'background-color: var(--accent)' : ''">Semua</button>
                @foreach($categories as $cat)
                    @php $cid = (string) ($cat['id'] ?? $loop->index); @endphp
                    <button type="button" @click="activeCategory = @json($cid)"
                            class="min-h-[38px] shrink-0 rounded-lg px-3.5 text-xs font-bold cursor-pointer"
                            :class="activeCategory === @json($cid) ? 'text-white' : 'bg-slate-100 text-slate-700'"
                            :style="activeCategory === @json($cid) ? 'background-color: var(--accent)' : ''">{{ $cat['name'] ?? 'Menu' }}</button>
                @endforeach
            </div>
        </div>

        <main class="mx-auto max-w-2xl px-4 py-6 space-y-8">
            @foreach($categories as $cat)
                @php $cid = (string) ($cat['id'] ?? $loop->index); @endphp
                <section x-show="activeCategory === 'all' || activeCategory === @json($cid)">
                    <h2 class="text-lg font-extrabold text-slate-900 mb-3">{{ $cat['name'] ?? 'Menu' }}</h2>
                    <div class="grid gap-3.5 sm:grid-cols-2">
                        @foreach((array) ($cat['items'] ?? []) as $item)
                            @php
                                $itemId = (string) ($item['id'] ?? ($cid . '_' . $loop->index));
                                $available = ($item['is_available'] ?? true) !== false;
                            @endphp
                            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white flex flex-col justify-between {{ $available ? '' : 'opacity-60' }}">
                                <div>
                                    <div class="aspect-[16/10] bg-emerald-50 relative">
                                        @include('templates.partials.media-img', ['path' => $item['image_path'] ?? null, 'alt' => $item['name'] ?? '', 'fallbackText' => $item['name'] ?? 'W', 'fallbackClass' => 'bg-emerald-100 text-emerald-800 text-xl'])
                                        @if(!empty($item['badge']))
                                            <span class="absolute top-2.5 left-2.5 rounded-md bg-slate-900/85 px-2 py-0.5 text-[11px] font-bold text-white">{{ $item['badge'] }}</span>
                                        @endif
                                    </div>
                                    <div class="p-4">
                                        <h3 class="text-sm font-bold text-slate-900">{{ $item['name'] ?? '' }}</h3>
                                        @if(!empty($item['description']))
                                            <p class="mt-1 text-xs text-slate-500">{{ $item['description'] }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="px-4 pb-4 flex items-center justify-between gap-2">
                                    <span class="text-base font-extrabold tabular-nums" style="color: var(--accent);">Rp {{ number_format((int) ($item['price'] ?? 0), 0, ',', '.') }}</span>
                                    @if($available && !empty($cart['enabled']))
                                        <button type="button" @click="add({ id: @json($itemId), name: @json((string) ($item['name'] ?? '')), price: {{ (int) ($item['price'] ?? 0) }} })"
                                                class="min-h-[38px] rounded-xl px-3.5 text-xs font-bold text-white cursor-pointer" style="background-color: var(--accent);">
                                            <span x-text="qtyOf(@json($itemId)) > 0 ? '+ (' + qtyOf(@json($itemId)) + ')' : '+ Pesan'"></span>
                                        </button>
                                    @elseif(!$available)
                                        <span class="text-xs font-semibold text-slate-400">Habis</span>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <x-watermark-footer :page="$page" :isPreview="$isPreview" />
        </main>

        @if(!empty($cart['enabled']))
            @include('templates.partials.digital-menu-cart', ['page' => $page, 'payload' => $payload, 'isPreview' => $isPreview])
        @endif
    </div>
</x-layouts.microsite>
