<x-layouts.marketing
    title="Harga & Paket slira.id — Gratis, Pay-Per-Event, Pro & Reseller"
    description="Pilih paket slira.id sesuai kebutuhan Anda: Freemium Rp 0 selamanya, Pay-Per-Event mulai Rp 49.000, Pro Bulanan Rp 39.000, atau Kredit Reseller untuk agensi."
    :schema="$schema"
>
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                Harga transparan sesuai cara Anda memakai micro-site
            </h1>
            <p class="mt-3 text-base text-ink-muted">
                Mulai gratis tanpa kartu kredit. Upgrade ke sekali bayar untuk acara atau langganan Pro untuk bisnis aktif.
            </p>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-4">
            {{-- Free --}}
            <x-card class="flex flex-col justify-between">
                <div>
                    <x-badge variant="neutral">Freemium</x-badge>
                    <h2 class="mt-4 text-lg font-bold text-ink">Gratis Selamanya</h2>
                    <p class="mt-2 text-3xl font-extrabold text-ink">Rp 0</p>
                    <p class="mt-1 text-xs text-ink-muted">Cocok untuk coba &amp; halaman profil dasar</p>
                    <ul class="mt-6 space-y-2.5 text-sm text-ink-secondary">
                        <li>1 halaman aktif selamanya</li>
                        <li>Tipe Links Hub &amp; Freelancer CV</li>
                        <li>Template standar siap pakai</li>
                        <li>Maksimal 8 tautan &amp; 3 foto WebP</li>
                        <li>Analitik 7 hari terakhir</li>
                        <li>Watermark slira.id di footer</li>
                    </ul>
                </div>
                <div class="mt-8">
                    <x-button :href="auth()->check() ? route('dashboard') : route('register')" variant="secondary" class="w-full">Mulai Gratis</x-button>
                </div>
            </x-card>

            {{-- Pay-Per-Event --}}
            <x-card class="flex flex-col justify-between">
                <div>
                    <x-badge variant="brand">Sekali Bayar</x-badge>
                    <h2 class="mt-4 text-lg font-bold text-ink">Pay-Per-Event</h2>
                    <p class="mt-2 text-3xl font-extrabold text-ink">Rp 49.000</p>
                    <p class="mt-1 text-xs text-ink-muted">6 bulan (atau Rp 99.000 untuk 12 bulan)</p>
                    <ul class="mt-6 space-y-2.5 text-sm text-ink-secondary">
                        <li>Bebas watermark slira.id</li>
                        <li>Ideal untuk Undangan &amp; Promo Produk</li>
                        <li>Semua template premium tipe terkait</li>
                        <li>Hingga 15 foto galeri WebP</li>
                        <li>RSVP, ucapan &amp; leads tak terbatas</li>
                        <li>Ekspor data tamu/leads ke CSV</li>
                    </ul>
                </div>
                <div class="mt-8">
                    <x-button :href="auth()->check() ? route('dashboard.billing.index') : route('register')" variant="primary" class="w-full">Pilih Pay-Per-Event</x-button>
                </div>
            </x-card>

            {{-- Pro --}}
            <x-card class="flex flex-col justify-between border-2 border-brand-600 relative">
                <div>
                    <x-badge variant="cta">Paling Populer</x-badge>
                    <h2 class="mt-4 text-lg font-bold text-ink">Pro Bisnis</h2>
                    <p class="mt-2 text-3xl font-extrabold text-ink">Rp 39.000<span class="text-sm font-medium text-ink-muted">/bln</span></p>
                    <p class="mt-1 text-xs text-ink-muted">Atau Rp 299.000/tahun (hemat 36%)</p>
                    <ul class="mt-6 space-y-2.5 text-sm text-ink-secondary">
                        <li>Hingga 5 halaman aktif semua 6 kategori</li>
                        <li>Bebas watermark di semua halaman</li>
                        <li>Akses penuh seluruh 18 template</li>
                        <li>Hingga 50 produk/menu &amp; 20 foto</li>
                        <li>Analitik 90 hari &amp; pelacakan klik WA</li>
                        <li>Ekspor CSV leads, RSVP &amp; order</li>
                    </ul>
                </div>
                <div class="mt-8">
                    <x-button :href="auth()->check() ? route('dashboard.billing.index') : route('register')" variant="cta" class="w-full">Upgrade ke Pro</x-button>
                </div>
            </x-card>

            {{-- Reseller --}}
            <x-card class="flex flex-col justify-between">
                <div>
                    <x-badge variant="success">WO &amp; Agency</x-badge>
                    <h2 class="mt-4 text-lg font-bold text-ink">Reseller Kredit</h2>
                    <p class="mt-2 text-3xl font-extrabold text-ink">Rp 290.000</p>
                    <p class="mt-1 text-xs text-ink-muted">10 kredit (Rp 29rb/halaman aktif 12 bln)</p>
                    <ul class="mt-6 space-y-2.5 text-sm text-ink-secondary">
                        <li>1 kredit = 1 halaman premium 12 bulan</li>
                        <li>Tersedia paket 25 kredit (Rp 625.000)</li>
                        <li>Kelola banyak halaman klien dalam 1 akun</li>
                        <li>Semua template premium &amp; bebas watermark</li>
                        <li>Kredit tidak hangus sebelum dipakai</li>
                    </ul>
                </div>
                <div class="mt-8">
                    <x-button :href="auth()->check() ? route('dashboard.billing.index') : route('register')" variant="secondary" class="w-full">Beli Kredit Reseller</x-button>
                </div>
            </x-card>
        </div>

        {{-- FAQ --}}
        <div class="mx-auto mt-16 max-w-3xl">
            <h2 class="text-2xl font-extrabold text-ink text-center">Pertanyaan yang Sering Diajukan</h2>
            <div class="mt-6 space-y-3" x-data="{ openFaq: 1 }">
                @php
                    $faqs = [
                        1 => ['q' => 'Apakah saya bisa membuat micro-site gratis di slira.id?', 'a' => 'Ya. Paket Freemium Rp 0 selamanya sudah termasuk 1 halaman aktif dengan template standar dan URL slira.id/nama-anda.'],
                        2 => ['q' => 'Apa bedanya paket Pay-Per-Event dan Pro Langganan?', 'a' => 'Pay-Per-Event dibayar sekali saja untuk 1 halaman aktif 6 atau 12 bulan (cocok untuk undangan pernikahan atau promo musiman). Paket Pro cocok untuk bisnis, sales, dan kafe yang mengelola hingga 5 halaman sekaligus.'],
                        3 => ['q' => 'Apa yang terjadi saat masa aktif halaman berbayar habis?', 'a' => 'Data halaman Anda tetap tersimpan aman minimal 90 hari. Halaman menampilkan pemberitahuan masa aktif berakhir dan bisa diperpanjang kapan saja dari dashboard.'],
                    ];
                @endphp
                @foreach($faqs as $idx => $faq)
                    <div class="rounded-[var(--radius-card)] border border-line bg-surface overflow-hidden">
                        <button type="button" @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                                class="flex min-h-[52px] w-full items-center justify-between px-5 py-4 text-left text-sm font-semibold text-ink cursor-pointer">
                            <span>{{ $faq['q'] }}</span>
                            <svg class="h-4 w-4 shrink-0 text-ink-muted transition-transform" :class="openFaq === {{ $idx }} && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="openFaq === {{ $idx }}" x-cloak class="border-t border-line px-5 py-4 text-sm leading-relaxed text-ink-muted">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.marketing>
