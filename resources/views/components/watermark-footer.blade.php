@props([
    'page',
    'isPreview' => false,
    'dark' => false,
])

@php
    $textClass = $dark ? 'text-white/65 hover:text-white' : 'text-slate-500 hover:text-slate-800';
    $borderClass = $dark ? 'border-white/10' : 'border-black/10';
@endphp

<footer class="mt-10 border-t {{ $borderClass }} py-6 px-4 text-center text-xs" x-data="{ reportOpen: false }">
    @if($page->showsWatermark())
        <div class="mb-2.5">
            <a href="{{ route('home') }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 font-semibold transition {{ $dark ? 'bg-white/10 text-white hover:bg-white/20' : 'bg-slate-900/5 text-slate-700 hover:bg-slate-900/10' }}">
                <span>Dibuat dengan</span>
                <span class="font-extrabold">slira.id</span>
            </a>
        </div>
    @endif

    @if(!$isPreview)
        <button type="button" @click="reportOpen = true" class="underline underline-offset-2 cursor-pointer {{ $textClass }}">
            Laporkan halaman ini
        </button>

        <div x-show="reportOpen" x-cloak @keydown.escape.window="reportOpen = false"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 text-left"
             role="dialog" aria-modal="true" aria-labelledby="report-modal-title">
            <div @click.outside="reportOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 text-slate-900 shadow-2xl">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h2 id="report-modal-title" class="text-base font-bold">Laporkan Penyalahgunaan</h2>
                    <button type="button" @click="reportOpen = false" class="p-1 text-slate-500 hover:text-slate-800 cursor-pointer" aria-label="Tutup">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <p class="text-xs text-slate-600 mb-4">Laporkan jika halaman ini mengandung penipuan, phishing, judi online, atau pelanggaran hukum.</p>
                <form method="POST" action="{{ route('public.submit', $page->slug) }}" x-data="csrfGuard('{{ csrf_token() }}')" @focusin="ensureFreshToken()">
                    <input type="hidden" name="_token" :value="token">
                    <input type="hidden" name="submission_type" value="page_report">
                    <input type="hidden" name="form_rendered_at" value="{{ encrypt((string) now()->timestamp) }}">
                    <div class="hidden" aria-hidden="true">
                        <input type="text" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label for="report_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Pelapor</label>
                            <input id="report_name" name="sender_name" type="text" required maxlength="100"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none">
                        </div>
                        <div>
                            <label for="report_reason" class="block text-xs font-semibold text-slate-700 mb-1">Alasan Laporan</label>
                            <textarea id="report_reason" name="message" rows="3" required maxlength="450"
                                      placeholder="Jelaskan secara singkat dugaan pelanggaran pada halaman ini..."
                                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-600 focus:outline-none"></textarea>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="reportOpen = false" class="min-h-[40px] rounded-lg border border-slate-300 px-4 text-xs font-semibold text-slate-700 cursor-pointer">Batal</button>
                            <button type="submit" class="min-h-[40px] rounded-lg bg-red-600 px-4 text-xs font-semibold text-white hover:bg-red-700 cursor-pointer">Kirim Laporan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
</footer>
