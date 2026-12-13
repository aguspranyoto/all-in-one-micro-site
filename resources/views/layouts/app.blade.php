@props(['title' => 'Dashboard'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} — Dashboard slira.id</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen lg:flex">
        {{-- Mobile Sidebar Overlay --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-50 w-64 border-r border-line bg-surface transition-transform duration-200 lg:static lg:translate-x-0 flex flex-col">
            <div class="flex h-16 items-center justify-between border-b border-line px-5">
                <a href="{{ route('dashboard') }}">
                    <x-brand-logo />
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-2 text-ink-muted hover:text-ink cursor-pointer" aria-label="Tutup menu">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 p-4 text-sm font-medium" aria-label="Menu Dashboard">
                @php
                    $navItems = [
                        ['route' => 'dashboard', 'active' => request()->routeIs('dashboard'), 'label' => 'Ringkasan', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ['route' => 'dashboard.pages.create', 'active' => request()->routeIs('dashboard.pages.create'), 'label' => 'Buat Halaman Baru', 'icon' => 'M12 4.5v15m7.5-7.5h-15'],
                        ['route' => 'dashboard.billing.index', 'active' => request()->routeIs('dashboard.billing.*'), 'label' => 'Paket & Billing', 'icon' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z'],
                        ['route' => 'profile.edit', 'active' => request()->routeIs('profile.*'), 'label' => 'Pengaturan Akun', 'icon' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex min-h-[44px] items-center gap-3 rounded-[var(--radius-control)] px-3.5 transition-colors {{ $item['active'] ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-ink-secondary hover:bg-surface-muted hover:text-ink' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach

                @if(auth()->user()?->isAdmin())
                    <div class="pt-4 mt-4 border-t border-line">
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex min-h-[44px] items-center gap-3 rounded-[var(--radius-control)] px-3.5 text-cta-700 bg-cta-50 hover:bg-orange-100 font-semibold transition-colors">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                            <span>Panel Admin</span>
                        </a>
                    </div>
                @endif
            </nav>

            <div class="border-t border-line p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-ink-muted">{{ auth()->user()->role?->label() ?? 'Pengguna' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-[40px] w-full items-center justify-center gap-2 rounded-[var(--radius-control)] border border-line bg-surface px-3 text-xs font-semibold text-ink-secondary hover:bg-surface-muted hover:text-ink cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Column --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-line bg-surface/95 backdrop-blur px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true"
                            class="lg:hidden inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-line bg-surface text-ink cursor-pointer"
                            aria-label="Buka sidebar">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    @isset($header)
                        <div>{{ $header }}</div>
                    @else
                        <h1 class="text-lg font-bold text-ink">{{ $title }}</h1>
                    @endisset
                </div>

                <div class="flex items-center gap-2.5">
                    @if(auth()->user()->isReseller() || auth()->user()->reseller_credits > 0)
                        <x-badge variant="brand">Kredit: {{ auth()->user()->reseller_credits }}</x-badge>
                    @endif
                    <x-button :href="route('marketing.templates')" variant="ghost" size="sm" class="hidden sm:inline-flex">Lihat Template</x-button>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto">
                @if(session('success'))
                    <x-alert variant="success" class="mb-6">{{ session('success') }}</x-alert>
                @endif
                @if(session('error'))
                    <x-alert variant="danger" class="mb-6">{{ session('error') }}</x-alert>
                @endif
                @if($errors->any())
                    <x-alert variant="danger" title="Periksa kembali data yang Anda masukkan:" class="mb-6">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-alert>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
