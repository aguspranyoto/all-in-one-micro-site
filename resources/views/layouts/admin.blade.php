@props(['title' => 'Admin Panel'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} — Admin slira.id</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink antialiased" x-data="{ menuOpen: false }">
    <header class="sticky top-0 z-40 border-b border-slate-800 bg-slate-900 text-white">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <x-brand-logo :dark="true" />
                    <span class="rounded-md bg-cta-600 px-2 py-0.5 text-[11px] font-bold tracking-wide text-white">ADMIN</span>
                </a>
                <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'bg-white/15 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">Ringkasan</a>
                    <a href="{{ route('admin.users.index') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.users.*') ? 'bg-white/15 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">Pengguna</a>
                    <a href="{{ route('admin.pages.index') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.pages.*') ? 'bg-white/15 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">Halaman & Moderasi</a>
                    <a href="{{ route('admin.transactions.index') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('admin.transactions.*') ? 'bg-white/15 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">Transaksi</a>
                </nav>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-slate-300 hover:text-white">Ke Dashboard User</a>
                <button type="button" @click="menuOpen = !menuOpen" class="md:hidden p-2 rounded-lg bg-white/10 cursor-pointer" aria-label="Menu Admin">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
        <div x-show="menuOpen" x-cloak class="md:hidden border-t border-slate-800 px-4 py-3 space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-slate-200 hover:bg-white/10">Ringkasan</a>
            <a href="{{ route('admin.users.index') }}" class="block rounded-lg px-3 py-2 text-slate-200 hover:bg-white/10">Pengguna</a>
            <a href="{{ route('admin.pages.index') }}" class="block rounded-lg px-3 py-2 text-slate-200 hover:bg-white/10">Halaman & Moderasi</a>
            <a href="{{ route('admin.transactions.index') }}" class="block rounded-lg px-3 py-2 text-slate-200 hover:bg-white/10">Transaksi</a>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        @if(session('success'))
            <x-alert variant="success" class="mb-6">{{ session('success') }}</x-alert>
        @endif
        @if(session('error'))
            <x-alert variant="danger" class="mb-6">{{ session('error') }}</x-alert>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
