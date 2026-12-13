@php
    $hero = (array) data_get($payload, 'hero', []);
    $benefits = (array) data_get($payload, 'benefits', []);
    $beforeAfter = (array) data_get($payload, 'before_after', []);
    $packages = (array) data_get($payload, 'packages', []);
    $testimonials = (array) data_get($payload, 'testimonials', []);
    $faqs = (array) data_get($payload, 'faqs', []);
    $orderForm = (array) data_get($payload, 'order_form', []);
    $waPhone = preg_replace('/\D+/', '', (string) ($orderForm['whatsapp'] ?? ''));
    $defaultPkg = collect($packages)->firstWhere('highlight', true) ?? ($packages[0] ?? null);
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-[#FDF7F8] text-[#2D1F24] pb-24" fonts="Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700">
    <div x-data="{ selectedPkg: @json((string) ($defaultPkg['name'] ?? '')), selectedPkgId: @json((string) ($defaultPkg['id'] ?? '')), openFaq: 0 }">
        <main class="mx-auto max-w-xl px-4 py-10 sm:py-14 space-y-10">
            {{-- Soft Editorial Wellness Hero --}}
            <header class="rounded-3xl bg-white border border-[#F1DCE2] p-6 sm:p-9 text-center">
                <span class="inline-block rounded-full bg-[#FCEBF0] px-3.5 py-1 text-xs font-semibold" style="color: var(--accent);">
                    {{ $hero['badge'] ?? 'Penawaran Spesial' }}
                </span>
                <h1 class="mt-4 text-3xl sm:text-4xl font-serif font-bold leading-tight text-[#2D1F24]">
                    {{ $hero['headline'] ?? $page->title }}
                </h1>
                @if(!empty($hero['subheadline']))
                    <p class="mt-3 text-sm leading-relaxed text-[#6E5660]">{{ $hero['subheadline'] }}</p>
                @endif

                <div class="mt-6 overflow-hidden rounded-2xl aspect-[4/3] bg-[#F8E9EE]">
                    @include('templates.partials.media-img', ['path' => $hero['hero_image_path'] ?? null, 'alt' => $hero['headline'] ?? $page->title, 'fallbackText' => $hero['headline'] ?? 'S', 'fallbackClass' => 'bg-[#9D174D] text-white text-3xl font-serif'])
                </div>

                <div class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#FDF7F8] border border-[#F1DCE2] px-4 py-1.5 text-xs font-semibold"
                     x-data="eventCountdown({ mode: @json((string) ($hero['countdown_mode'] ?? 'evergreen_minutes')), value: {{ (int) ($hero['countdown_value'] ?? 180) }}, slug: @json($page->slug) })">
                    <span class="text-[#6E5660]">Promo berakhir:</span>
                    <span class="font-mono font-bold" style="color: var(--accent);"><span x-text="hours">00</span>:<span x-text="minutes">00</span>:<span x-text="seconds">00</span></span>
                </div>

                <div class="mt-6">
                    <a href="#order-soft" class="inline-flex min-h-[48px] w-full items-center justify-center rounded-full px-6 text-sm font-bold text-white shadow-sm" style="background-color: var(--accent);">
                        {{ $hero['cta_label'] ?? 'Pesan Sekarang' }}
                    </a>
                </div>
            </header>

            @if(count($benefits) > 0)
                <section class="grid gap-3.5 sm:grid-cols-3">
                    @foreach($benefits as $benefit)
                        <div class="rounded-2xl bg-white border border-[#F1DCE2] p-4">
                            <h2 class="text-sm font-bold text-[#2D1F24]">{{ $benefit['title'] ?? '' }}</h2>
                            <p class="mt-1 text-xs leading-relaxed text-[#6E5660]">{{ $benefit['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </section>
            @endif

            @if(count($packages) > 0)
                <section class="space-y-3">
                    <h2 class="text-center text-2xl font-serif font-bold text-[#2D1F24]">Pilihan Paket Perawatan</h2>
                    @foreach($packages as $pkg)
                        @php $pkgId = (string) ($pkg['id'] ?? $loop->index); $pkgName = (string) ($pkg['name'] ?? ''); @endphp
                        <button type="button" @click="selectedPkg = @json($pkgName); selectedPkgId = @json($pkgId)"
                                class="w-full rounded-2xl border-2 bg-white p-4 text-left flex items-center justify-between gap-3 cursor-pointer"
                                :class="selectedPkgId === @json($pkgId) ? 'border-[var(--accent)]' : 'border-[#F1DCE2]'">
                            <div>
                                <p class="text-sm font-bold text-[#2D1F24]">{{ $pkgName }}</p>
                                @if(!empty($pkg['original_price']))
                                    <p class="text-xs text-[#9E848E] line-through">Rp {{ number_format((int) $pkg['original_price'], 0, ',', '.') }}</p>
                                @endif
                            </div>
                            <p class="text-base font-extrabold tabular-nums" style="color: var(--accent);">Rp {{ number_format((int) ($pkg['promo_price'] ?? 0), 0, ',', '.') }}</p>
                        </button>
                    @endforeach
                </section>
            @endif

            @if(count($testimonials) > 0)
                <section class="rounded-3xl bg-white border border-[#F1DCE2] p-6 space-y-4">
                    <h2 class="text-center text-2xl font-serif font-bold text-[#2D1F24]">Cerita Pelanggan</h2>
                    @foreach($testimonials as $testi)
                        <blockquote class="rounded-2xl bg-[#FDF7F8] p-4 text-sm italic text-[#4F3B43]">
                            &ldquo;{{ $testi['quote'] ?? '' }}&rdquo;
                            <footer class="mt-1.5 not-italic text-xs font-bold" style="color: var(--accent);">&mdash; {{ $testi['name'] ?? '' }}</footer>
                        </blockquote>
                    @endforeach
                </section>
            @endif

            <section id="order-soft" class="rounded-3xl bg-white border border-[#F1DCE2] p-6 sm:p-7">
                <h2 class="text-center text-2xl font-serif font-bold text-[#2D1F24]">Pesan Paket Anda</h2>
                @if($isPreview)
                    <p class="mt-3 text-center text-xs text-[#6E5660]">Formulir order aktif setelah halaman diterbitkan.</p>
                @else
                    <form method="POST" action="{{ route('public.submit', $page->slug) }}"
                          x-data="csrfGuard('{{ csrf_token() }}')" @focusin="ensureFreshToken()"
                          class="mt-5 space-y-3.5">
                        <input type="hidden" name="_token" :value="token">
                        <input type="hidden" name="submission_type" value="quick_order">
                        <input type="hidden" name="form_rendered_at" value="{{ encrypt((string) now()->timestamp) }}">
                        <input type="hidden" name="meta[package_id]" :value="selectedPkgId">
                        <div class="hidden" aria-hidden="true"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>

                        <div>
                            <label for="soft_pkg" class="block text-xs font-semibold text-[#6E5660] mb-1">Paket Pilihan</label>
                            <input id="soft_pkg" name="meta[package_name]" type="text" x-model="selectedPkg" required class="w-full min-h-[44px] rounded-xl border border-[#EBD2DA] bg-[#FDF7F8] px-3.5 text-sm font-semibold">
                        </div>
                        <div>
                            <label for="soft_name" class="block text-xs font-semibold text-[#6E5660] mb-1">Nama Lengkap</label>
                            <input id="soft_name" name="sender_name" type="text" value="{{ old('sender_name') }}" required class="w-full min-h-[44px] rounded-xl border border-[#EBD2DA] px-3.5 text-sm">
                        </div>
                        <div>
                            <label for="soft_wa" class="block text-xs font-semibold text-[#6E5660] mb-1">Nomor WhatsApp</label>
                            <input id="soft_wa" name="sender_contact" type="tel" value="{{ old('sender_contact') }}" required class="w-full min-h-[44px] rounded-xl border border-[#EBD2DA] px-3.5 text-sm">
                        </div>
                        <div>
                            <label for="soft_note" class="block text-xs font-semibold text-[#6E5660] mb-1">Kota &amp; Catatan Pengiriman</label>
                            <textarea id="soft_note" name="message" rows="2" class="w-full rounded-xl border border-[#EBD2DA] px-3.5 py-2.5 text-sm">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="min-h-[48px] w-full rounded-full text-sm font-bold text-white cursor-pointer" style="background-color: var(--accent);">Konfirmasi Pesanan</button>
                        @if($waPhone !== '')
                            <a :href="'https://wa.me/{{ $waPhone }}?text=' + encodeURIComponent('Halo, saya ingin pesan ' + selectedPkg)" target="_blank" rel="noopener noreferrer"
                               onclick="window.sliraTrackWaClick(@json($page->slug))"
                               class="flex min-h-[44px] w-full items-center justify-center rounded-full border border-[#EBD2DA] text-xs font-bold text-[#2D1F24]">
                                Konsultasi via WhatsApp
                            </a>
                        @endif
                    </form>
                @endif
            </section>

            <x-watermark-footer :page="$page" :isPreview="$isPreview" />
        </main>
    </div>
</x-layouts.microsite>
