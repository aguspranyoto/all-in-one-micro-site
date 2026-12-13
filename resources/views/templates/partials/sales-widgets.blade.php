@props([
    'page',
    'payload',
    'isPreview' => false,
    'dark' => false,
    'cardClass' => 'bg-white border border-slate-200 rounded-2xl',
    'inputClass' => 'w-full min-h-[44px] rounded-xl border border-slate-300 bg-white px-3.5 text-sm text-slate-900',
    'labelClass' => 'block text-xs font-semibold text-slate-700 mb-1',
    'mutedClass' => 'text-slate-500',
])
@php
    $calc = (array) data_get($payload, 'calculator', []);
    $lead = (array) data_get($payload, 'lead_form', []);
    $products = (array) data_get($payload, 'products', []);
    $profile = (array) data_get($payload, 'profile', []);
    $waPhone = preg_replace('/\D+/', '', (string) ($profile['whatsapp'] ?? ''));
    $defaultWaMsg = (string) ($profile['default_wa_message'] ?? 'Halo, saya ingin konsultasi unit.');
    $firstPrice = (int) ($products[0]['price'] ?? 275000000);
@endphp

{{-- Interactive Credit Simulator --}}
@if(!empty($calc['enabled']))
    <section id="simulasi-kredit" class="{{ $cardClass }} p-5 sm:p-6">
        <div class="mb-4">
            <h2 class="text-lg font-bold">Simulasi Cicilan Cepat</h2>
            <p class="text-xs {{ $mutedClass }}">Estimasi angsuran flat bulanan langsung di layar Anda.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="calc_price" class="{{ $labelClass }}">Harga OTR (Rp)</label>
                <input id="calc_price" type="number" min="10000000" step="1000000" x-model.number="price" class="{{ $inputClass }}">
            </div>
            <div>
                <label for="calc_dp" class="{{ $labelClass }}">Uang Muka / DP (<span x-text="dpPercent"></span>%)</label>
                <input id="calc_dp" type="range" min="10" max="60" step="5" x-model.number="dpPercent" class="mt-2.5 w-full accent-[var(--accent)] cursor-pointer">
                <p class="mt-1 text-xs {{ $mutedClass }}">Estimasi DP: <strong x-text="idr(dpAmount)"></strong></p>
            </div>
            <div>
                <label for="calc_rate" class="{{ $labelClass }}">Estimasi Bunga Flat (% / tahun)</label>
                <input id="calc_rate" type="number" min="0" max="30" step="0.5" x-model.number="interestRate" class="{{ $inputClass }}">
            </div>
            <div>
                <span class="{{ $labelClass }}">Tenor (Bulan)</span>
                <div class="flex flex-wrap gap-1.5 mt-1">
                    <template x-for="t in tenors" :key="t">
                        <button type="button" @click="tenor = t"
                                class="min-h-[38px] min-w-[48px] rounded-lg border px-2.5 text-xs font-bold transition cursor-pointer"
                                :class="tenor === t ? 'text-white border-transparent' : 'border-slate-300/60 opacity-80'"
                                :style="tenor === t ? 'background-color: var(--accent)' : ''"
                                x-text="t + ' bln'"></button>
                    </template>
                </div>
            </div>
        </div>

        <div class="mt-5 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $dark ? 'bg-white/10' : 'bg-slate-900 text-white' }}">
            <div>
                <p class="text-xs opacity-75">Estimasi Angsuran per Bulan</p>
                <p class="text-2xl font-extrabold tabular-nums" x-text="idr(monthlyInstallment)"></p>
            </div>
            <div class="text-xs opacity-80 space-y-0.5 sm:text-right">
                <p>Pokok Pinjaman: <span class="font-semibold tabular-nums" x-text="idr(principal)"></span></p>
                <p>DP (<span x-text="dpPercent"></span>%): <span class="font-semibold tabular-nums" x-text="idr(dpAmount)"></span></p>
            </div>
        </div>
    </section>
