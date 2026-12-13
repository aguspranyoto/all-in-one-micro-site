<x-layouts.admin title="Transaksi & Webhook">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h1 class="text-2xl font-extrabold text-ink">Riwayat Transaksi &amp; Audit Webhook</h1>
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="flex gap-2">
            <select name="status" class="min-h-[40px] rounded-[var(--radius-control)] border border-line bg-surface px-3 text-sm">
                <option value="">Semua Status</option>
                @foreach($statuses as $st)
                    <option value="{{ $st->value }}" @selected($selectedStatus === $st->value)>{{ $st->label() }}</option>
                @endforeach
            </select>
            <x-button type="submit" variant="primary" size="sm">Filter</x-button>
        </form>
    </div>

    <x-card padding="p-0" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-surface-muted border-b border-line text-xs text-ink-muted">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Ref &amp; Waktu</th>
                        <th class="px-5 py-3.5 font-semibold">Pengguna</th>
                        <th class="px-5 py-3.5 font-semibold">Paket / Halaman</th>
                        <th class="px-5 py-3.5 font-semibold">Nominal</th>
                        <th class="px-5 py-3.5 font-semibold">Status &amp; Meta Audit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach($transactions as $tx)
                        <tr>
                            <td class="px-5 py-4 align-top">
                                <p class="font-mono text-xs font-bold text-ink">{{ $tx->payment_gateway_ref }}</p>
                                <p class="text-[11px] text-ink-muted">{{ $tx->created_at?->translatedFormat('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-5 py-4 align-top text-xs">
                                <p class="font-semibold text-ink">{{ $tx->user?->name }}</p>
                                <p class="text-ink-muted">{{ $tx->user?->email }}</p>
                            </td>
                            <td class="px-5 py-4 align-top text-xs">
                                <p class="font-semibold">{{ $tx->plan_type }}</p>
                                @if($tx->page)
                                    <p class="font-mono text-brand-600">/{{ $tx->page->slug }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 align-top font-bold tabular-nums">Rp {{ number_format($tx->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-4 align-top text-xs space-y-1">
                                <x-badge :variant="$tx->payment_status->value === 'paid' ? 'success' : ($tx->payment_status->value === 'pending' ? 'warning' : 'danger')">
                                    {{ $tx->payment_status->label() }}
                                </x-badge>
                                @if($tx->meta)
                                    <p class="font-mono text-[10px] text-ink-muted max-w-xs break-all">{{ json_encode($tx->meta, JSON_UNESCAPED_SLASHES) }}</p>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <div class="mt-5">{{ $transactions->links() }}</div>
</x-layouts.admin>
