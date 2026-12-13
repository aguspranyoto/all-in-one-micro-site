<x-app-layout :title="'Invoice ' . $transaction->payment_gateway_ref">
    <div class="mx-auto max-w-xl">
        <a href="{{ route('dashboard.billing.index') }}" class="text-xs font-semibold text-brand-600 hover:underline">&larr; Kembali ke Billing</a>

        <x-card class="mt-4">
            <x-slot:header>
                <div>
                    <p class="text-xs text-ink-muted">Nomor Invoice</p>
                    <h1 class="font-mono text-base font-bold text-ink">{{ $transaction->payment_gateway_ref }}</h1>
                </div>
                <x-badge :variant="$transaction->payment_status->value === 'paid' ? 'success' : 'warning'">
                    {{ $transaction->payment_status->label() }}
                </x-badge>
            </x-slot:header>

            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-ink-muted">Paket</dt>
                    <dd class="font-semibold text-ink">{{ $package['label'] ?? $transaction->plan_type }}</dd>
                </div>
                @if($transaction->page)
                    <div class="flex justify-between">
                        <dt class="text-ink-muted">Target Halaman</dt>
                        <dd class="font-mono text-brand-600">/{{ $transaction->page->slug }}</dd>
                    </div>
                @endif
                <div class="flex justify-between">
                    <dt class="text-ink-muted">Gateway</dt>
                    <dd class="uppercase text-ink-secondary">{{ $transaction->payment_gateway }}</dd>
                </div>
                <div class="flex justify-between border-t border-line pt-3">
                    <dt class="font-bold text-ink">Total Pembayaran</dt>
                    <dd class="text-xl font-extrabold text-ink tabular-nums">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</dd>
                </div>
            </dl>

            @if($transaction->payment_status->value === 'pending')
                <div class="mt-6 rounded-xl bg-canvas border border-line p-4 text-xs text-ink-secondary space-y-2">
                    <p class="font-semibold text-ink">Status Pembayaran</p>
                    <p>Setelah Anda menyelesaikan pembayaran melalui kanal QRIS / Virtual Account Midtrans, paket akan aktif otomatis melalui webhook terverifikasi.</p>

                    @if($canSimulateSandbox)
                        <form method="POST" action="{{ route('dashboard.billing.simulate-paid', $transaction) }}" class="pt-2">
                            @csrf
                            <x-button type="submit" variant="cta" size="sm" class="w-full">
                                Simulasikan Pembayaran Lunas (Mode Sandbox Lokal)
                            </x-button>
                        </form>
                    @endif
                </div>
            @else
                <div class="mt-6 rounded-xl bg-success-50 border border-emerald-200 p-4 text-xs text-emerald-900">
                    Pembayaran telah lunas pada {{ $transaction->paid_at?->translatedFormat('d M Y H:i') ?? '—' }}. Terima kasih telah menggunakan slira.id!
                </div>
            @endif
        </x-card>
    </div>
</x-app-layout>