@endif

{{-- Lead / Request Penawaran Form --}}
@if(!empty($lead['enabled']))
    <section id="request-penawaran" class="{{ $cardClass }} p-5 sm:p-6">
        <h2 class="text-lg font-bold">{{ $lead['heading'] ?? 'Minta Simulasi & Penawaran Terbaik' }}</h2>
        <p class="mt-1 text-xs {{ $mutedClass }}">Isi data singkat berikut agar sales segera mengirimkan rincian promo terbaru.</p>

        @if($isPreview)
            <p class="mt-4 rounded-xl border border-dashed border-slate-300 p-4 text-xs {{ $mutedClass }}">Formulir Request Penawaran aktif penuh setelah halaman diterbitkan.</p>
        @else
            <form method="POST" action="{{ route('public.submit', $page->slug) }}"
                  x-data="csrfGuard('{{ csrf_token() }}')" @focusin="ensureFreshToken()"
                  class="mt-4 space-y-3.5">
                <input type="hidden" name="_token" :value="token">
                <input type="hidden" name="submission_type" value="lead_inquiry">
                <input type="hidden" name="form_rendered_at" value="{{ encrypt((string) now()->timestamp) }}">
                <div class="hidden" aria-hidden="true"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>

                <div class="grid gap-3.5 sm:grid-cols-2">
                    <div>
                        <label for="lead_name" class="{{ $labelClass }}">Nama Lengkap</label>
                        <input id="lead_name" name="sender_name" type="text" value="{{ old('sender_name') }}" required maxlength="100" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label for="lead_wa" class="{{ $labelClass }}">Nomor WhatsApp</label>
                        <input id="lead_wa" name="sender_contact" type="tel" value="{{ old('sender_contact') }}" required maxlength="60" placeholder="0812xxxxxxxx" class="{{ $inputClass }}">
                    </div>
                </div>

                @if(count($products) > 0)
                    <div>
                        <label for="lead_product" class="{{ $labelClass }}">Unit / Produk Diminati</label>
                        <select id="lead_product" name="meta[product_name]" class="{{ $inputClass }}">
                            @foreach($products as $prod)
                                <option value="{{ $prod['name'] ?? '' }}">{{ $prod['name'] ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label for="lead_msg" class="{{ $labelClass }}">Catatan (Domisili / Rencana DP / Tenor)</label>
                    <textarea id="lead_msg" name="message" rows="3" maxlength="500" class="{{ $inputClass }} py-2.5">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="min-h-[46px] w-full rounded-xl px-5 text-sm font-bold text-white shadow-sm transition hover:opacity-95 cursor-pointer" style="background-color: var(--accent);">
                    Kirim Permintaan Penawaran
                </button>
            </form>
        @endif
    </section>
@endif

{{-- Floating Action Bar --}}
@if($waPhone !== '')
    <div class="fixed bottom-4 inset-x-0 z-40 px-4 pointer-events-none">
        <div class="mx-auto max-w-md flex items-center gap-2 pointer-events-auto rounded-2xl bg-slate-950/92 p-2 shadow-2xl backdrop-blur border border-white/10">
            @if(!$isPreview)
                <a href="{{ route('public.vcard', $page->slug) }}"
                   class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl bg-white/10 px-4 text-xs font-semibold text-white hover:bg-white/20 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m0 0l6.75-6.75M12 19.5l-6.75-6.75"/></svg>
                    <span>Simpan Kontak</span>
                </a>
            @endif
            <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode($defaultWaMsg) }}" target="_blank" rel="noopener noreferrer"
               @if(!$isPreview) onclick="window.sliraTrackWaClick(@json($page->slug))" @endif
               class="flex-1 inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 text-sm font-bold text-white hover:bg-emerald-700 transition">
                <span>Chat WhatsApp</span>
            </a>
        </div>
    </div>
@endif
