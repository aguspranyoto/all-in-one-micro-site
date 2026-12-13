<x-layouts.admin title="Ringkasan Admin">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-ink">Ringkasan Platform slira.id</h1>
            <p class="text-sm text-ink-muted">Pantau pertumbuhan pengguna, halaman aktif, transaksi, dan antrean moderasi.</p>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <x-card padding="p-5">
            <p class="text-xs text-ink-muted">Total Pengguna</p>
            <p class="mt-2 text-2xl font-extrabold text-ink tabular-nums">{{ number_format($totalUsers) }}</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs text-ink-muted">Halaman Aktif / Total</p>
            <p class="mt-2 text-2xl font-extrabold text-brand-600 tabular-nums">{{ number_format($activePages) }} <span class="text-sm font-medium text-ink-muted">/ {{ number_format($totalPages) }}</span></p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs text-ink-muted">Pendapatan Lunas</p>
            <p class="mt-2 text-2xl font-extrabold text-success-600 tabular-nums">Rp {{ number_format($paidRevenue, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-ink-muted">{{ number_format($paidCount) }} transaksi sukses</p>
        </x-card>
        <x-card padding="p-5">
            <p class="text-xs text-ink-muted">Laporan Masuk</p>
            <p class="mt-2 text-2xl font-extrabold text-danger-600 tabular-nums">{{ $recentReports->count() }}</p>
            <p class="mt-1 text-xs text-ink-muted">Antrean moderasi konten</p>
        </x-card>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Abuse Reports Moderation Queue --}}
        <x-card>
            <x-slot:header>
                <h2 class="text-sm font-bold text-ink">Laporan Penyalahgunaan Terbaru</h2>
            </x-slot:header>

            @if($recentReports->isEmpty())
                <p class="text-sm text-ink-muted py-4 text-center">Tidak ada laporan penyalahgunaan saat ini.</p>
            @else
                <div class="divide-y divide-line">
                    @foreach($recentReports as $report)
                        <div class="py-3.5 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-ink">
                                    Halaman:
                                    @if($report->page)
                                        <a href="{{ url('/' . $report->page->slug) }}" target="_blank" class="font-mono text-brand-600 hover:underline">/{{ $report->page->slug }}</a>
                                    @else
                                        <span class="text-ink-muted">(Terhapus)</span>
                                    @endif
                                </p>
                                <p class="mt-1 text-xs text-ink-secondary">{{ $report->message }}</p>
                                <p class="mt-1 text-[11px] text-ink-muted">Pelapor: {{ $report->sender_name }} &bull; {{ $report->created_at?->diffForHumans() }}</p>
                            </div>
                            @if($report->page)
                                <form method="POST" action="{{ route('admin.pages.toggle-suspend', $report->page) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-button type="submit" :variant="$report->page->is_suspended ? 'secondary' : 'danger'" size="sm">
                                        {{ $report->page->is_suspended ? 'Cabut Suspend' : 'Takedown' }}
                                    </x-button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>

        {{-- Recent Pages --}}
        <x-card>
            <x-slot:header>
                <h2 class="text-sm font-bold text-ink">Halaman Terbaru</h2>
                <a href="{{ route('admin.pages.index') }}" class="text-xs font-semibold text-brand-600 hover:underline">Kelola Semua</a>
            </x-slot:header>

            <div class="divide-y divide-line">
                @foreach($recentPages as $p)
                    <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-ink">{{ $p->title }}</p>
                            <p class="text-xs text-ink-muted">
                                <span class="font-mono text-brand-600">/{{ $p->slug }}</span> &bull; {{ $p->user?->email }}
                            </p>
                        </div>
                        <x-badge :variant="$p->is_suspended ? 'danger' : ($p->is_active ? 'success' : 'neutral')">
                            {{ $p->is_suspended ? 'Suspended' : ($p->is_active ? 'Aktif' : 'Nonaktif') }}
                        </x-badge>
                    </div>
                @endforeach
            </div>
        </x-card>
    </div>
</x-layouts.admin>
