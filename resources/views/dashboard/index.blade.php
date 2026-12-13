<x-app-layout title="Ringkasan">
    <x-slot:header>
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-lg font-bold text-ink">Dashboard Micro-Site</h1>
        </div>
    </x-slot:header>

    {{-- Top Action & KPI Row --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <p class="text-sm text-ink-muted">Halo, <strong class="text-ink">{{ $user->name }}</strong>. Kelola semua halaman publik Anda di sini.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-button :href="route('dashboard.billing.index')" variant="secondary" size="sm">Upgrade / Kredit</x-button>
            <x-button :href="route('dashboard.pages.create')" variant="cta" size="sm">+ Buat Halaman Baru</x-button>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <x-card padding="p-5">
            <p class="text-xs font-medium text-ink-muted">Halaman Dimiliki</p>
            <p class="mt-2 text-2xl font-extrabold text-ink tabular-nums">{{ $pages->count() }}</p>
            <p class="mt-1 text-xs text-ink-muted">{{ $pages->where('is_active', true)->count() }} aktif publik</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs font-medium text-ink-muted">Total Kunjungan</p>
            <p class="mt-2 text-2xl font-extrabold text-brand-600 tabular-nums">{{ number_format($totalViews) }}</p>
            <p class="mt-1 text-xs text-ink-muted">Seluruh halaman Anda</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs font-medium text-ink-muted">Total Klik WhatsApp</p>
            <p class="mt-2 text-2xl font-extrabold text-success-600 tabular-nums">{{ number_format($totalWaClicks) }}</p>
            <p class="mt-1 text-xs text-ink-muted">Konversi tombol WA &amp; menu</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs font-medium text-ink-muted">Interaksi Masuk</p>
            <p class="mt-2 text-2xl font-extrabold text-cta-600 tabular-nums">{{ number_format($totalSubmissions) }}</p>
            <p class="mt-1 text-xs text-ink-muted">RSVP, leads &amp; order cepat</p>
        </x-card>
    </div>

    {{-- 14-Day Mini Trend Chart --}}
    @if($dailyStats->count() > 0)
        @php $maxViews = max(1, (int) $dailyStats->max('views')); @endphp
        <x-card class="mb-8">
            <x-slot:header>
                <div>
                    <h2 class="text-sm font-bold text-ink">Tren Kunjungan 14 Hari Terakhir</h2>
                    <p class="text-xs text-ink-muted">Gabungan seluruh halaman Anda (biru = kunjungan, hijau = klik WA).</p>
                </div>
            </x-slot:header>

            <div class="grid grid-cols-7 sm:grid-cols-14 gap-2 items-end h-36 pt-4">
                @foreach($dailyStats as $row)
                    @php
                        $pct = max(6, (int) round(($row->views / $maxViews) * 100));
                        $waPct = max(0, (int) round(($row->wa_clicks / $maxViews) * 100));
                    @endphp
                    <div class="flex flex-col items-center gap-1 h-full justify-end" title="{{ $row->date }}: {{ $row->views }} views, {{ $row->wa_clicks }} WA">
                        <div class="w-full max-w-[26px] flex items-end justify-center gap-0.5 h-28">
                            <div class="w-3 rounded-t bg-brand-600/85" style="height: {{ $pct }}%;"></div>
                            @if($waPct > 0)
                                <div class="w-1.5 rounded-t bg-success-600" style="height: {{ max(6, $waPct) }}%;"></div>
                            @endif
                        </div>
                        <span class="text-[10px] font-mono text-ink-muted">{{ \Illuminate\Support\Carbon::parse($row->date)->format('d/m') }}</span>
                    </div>
                @endforeach
            </div>
        </x-card>
    @endif

    {{-- Micro-Sites List --}}
    @if($pages->isEmpty())
        <x-empty-state
            title="Belum ada halaman micro-site"
            description="Buat halaman pertama Anda sekarang — pilih dari 6 kategori dan 18 desain template siap pakai."
        >
            <x-slot:action>
                <x-button :href="route('dashboard.pages.create')" variant="cta">Buat Halaman Pertama</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        <div class="space-y-4">
            <h2 class="text-base font-bold text-ink">Daftar Halaman Anda</h2>

            <div class="grid gap-4">
                @foreach($pages as $page)
                    <x-card padding="p-5">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-bold text-ink truncate">{{ $page->title }}</h3>
                                    <x-badge variant="brand">{{ $page->type->shortLabel() }}</x-badge>
                                    <x-badge :variant="$page->plan_tier->isPaid() ? 'cta' : 'neutral'">{{ $page->plan_tier->label() }}</x-badge>
                                    @if($page->is_suspended)
                                        <x-badge variant="danger">Ditangguhkan Admin</x-badge>
                                    @elseif($page->isExpired())
                                        <x-badge variant="warning">Masa Aktif Berakhir</x-badge>
                                    @elseif($page->is_active)
                                        <x-badge variant="success">Aktif</x-badge>
                                    @else
                                        <x-badge variant="neutral">Draf / Nonaktif</x-badge>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-ink-muted">
                                    <a href="{{ $page->publicUrl() }}" target="_blank" rel="noopener" class="font-mono font-semibold text-brand-600 hover:underline">
                                        {{ $page->publicUrl() }}
                                    </a>
                                    <span>Tema: <strong class="text-ink-secondary">{{ $page->theme }}</strong></span>
                                    <span>Views: <strong class="text-ink">{{ number_format((int) ($page->total_views ?? 0)) }}</strong></span>
                                    <span>Klik WA: <strong class="text-ink">{{ number_format((int) ($page->total_wa_clicks ?? 0)) }}</strong></span>
                                    <span>Interaksi: <strong class="text-ink">{{ number_format((int) ($page->total_submissions ?? 0)) }}</strong></span>
                                    @if($page->expires_at)
                                        <span>Aktif s/d: <strong class="text-ink">{{ $page->expires_at->translatedFormat('d M Y') }}</strong></span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <x-button :href="$page->publicUrl()" target="_blank" rel="noopener" variant="secondary" size="sm">Buka</x-button>
                                <x-button :href="route('dashboard.pages.edit', $page)" variant="primary" size="sm">Edit Builder</x-button>
                                <x-button :href="route('dashboard.pages.analytics', $page)" variant="secondary" size="sm">Analitik &amp; QR</x-button>
                                <x-button :href="route('dashboard.pages.submissions.index', $page)" variant="secondary" size="sm">
                                    Interaksi ({{ (int) ($page->total_submissions ?? 0) }})
                                </x-button>
                                <form method="POST" action="{{ route('dashboard.pages.toggle', $page) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-button type="submit" variant="ghost" size="sm">{{ $page->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</x-button>
                                </form>
                                <form method="POST" action="{{ route('dashboard.pages.destroy', $page) }}" onsubmit="return confirm('Hapus halaman /{{ $page->slug }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="ghost" size="sm" class="text-danger-600 hover:bg-danger-50">Hapus</x-button>
                                </form>
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>
        </div>
    @endif
</x-app-layout>
