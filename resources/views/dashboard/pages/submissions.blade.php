<x-app-layout :title="'Interaksi — ' . $page->title">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-brand-600 hover:underline">&larr; Kembali ke Dashboard</a>
            <h1 class="mt-1 text-xl font-bold text-ink">Interaksi Masuk: {{ $page->title }}</h1>
            <p class="text-xs text-ink-muted">Kelola ucapan RSVP, permintaan penawaran, dan pesanan cepat pengunjung.</p>
        </div>
        <div class="flex gap-2">
            <x-button :href="route('dashboard.pages.submissions.export', $page)" variant="secondary" size="sm">Ekspor CSV</x-button>
            <x-button :href="$page->publicUrl()" target="_blank" variant="primary" size="sm">Lihat Halaman</x-button>
        </div>
    </div>

    @if($submissions->isEmpty())
        <x-empty-state
            title="Belum ada interaksi masuk"
            description="Ucapan RSVP tamu, permintaan penawaran sales, atau pesanan cepat dari halaman ini akan muncul di sini."
        />
    @else
        <x-card padding="p-0" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-surface-muted border-b border-line text-xs text-ink-muted">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold">Pengirim</th>
                            <th class="px-5 py-3.5 font-semibold">Tipe / Detail</th>
                            <th class="px-5 py-3.5 font-semibold">Pesan / Catatan</th>
                            <th class="px-5 py-3.5 font-semibold">Status</th>
                            <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($submissions as $item)
                            <tr class="hover:bg-canvas/60">
                                <td class="px-5 py-4 align-top">
                                    <p class="font-semibold text-ink">{{ $item->sender_name }}</p>
                                    @if($item->sender_contact)
                                        <p class="font-mono text-xs text-brand-600">{{ $item->sender_contact }}</p>
                                    @endif
                                    <p class="mt-1 text-[11px] text-ink-muted">{{ $item->created_at?->translatedFormat('d M Y, H:i') }}</p>
                                </td>
                                <td class="px-5 py-4 align-top text-xs space-y-1">
                                    <x-badge variant="brand">{{ $item->submission_type->label() }}</x-badge>
                                    @if($item->attendance_status)
                                        <p class="text-ink-secondary">Status: <strong>{{ $item->attendance_status }}</strong> ({{ $item->guest_count ?? 1 }} tamu)</p>
                                    @endif
                                    @if(!empty($item->meta['product_name']))
                                        <p class="text-ink-secondary">Unit: <strong>{{ $item->meta['product_name'] }}</strong></p>
                                    @endif
                                    @if(!empty($item->meta['package_name']))
                                        <p class="text-ink-secondary">Paket: <strong>{{ $item->meta['package_name'] }}</strong> ×{{ $item->meta['quantity'] ?? 1 }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top text-xs text-ink-secondary max-w-xs">
                                    {{ $item->message ?: '—' }}
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <x-badge :variant="$item->is_approved ? 'success' : 'warning'">
                                        {{ $item->is_approved ? 'Tampil' : 'Disembunyikan' }}
                                    </x-badge>
                                </td>
                                <td class="px-5 py-4 align-top text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <form method="POST" action="{{ route('dashboard.submissions.toggle', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <x-button type="submit" variant="secondary" size="sm">
                                                {{ $item->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                                            </x-button>
                                        </form>
                                        <form method="POST" action="{{ route('dashboard.submissions.destroy', $item) }}" onsubmit="return confirm('Hapus interaksi ini secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="ghost" size="sm" class="text-danger-600">Hapus</x-button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>

        <div class="mt-5">{{ $submissions->links() }}</div>
    @endif
</x-app-layout>
