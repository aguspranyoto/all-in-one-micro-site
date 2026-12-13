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

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-white text-slate-900 pb-24">
    <div x-data="{ selectedPkg: @json((string) ($defaultPkg['name'] ?? '')), selectedPkgId: @json((string) ($defaultPkg['id'] ?? '')), openFaq: 0 }">
        {{-- Top Urgency Countdown Strip --}}
        <div class="bg-slate-950 text-white px-4 py-2.5 text-center text-xs font-semibold"
             x-data="eventCountdown({ mode: @json((string) ($hero['countdown_mode'] ?? 'evergreen_minutes')), value: {{ (int) ($hero['countdown_value'] ?? 180) }}, targetIso: @json((string) ($hero['countdown_value'] ?? '')), slug: @json($page->slug) })">
            <span>{{ $hero['badge'] ?? 'PROMO TERBATAS HARI INI' }}</span>
            <span class="mx-2 opacity-40">|</span>
            <span class="font-mono font-bold text-amber-400">
                Berakhir dalam <span x-text="hours">00</span>:<span x-text="minutes">00</span>:<span x-text="seconds">00</span>
            </span>
        </div>

        <main class="mx-auto max-w-2xl px-4 py-8 sm:px-6 space-y-10">
            {{-- Direct-Response Hero --}}
            <header class="text-center">
                <span class="inline-block rounded-full px-3.5 py-1 text-xs font-extrabold text-white" style="background-color: var(--accent);">
                    {{ $hero['badge'] ?? 'PROMO SPESIAL' }}
                </span>
                <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 leading-tight">
                    {{ $hero['headline'] ?? $page->title }}
                </h1>
                @if(!empty($hero['subheadline']))
                    <p class="mt-3 text-base text-slate-600 leading-relaxed">{{ $hero['subheadline'] }}</p>
                @endif

                <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200 aspect-[16/10] bg-slate-100">
                    @include('templates.partials.media-img', [
                        'path' => $hero['hero_image_path'] ?? null,
                        'alt' => $hero['headline'] ?? $page->title,
                        'fallbackText' => $hero['headline'] ?? 'P',
                        'fallbackClass' => 'bg-gradient-to-br from-red-600 to-rose-800 text-white text-3xl',
                    ])
                </div>

                <a href="#pesan-sekarang"
                   class="mt-6 inline-flex min-h-[52px] w-full sm:w-auto items-center justify-center rounded-2xl px-8 text-base font-extrabold text-white shadow-md transition hover:opacity-95"
                   style="background-color: var(--accent);">
                    {{ $hero['cta_label'] ?? 'Ambil Promo Sekarang' }}
                </a>
            </header>

            {{-- Benefits --}}
            @if(count($benefits) > 0)
                <section class="rounded-3xl bg-slate-50 border border-slate-200 p-6">
                    <h2 class="text-xl font-extrabold text-slate-900">Mengapa Memilih Produk Ini?</h2>
                    <div class="mt-4 space-y-3.5">
                        @foreach($benefits as $benefit)
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-white text-xs font-bold" style="background-color: var(--accent);">&#10003;</span>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">{{ $benefit['title'] ?? '' }}</h3>
                                    <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ $benefit['description'] ?? '' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Before - After --}}
            @if(!empty($beforeAfter['enabled']))
                <section class="rounded-3xl border border-slate-200 p-6">
                    <h2 class="text-xl font-extrabold text-slate-900 text-center">Perbedaan Sebelum &amp; Sesudah</h2>
                    @if(!empty($beforeAfter['image_path']))
                        <div class="mt-4 overflow-hidden rounded-2xl">
                            @include('templates.partials.media-img', ['path' => $beforeAfter['image_path'], 'alt' => 'Perbandingan Before After', 'class' => 'w-full h-auto'])
                        </div>
                    @endif
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl bg-slate-100 p-4">
                            <p class="text-xs font-extrabold text-slate-500">SEBELUM</p>
                            <p class="mt-1 text-sm font-medium text-slate-800">{{ $beforeAfter['before_label'] ?? '' }}</p>
                        </div>
                        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4">
                            <p class="text-xs font-extrabold text-emerald-700">SESUDAH</p>
                            <p class="mt-1 text-sm font-semibold text-emerald-950">{{ $beforeAfter['after_label'] ?? '' }}</p>
                        </div>
                    </div>
                </section>
            @endif

            {{-- Packages --}}
            @if(count($packages) > 0)
                <section>
                    <h2 class="text-xl font-extrabold text-slate-900 text-center">Pilih Paket Hemat Anda</h2>
                    <div class="mt-4 space-y-3">
                        @foreach($packages as $pkg)
                            @php
                                $pkgId = (string) ($pkg['id'] ?? $loop->index);
                                $pkgName = (string) ($pkg['name'] ?? '');
                            @endphp
                            <button type="button" @click="selectedPkg = @json($pkgName); selectedPkgId = @json($pkgId)"
                                    class="w-full text-left rounded-2xl border-2 p-4 sm:p-5 transition cursor-pointer flex items-center justify-between gap-4"
                                    :class="selectedPkgId === @json($pkgId) ? 'border-[var(--accent)] bg-red-50/40' : 'border-slate-200 bg-white'">
                                <div>
                                    @if(!empty($pkg['highlight']))
                                        <span class="inline-block mb-1 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold text-white" style="background-color: var(--accent);">PALING HEMAT</span>
                                    @endif
                                    <h3 class="text-sm sm:text-base font-bold text-slate-900">{{ $pkgName }}</h3>
                                    @if(!empty($pkg['original_price']))
                                        <p class="text-xs text-slate-400 line-through tabular-nums">Rp {{ number_format((int) $pkg['original_price'], 0, ',', '.') }}</p>
                                    @endif
                                </div>
                                <p class="text-lg sm:text-xl font-extrabold tabular-nums shrink-0" style="color: var(--accent);">
                                    Rp {{ number_format((int) ($pkg['promo_price'] ?? 0), 0, ',', '.') }}
                                </p>
                            </button>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Testimonials --}}
            @if(count($testimonials) > 0)
                <section>
                    <h2 class="text-xl font-extrabold text-slate-900 text-center">Testimoni Pembeli</h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach($testimonials as $testi)
                            <blockquote class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
                                &ldquo;{{ $testi['quote'] ?? '' }}&rdquo;
                                <footer class="mt-2 text-xs font-bold text-slate-900">&mdash; {{ $testi['name'] ?? '' }}</footer>
                            </blockquote>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- FAQ Accordion --}}
            @if(count($faqs) > 0)
                <section>
                    <h2 class="text-xl font-extrabold text-slate-900 text-center">Pertanyaan Umum</h2>
                    <div class="mt-4 space-y-2.5">
                        @foreach($faqs as $idx => $faq)
                            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
                                <button type="button" @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                                        class="flex min-h-[48px] w-full items-center justify-between px-4 py-3 text-left text-sm font-bold text-slate-900 cursor-pointer">
                                    <span>{{ $faq['question'] ?? '' }}</span>
                                    <span class="text-slate-400" x-text="openFaq === {{ $idx }} ? '−' : '+'">+</span>
                                </button>
                                <div x-show="openFaq === {{ $idx }}" x-cloak class="border-t border-slate-100 px-4 py-3 text-xs leading-relaxed text-slate-600">
                                    {{ $faq['answer'] ?? '' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Quick Order Form --}}
            <section id="pesan-sekarang" class="rounded-3xl border-2 p-6 sm:p-7 bg-white shadow-sm" style="border-color: var(--accent);">
                <h2 class="text-xl font-extrabold text-slate-900">Formulir Pesanan Cepat</h2>
                <p class="mt-1 text-xs text-slate-500">Isi data pengiriman Anda. Pesanan tercatat langsung dan dapat dikonfirmasi via WhatsApp.</p>

                @if($isPreview)
                    <p class="mt-4 text-xs text-slate-500">Formulir order cepat aktif setelah halaman diterbitkan.</p>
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
                            <label for="order_pkg" class="block text-xs font-semibold text-slate-700 mb-1">Paket Dipilih</label>
                            <input id="order_pkg" name="meta[package_name]" type="text" x-model="selectedPkg" required class="w-full min-h-[44px] rounded-xl border border-slate-300 bg-slate-50 px-3.5 text-sm font-semibold text-slate-900">
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="order_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Penerima</label>
                                <input id="order_name" name="sender_name" type="text" value="{{ old('sender_name') }}" required maxlength="100" class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3.5 text-sm">
                            </div>
                            <div>
                                <label for="order_wa" class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp</label>
                                <input id="order_wa" name="sender_contact" type="tel" value="{{ old('sender_contact') }}" required maxlength="60" placeholder="0812xxxxxxxx" class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3.5 text-sm">
                            </div>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-3">
                            <div>
                                <label for="order_qty" class="block text-xs font-semibold text-slate-700 mb-1">Jumlah</label>
                                <input id="order_qty" name="meta[quantity]" type="number" min="1" max="50" value="{{ old('meta.quantity', 1) }}" class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3.5 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="order_city" class="block text-xs font-semibold text-slate-700 mb-1">Kota / Kecamatan</label>
                                <input id="order_city" name="meta[city]" type="text" value="{{ old('meta.city') }}" placeholder="Contoh: Bekasi Selatan" class="w-full min-h-[44px] rounded-xl border border-slate-300 px-3.5 text-sm">
                            </div>
                        </div>

                        <div>
                            <label for="order_note" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Singkat / Metode Bayar (COD / Transfer)</label>
                            <textarea id="order_note" name="message" rows="2" maxlength="500" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="min-h-[48px] w-full rounded-xl text-sm font-extrabold text-white shadow-sm cursor-pointer transition hover:opacity-95" style="background-color: var(--accent);">
                            Kirim Pesanan Sekarang
                        </button>

                        @if($waPhone !== '' && !empty($orderForm['redirect_to_wa']))
                            <a :href="'https://wa.me/{{ $waPhone }}?text=' + encodeURIComponent('Halo, saya mau pesan ' + selectedPkg)"
                               target="_blank" rel="noopener noreferrer"
                               onclick="window.sliraTrackWaClick(@json($page->slug))"
                               class="flex min-h-[44px] w-full items-center justify-center rounded-xl bg-emerald-600 text-xs font-bold text-white hover:bg-emerald-700">
                                Atau Pesan Langsung via WhatsApp
                            </a>
                        @endif
                    </form>
                @endif
            </section>

            <x-watermark-footer :page="$page" :isPreview="$isPreview" />
        </main>

        {{-- Sticky Mobile Conversion CTA Bar --}}
        <div class="fixed bottom-0 inset-x-0 z-40 border-t border-slate-200 bg-white/95 backdrop-blur px-4 py-3 sm:hidden">
            <a href="#pesan-sekarang" class="flex min-h-[46px] w-full items-center justify-center rounded-xl text-sm font-extrabold text-white shadow" style="background-color: var(--accent);">
                {{ $hero['cta_label'] ?? 'Ambil Promo Sekarang' }}
            </a>
        </div>
    </div>
</x-layouts.microsite>
