<x-layouts.marketing
    title="slira.id — Buat Micro-Site Instan untuk Bisnis, Sales & Undangan"
    description="Satu platform untuk membuat kartu nama sales, undangan pernikahan digital, links hub masjid & UMKM, QR menu kafe, CV freelancer, dan halaman promo. Terbit cepat di slira.id/nama-anda."
    :schema="$schema"
>
    {{-- Hero Section --}}
    <section class="relative overflow-hidden border-b border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 rounded-full border border-brand-100 bg-brand-50 px-3.5 py-1.5 text-xs font-semibold text-brand-700">
                        <span>{{ $templateCount }} Template Siap Pakai</span>
                        <span class="h-1 w-1 rounded-full bg-brand-500"></span>
                        <span>Terbit &lt; 5 Menit</span>
                    </div>

                    <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-ink sm:text-5xl sm:leading-[1.12]">
                        Satu tautan cepat untuk jualan, undangan, dan profil usaha Anda.
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-ink-secondary sm:text-lg">
                        Terbitkan halaman web rapi di <span class="font-mono font-semibold text-brand-700">slira.id/nama-anda</span> tanpa menulis kode. Dirancang ringan untuk jaringan seluler Indonesia, langsung cantik saat dibagikan ke WhatsApp dan ramah Google.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <x-button :href="auth()->check() ? route('dashboard.pages.create') : route('register')" variant="cta" size="lg">
                            Buat Halaman Gratis Sekarang
                        </x-button>
                        <x-button :href="route('marketing.templates')" variant="secondary" size="lg">
                            Jelajahi {{ $templateCount }} Template
                        </x-button>
                    </div>

                    <dl class="mt-10 grid grid-cols-3 gap-4 border-t border-line pt-6 max-w-lg">
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Kategori Halaman</dt>
                            <dd class="mt-1 text-xl font-extrabold text-ink">6 Tipe</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Kompresi Foto</dt>
                            <dd class="mt-1 text-xl font-extrabold text-ink">WebP &le; 250KB</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Mulai Dari</dt>
                            <dd class="mt-1 text-xl font-extrabold text-ink">Rp 0</dd>
                        </div>
                    </dl>
                </div>

                {{-- Interactive Phone Showcase --}}
                <div class="lg:col-span-5">
                    <div class="mx-auto max-w-sm rounded-[2rem] border-8 border-slate-900 bg-surface shadow-[var(--shadow-float)] overflow-hidden">
                        <div class="bg-slate-900 px-4 py-2.5 flex items-center justify-between text-[11px] text-slate-300">
                            <span class="font-mono">slira.id/budi-toyota</span>
                            <span class="rounded bg-emerald-500/20 px-1.5 py-0.5 text-emerald-300 font-semibold">Live</span>
                        </div>
                        <div class="p-5 space-y-4">
                            <div class="flex items-center gap-3.5">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-600 text-base font-extrabold text-white">BS</div>
                                <div>
                                    <p class="text-sm font-bold text-ink">Budi Santoso</p>
                                    <p class="text-xs text-ink-muted">Senior Sales Executive • Auto2000</p>
                                </div>
                            </div>
                            <div class="rounded-xl border border-line bg-canvas p-3.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-ink">All New Avanza 1.5 G CVT</span>
                                    <span class="rounded-full bg-cta-50 px-2 py-0.5 text-[10px] font-bold text-cta-700">Promo DP</span>
                                </div>
                                <p class="mt-1 text-sm font-extrabold text-brand-700">Mulai Rp 276,7 Juta</p>
                                <p class="mt-1 text-[11px] text-ink-muted">Simulasi cicilan instan &amp; tombol WhatsApp otomatis per unit.</p>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ url('/budi-toyota') }}" class="flex min-h-[40px] items-center justify-center rounded-lg bg-brand-600 text-xs font-semibold text-white hover:bg-brand-700">Buka Demo Live</a>
                                <a href="{{ url('/romeo-juliet') }}" class="flex min-h-[40px] items-center justify-center rounded-lg border border-line text-xs font-semibold text-ink hover:bg-surface-muted">Demo Undangan</a>
                            </div>
                            <div class="pt-2 border-t border-line flex flex-wrap gap-1.5 text-[11px]">
                                <a href="{{ url('/masjid-al-ikhlas') }}" class="rounded-md bg-surface-muted px-2 py-1 font-mono text-ink-secondary hover:text-brand-600">/masjid-al-ikhlas</a>
                                <a href="{{ url('/kopi-senja') }}" class="rounded-md bg-surface-muted px-2 py-1 font-mono text-ink-secondary hover:text-brand-600">/kopi-senja</a>
                                <a href="{{ url('/rina-designer') }}" class="rounded-md bg-surface-muted px-2 py-1 font-mono text-ink-secondary hover:text-brand-600">/rina-designer</a>
                                <a href="{{ url('/serum-glow') }}" class="rounded-md bg-surface-muted px-2 py-1 font-mono text-ink-secondary hover:text-brand-600">/serum-glow</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6 Categories Section --}}
    <section id="fitur" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <div class="max-w-2xl">
            <h2 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                Enam kategori micro-site dalam satu dashboard
            </h2>
            <p class="mt-3 text-base text-ink-muted">
                Setiap kategori dilengkapi formulir terstruktur dan fitur interaktif khusus sesuai kebutuhan lapangan, bukan sekadar daftar tautan kosong.
            </p>
        </div>

        @php
            $demoSlugs = [
                'sales_portfolio' => 'budi-toyota',
                'event_invitation' => 'romeo-juliet',
                'links_hub' => 'masjid-al-ikhlas',
                'digital_menu' => 'kopi-senja',
                'freelancer_cv' => 'rina-designer',
                'promo_landing' => 'serum-glow',
            ];
        @endphp

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($pageTypes as $type)
                <x-card class="flex flex-col justify-between hover:border-brand-500/50 transition-colors">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <x-badge variant="brand">{{ $type->shortLabel() }}</x-badge>
                            <span class="font-mono text-xs text-ink-muted">/{{ $demoSlugs[$type->value] }}</span>
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-ink">{{ $type->label() }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $type->description() }}</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-line flex items-center justify-between gap-2">
                        <a href="{{ url('/' . $demoSlugs[$type->value]) }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Lihat contoh live</a>
                        <a href="{{ route('marketing.templates', ['type' => $type->value]) }}" class="text-xs font-medium text-ink-muted hover:text-ink">Pilih desain</a>
                    </div>
                </x-card>
            @endforeach
        </div>
    </section>

    {{-- Why slira.id --}}
    <section class="border-y border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-3">
                <div>
                    <h2 class="text-lg font-bold text-ink">Cepat dibuka di jaringan 4G</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                        Dirender langsung sebagai HTML murni dari server dengan kompresi gambar WebP otomatis di bawah 250 KB. Pengunjung tidak menunggu loading berat saat klik tautan dari WhatsApp.
                    </p>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-ink">Preview WhatsApp &amp; SEO rapi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                        Setiap halaman otomatis membawa OpenGraph thumbnail, URL kanonikal bersih, serta JSON-LD terstruktur agar lebih mudah ditemukan di Google.
                    </p>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-ink">Interaksi langsung masuk dashboard</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                        Pantau jumlah kunjungan harian, klik WhatsApp, ucapan RSVP undangan, hingga prospek penawaran pelanggan lengkap dengan ekspor CSV.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Bottom CTA --}}
    <section class="mx-auto max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
        <div class="rounded-[var(--radius-card)] bg-slate-900 px-6 py-12 text-center text-white sm:px-12">
            <h2 class="text-2xl font-extrabold sm:text-3xl">Amankan nama tautan Anda hari ini</h2>
            <p class="mx-auto mt-3 max-w-xl text-sm text-slate-300 sm:text-base">
                Daftar gratis 1 klik dengan Google atau email, pilih template, dan bagikan tautan profesional Anda dalam hitungan menit.
            </p>
            <div class="mt-7 flex flex-col sm:flex-row justify-center gap-3">
                <x-button :href="route('register')" variant="cta" size="lg">Daftar Gratis Sekarang</x-button>
                <x-button :href="route('marketing.pricing')" variant="secondary" size="lg">Lihat Paket &amp; Reseller</x-button>
            </div>
        </div>
    </section>
</x-layouts.marketing>
