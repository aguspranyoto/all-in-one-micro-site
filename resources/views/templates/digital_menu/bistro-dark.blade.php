@php
    $outlet = (array) data_get($payload, 'outlet', []);
    $categories = (array) data_get($payload, 'categories', []);
    $cart = (array) data_get($payload, 'cart', []);
    $waPhone = preg_replace('/\D+/', '', (string) ($outlet['whatsapp_cashier'] ?? ''));
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-[#141413] text-[#F5F5F4] pb-28" fonts="Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700">
    <div x-data="digitalMenuCart({
        firstCategory: 'all',
        slug: @json($page->slug),
        waNumber: @json($waPhone),
        waHeader: @json((string) ($cart['wa_header_template'] ?? ('Halo ' . ($outlet['name'] ?? '') . ', saya ingin memesan:'))),
        askTableNumber: {{ !empty($cart['ask_table_number']) ? 'true' : 'false' }}
    })">
        <header class="border-b border-white/10 px-4 py-10 text-center">
            <div class="mx-auto max-w-xl">
                <h1 class="text-3xl sm:text-4xl font-serif font-bold tracking-tight" style="color: var(--accent);">{{ $outlet['name'] ?? $page->title }}</h1>
                @if(!empty($outlet['description']))
                    <p class="mt-2 text-sm text-stone-300">{{ $outlet['description'] }}</p>
                @endif
                <p class="mt-3 text-xs text-stone-400">{{ $outlet['address'] ?? '' }} @if(!empty($outlet['operating_hours'])) &bull; {{ $outlet['operating_hours'] }} @endif</p>
            </div>
        </header>

        <div class="sticky top-0 z-30 border-b border-white/10 bg-[#141413]/95 backdrop-blur">
            <div class="mx-auto max-w-2xl flex gap-2 overflow-x-auto px-4 py-3">
                <button type="button" @click="activeCategory = 'all'"
                        class="min-h-[38px] shrink-0 rounded-full px-4 text-xs font-bold cursor-pointer"
                        :class="activeCategory === 'all' ? 'text-stone-950' : 'border border-white/15 text-stone-300'"
                        :style="activeCategory === 'all' ? 'background-color: var(--accent)' : ''">All</button>
                @foreach($categories as $cat)
                    @php $cid = (string) ($cat['id'] ?? $loop->index); @endphp
                    <button type="button" @click="activeCategory = @json($cid)"
                            class="min-h-[38px] shrink-0 rounded-full px-4 text-xs font-bold cursor-pointer"
                            :class="activeCategory === @json($cid) ? 'text-stone-950' : 'border border-white/15 text-stone-300'"
                            :style="activeCategory === @json($cid) ? 'background-color: var(--accent)' : ''">{{ $cat['name'] ?? 'Menu' }}</button>
                @endforeach
            </div>
        </div>

        <main class="mx-auto max-w-2xl px-4 py-8 space-y-10">
            @foreach($categories as $cat)
                @php $cid = (string) ($cat['id'] ?? $loop->index); @endphp
                <section x-show="activeCategory === 'all' || activeCategory === @json($cid)">
                    <h2 class="text-xl font-serif font-bold pb-2 border-b border-white/10" style="color: var(--accent);">{{ $cat['name'] ?? 'Menu' }}</h2>
                    <div class="mt-4 divide-y divide-white/10">
                        @foreach((array) ($cat['items'] ?? []) as $item)
                            @php
                                $itemId = (string) ($item['id'] ?? ($cid . '_' . $loop->index));
                                $available = ($item['is_available'] ?? true) !== false;
                            @endphp
                            <article class="py-4 flex items-center justify-between gap-4 {{ $available ? '' : 'opacity-50' }}">
                                <div class="min-w-0">
                                    <h3 class="text-base font-bold text-stone-100">{{ $item['name'] ?? '' }}</h3>
                                    @if(!empty($item['description']))
                                        <p class="mt-1 text-xs text-stone-400">{{ $item['description'] }}</p>
                                    @endif
                                    <p class="mt-1.5 text-sm font-bold tabular-nums" style="color: var(--accent);">Rp {{ number_format((int) ($item['price'] ?? 0), 0, ',', '.') }}</p>
                                </div>
                                @if($available && !empty($cart['enabled']))
                                    <button type="button" @click="add({ id: @json($itemId), name: @json((string) ($item['name'] ?? '')), price: {{ (int) ($item['price'] ?? 0) }} })"
                                            class="shrink-0 min-h-[40px] rounded-xl border px-3.5 text-xs font-bold cursor-pointer" style="border-color: var(--accent); color: var(--accent);">
                                        <span x-text="qtyOf(@json($itemId)) > 0 ? '+ (' + qtyOf(@json($itemId)) + ')' : '+ Tambah'"></span>
                                    </button>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <x-watermark-footer :page="$page" :isPreview="$isPreview" :dark="true" />
        </main>

        @if(!empty($cart['enabled']))
            @include('templates.partials.digital-menu-cart', ['page' => $page, 'payload' => $payload, 'isPreview' => $isPreview, 'barBg' => 'bg-stone-900 border border-amber-500/30 text-stone-100'])
        @endif
    </div>
</x-layouts.microsite>
