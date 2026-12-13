@props([
    'title' => 'slira.id — Buat Micro-Site Instan untuk Bisnis, Sales & Undangan',
    'description' => 'Platform micro-site builder instan Indonesia. Buat kartu nama sales, undangan pernikahan digital, links hub masjid & UMKM, QR menu kafe, CV freelancer, dan promo landing di slira.id.',
    'canonical' => null,
    'robots' => 'index, follow',
    'ogImage' => null,
    'schema' => null,
])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-head :title="$title" :description="$description" :canonical="$canonical" :robots="$robots" :ogImage="$ogImage" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if($schema)
        <x-json-ld :schema="$schema" />
    @endif
</head>
<body class="min-h-screen flex flex-col bg-canvas text-ink antialiased" x-data="{ mobileNav: false }">
    <header class="sticky top-0 z-40 border-b border-line/80 bg-surface/90 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 rounded-lg">
                <x-brand-logo />
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-ink-secondary" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}#fitur" class="hover:text-brand-600 transition-colors">6 Kategori</a>
                <a href="{{ route('marketing.templates') }}" class="{{ request()->routeIs('marketing.templates') ? 'text-brand-600 font-semibold' : 'hover:text-brand-600' }} transition-colors">Katalog Template</a>
                <a href="{{ route('marketing.pricing') }}" class="{{ request()->routeIs('marketing.pricing') ? 'text-brand-600 font-semibold' : 'hover:text-brand-600' }} transition-colors">Harga</a>
            </nav>

            <div class="hidden md:flex items-center gap-2.5">
                @auth
                    <x-button :href="route('dashboard')" variant="primary" size="sm">Buka Dashboard</x-button>
                @else
                    <x-button :href="route('login')" variant="ghost" size="sm">Masuk</x-button>
                    <x-button :href="route('register')" variant="cta" size="sm">Buat Halaman Gratis</x-button>
                @endauth
            </div>

            <button type="button" @click="mobileNav = !mobileNav"
                    class="md:hidden inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-line bg-surface text-ink cursor-pointer"
                    :aria-expanded="mobileNav" aria-label="Buka menu navigasi">
                <svg x-show="!mobileNav" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileNav" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div x-show="mobileNav" x-cloak class="md:hidden border-t border-line bg-surface px-4 py-4 space-y-2">
            <a href="{{ route('home') }}#fitur" @click="mobileNav = false" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-ink-secondary hover:bg-surface-muted">6 Kategori Micro-Site</a>
            <a href="{{ route('marketing.templates') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-ink-secondary hover:bg-surface-muted">Katalog Template</a>
            <a href="{{ route('marketing.pricing') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-ink-secondary hover:bg-surface-muted">Harga & Paket</a>
            <div class="pt-3 border-t border-line flex flex-col gap-2">
                @auth
                    <x-button :href="route('dashboard')" variant="primary" class="w-full">Buka Dashboard</x-button>
                @else
                    <x-button :href="route('login')" variant="secondary" class="w-full">Masuk</x-button>
                    <x-button :href="route('register')" variant="cta" class="w-full">Buat Halaman Gratis</x-button>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="border-t border-line bg-surface mt-20">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-4">
                <div class="md:col-span-2">
                    <x-brand-logo />
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-ink-muted">
                        Platform micro-site builder instan berbasis template untuk tenaga penjual, calon pengantin, UMKM, kafe, freelancer, dan pengurus masjid di Indonesia. Cepat dibuka di 4G, siap dibagikan ke WhatsApp.
                    </p>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-ink">Produk</h2>
                    <ul class="mt-3 space-y-2 text-sm text-ink-muted">
                        <li><a href="{{ route('marketing.templates') }}" class="hover:text-brand-600">Katalog 18 Template</a></li>
                        <li><a href="{{ route('marketing.pricing') }}" class="hover:text-brand-600">Paket & Harga</a></li>
                        <li><a href="{{ url('/budi-toyota') }}" class="hover:text-brand-600">Demo Sales Portfolio</a></li>
                        <li><a href="{{ url('/romeo-juliet') }}" class="hover:text-brand-600">Demo Undangan Digital</a></li>
                        <li><a href="{{ url('/kopi-senja') }}" class="hover:text-brand-600">Demo QR Menu Kafe</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-ink">Legal & Bantuan</h2>
                    <ul class="mt-3 space-y-2 text-sm text-ink-muted">
                        <li><a href="{{ route('marketing.terms') }}" class="hover:text-brand-600">Syarat & Ketentuan</a></li>
                        <li><a href="{{ route('marketing.privacy') }}" class="hover:text-brand-600">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-brand-600">Masuk ke Dashboard</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 border-t border-line pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-ink-muted">
                <p>&copy; {{ now()->year }} slira.id. Seluruh hak cipta dilindungi.</p>
                <p>Dibangun ringan untuk kecepatan akses seluler Indonesia.</p>
            </div>
        </div>
    </footer>
</body>
</html>
