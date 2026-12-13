<x-app-layout title="Paket & Billing">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-ink">Paket, Upgrade &amp; Kredit Reseller</h1>
            <p class="text-sm text-ink-muted">Aktifkan fitur bebas watermark, tambah kuota foto/menu, dan buka seluruh 18 template premium.</p>
        </div>
        <div class="flex items-center gap-2 rounded-xl border border-brand-100 bg-brand-50 px-4 py-2.5">
            <span class="text-xs font-medium text-brand-900">Saldo Kredit Reseller:</span>
            <span class="text-lg font-extrabold text-brand-700 tabular-nums">{{ $user->reseller_credits }}</span>
        </div>
    </div>

    {{-- Redeem Reseller Credit --}}
    @if($user->reseller_credits > 0 && $pages->count() > 0)
        <x-card class="mb-8 border-emerald-200 bg-emerald-50/40">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-sm font-bold text-emerald-950">Gunakan 1 Kredit Reseller</h2>
                    <p class="text-xs text-emerald-800">Aktifkan atau perpanjang halaman pilihan selama 12 bulan penuh (bebas watermark &amp; semua template premium).</p>
                </div>
                <form method="POST" action="{{ route('dashboard.billing.redeem') }}" class="flex flex-wrap items-center gap-2">
                    @csrf
                    <select name="page_id" required class="min-h-[42px] rounded-[var(--radius-control)] border border-emerald-300 bg-white px-3 text-sm text-ink">
                        @foreach($pages as $p)
                            <option value="{{ $p->id }}">/{{ $p->slug }} — {{ $p->title }}</option>
                        @endforeach
                    </select>
                    <x-button type="submit" variant="primary" size="sm">Aktifkan (1 Kredit)</x-button>
                </form>
            </div>
        </x-card>
    @endif

    {{-- Packages Grid --}}
    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3 mb-10">
        @foreach($packages as $key => $pkg)
            <x-card class="flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <x-badge :variant="($pkg['credits'] ?? 0) > 0 ? 'success' : 'brand'">
                            {{ ($pkg['credits'] ?? 0) > 0 ? 'Reseller' : 'Upgrade Halaman' }}
                        </x-badge>
                        <span class="font-mono text-xs text-ink-muted">{{ $key }}</span>
                    </div>
                    <h2 class="mt-3 text-base font-bold text-ink">{{ $pkg['label'] }}</h2>
                    <p class="mt-1 text-2xl font-extrabold text-ink tabular-nums">
                        Rp {{ number_format((int) $pkg['amount'], 0, ',', '.') }}
                    </p>
                    <p class="mt-2 text-xs leading-relaxed text-ink-muted">{{ $pkg['description'] }}</p>
                </div>

                <form method="POST" action="{{ route('dashboard.billing.checkout') }}" class="mt-5 space-y-3 border-t border-line pt-4">
                    @csrf
                    <input type="hidden" name="plan_type" value="{{ $key }}">

                    @if(!empty($pkg['requires_page']))
                        @if($pages->isEmpty())
                            <p class="text-xs text-warning-600">Buat halaman terlebih dahulu untuk meng-upgrade paket ini.</p>
                        @else
                            <div>
                                <label for="pkg_page_{{ $key }}" class="block text-xs font-semibold text-ink-secondary mb-1">Pilih Halaman</label>
                                <select id="pkg_page_{{ $key }}" name="page_id" required class="w-full min-h-[40px] rounded-[var(--radius-control)] border border-line bg-surface px-3 text-xs text-ink">
                                    @foreach($pages as $p)
                                        <option value="{{ $p->id }}">/{{ $p->slug }} ({{ $p->type->shortLabel() }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <x-button type="submit" variant="cta" size="sm" class="w-full">Checkout Sekarang</x-button>
                        @endif
                    @else
                        <x-button type="submit" variant="primary" size="sm" class="w-full">Beli Paket Kredit</x-button>
                    @endif
                </form>
            </x-card>
        @endforeach
    </div>

    {{-- Transaction History --}}
    <x-card padding="p-0" class="overflow-hidden">
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">Riwayat Transaksi</h2>
        </x-slot:header>

        @if($transactions->isEmpty())
            <p class="p-6 text-center text-sm text-ink-muted">Belum ada riwayat transaksi.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-surface-muted border-b border-line text-xs text-ink-muted">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Referensi</th>
                            <th class="px-5 py-3 font-semibold">Paket</th>
                            <th class="px-5 py-3 font-semibold">Nominal</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($transactions as $tx)
                            <tr>
                                <td class="px-5 py-3.5 font-mono text-xs text-ink">{{ $tx->payment_gateway_ref }}</td>
                                <td class="px-5 py-3.5 text-xs">
                                    <p class="font-semibold text-ink">{{ $tx->meta['package_label'] ?? $tx->plan_type }}</p>
                                    @if($tx->page)
                                        <p class="font-mono text-ink-muted">/{{ $tx->page->slug }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 font-bold tabular-nums">Rp {{ number_format($tx->amount, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5">
                                    @php
                                        $v = match($tx->payment_status->value) {
                                            'paid' => 'success',
                                            'pending' => 'warning',
                                            default => 'danger',
                                        };
                                    @endphp
                                    <x-badge :variant="$v">{{ $tx->payment_status->label() }}</x-badge>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('dashboard.billing.invoice', $tx) }}" class="text-xs font-semibold text-brand-600 hover:underline">Invoice</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>
</x-app-layout>
