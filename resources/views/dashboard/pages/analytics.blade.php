<x-app-layout :title="'Analitik & QR — ' . $page->title">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-brand-600 hover:underline">&larr; Kembali ke Dashboard</a>
            <h1 class="mt-1 text-xl font-bold text-ink">Analitik &amp; QR Code: {{ $page->title }}</h1>
            <p class="font-mono text-xs text-ink-muted">{{ $page->publicUrl() }}</p>
        </div>
        <div class="flex gap-2">
            <x-button :href="route('dashboard.pages.edit', $page)" variant="secondary" size="sm">Edit Halaman</x-button>
            <x-button :href="$page->publicUrl()" target="_blank" variant="primary" size="sm">Buka Halaman Live</x-button>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <x-card padding="p-5">
                    <p class="text-xs text-ink-muted">Kunjungan ({{ $days }} Hari)</p>
                    <p class="mt-2 text-3xl font-extrabold text-brand-600 tabular-nums">{{ number_format($totalViews) }}</p>
                </x-card>
                <x-card padding="p-5">
                    <p class="text-xs text-ink-muted">Klik WhatsApp ({{ $days }} Hari)</p>
                    <p class="mt-2 text-3xl font-extrabold text-success-600 tabular-nums">{{ number_format($totalWaClicks) }}</p>
                </x-card>
            </div>

            <x-card>
                <x-slot:header>
                    <h2 class="text-sm font-bold text-ink">Rincian Harian ({{ $days }} Hari Terakhir)</h2>
                </x-slot:header>

                @if($series->isEmpty())
                    <p class="text-sm text-ink-muted py-6 text-center">Belum ada kunjungan tercatat untuk halaman ini. Bagikan tautan atau QR Code Anda sekarang.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="border-b border-line text-xs text-ink-muted">
                                <tr>
                                    <th class="py-2.5 pr-4 font-semibold">Tanggal</th>
                                    <th class="py-2.5 px-4 font-semibold text-right">Kunjungan</th>
                                    <th class="py-2.5 pl-4 font-semibold text-right">Klik WA</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach($series->reverse() as $row)
                                    <tr>
                                        <td class="py-2.5 pr-4 font-mono text-xs text-ink-secondary">{{ $row->date->format('d M Y') }}</td>
                                        <td class="py-2.5 px-4 text-right font-bold tabular-nums">{{ number_format($row->views_count) }}</td>
                                        <td class="py-2.5 pl-4 text-right font-bold text-success-600 tabular-nums">{{ number_format($row->wa_clicks_count) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-card>
        </div>

        {{-- QR Code Generator Card --}}
        <x-card x-data="{
            url: @json($page->publicUrl()),
            dataUrl: '',
            copied: false,
            async init() {
                if (window.sliraGenerateQrDataUrl) {
                    this.dataUrl = await window.sliraGenerateQrDataUrl(this.url);
                }
            },
            async copyLink() {
                if (await window.sliraCopyText(this.url)) {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                }
            }
        }">
            <x-slot:header>
                <h2 class="text-sm font-bold text-ink">QR Code &amp; Bagikan</h2>
            </x-slot:header>

            <div class="text-center space-y-4">
                <p class="text-xs text-ink-muted">Cetak QR Code ini untuk meja kafe, kartu nama fisik, papan pengumuman masjid, atau brosur promosi.</p>

                <div class="mx-auto flex h-56 w-56 items-center justify-center rounded-2xl border border-line bg-white p-3">
                    <template x-if="dataUrl">
                        <img :src="dataUrl" alt="QR Code {{ $page->slug }}" class="h-full w-full object-contain">
                    </template>
                    <template x-if="!dataUrl">
                        <span class="text-xs text-ink-muted">Menyiapkan QR Code...</span>
                    </template>
                </div>

                <p class="font-mono text-xs text-ink-secondary break-all">{{ $page->publicUrl() }}</p>

                <div class="flex flex-col gap-2">
                    <a :href="dataUrl" download="qr-{{ $page->slug }}.png"
                       class="inline-flex min-h-[44px] w-full items-center justify-center rounded-[var(--radius-control)] bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700">
                        Unduh QR Code (PNG)
                    </a>
                    <button type="button" @click="copyLink()"
                            class="inline-flex min-h-[44px] w-full items-center justify-center rounded-[var(--radius-control)] border border-line bg-surface px-4 text-sm font-semibold text-ink hover:bg-surface-muted cursor-pointer">
                        <span x-text="copied ? 'Tautan Tersalin!' : 'Salin Tautan Halaman'"></span>
                    </button>
                </div>
            </div>
        </x-card>
    </div>
</x-app-layout>
