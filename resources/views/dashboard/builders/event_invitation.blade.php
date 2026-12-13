<div class="space-y-6" x-if="payload.cover">
    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">2. Sampul &amp; Informasi Utama Undangan</h2>
        </x-slot:header>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Judul Pembuka</label>
                <input type="text" x-model="payload.cover.title" placeholder="The Wedding of" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Nama Singkat Mempelai / Acara</label>
                <input type="text" x-model="payload.cover.couple_short_name" placeholder="Romeo & Juliet" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Tanggal &amp; Jam Countdown (ISO)</label>
                <input type="text" x-model="payload.cover.event_date_iso" placeholder="2027-02-14T09:00:00+07:00" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-xs font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Musik Latar Preset</label>
                <select x-model="payload.audio.preset_track" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
                    @foreach($audioPresets as $key => $track)
                        <option value="{{ $key }}">{{ $track['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Kutipan / Doa Pembuka</label>
                <textarea rows="2" x-model="payload.cover.opening_quote" class="w-full rounded-[var(--radius-control)] border border-line px-3 py-2 text-sm"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Foto Sampul Utama (WebP &le; 250 KB)</label>
                <input type="file" accept="image/jpeg,image/png,image/webp" @change="uploadFile($event, 'cover.cover_image_path', 'image')" class="block w-full text-xs text-ink-muted">
                <p x-show="payload.cover?.cover_image_path" class="mt-1 font-mono text-[11px] text-success-600" x-text="'Terunggah: ' + payload.cover?.cover_image_path"></p>
            </div>
        </div>
    </x-card>

    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">3. Rangkaian Jadwal Acara</h2>
            <button type="button" @click="payload.events = payload.events || []; payload.events.push({ name: 'Resepsi', date_label: '', time_label: '', venue_name: '', address: '', maps_url: '' })"
                    class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white cursor-pointer">+ Tambah Sesi</button>
        </x-slot:header>
        <div class="space-y-4">
            <template x-for="(ev, idx) in (payload.events || [])" :key="idx">
                <div class="rounded-xl border border-line bg-canvas p-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-xs font-bold" x-text="'Sesi #' + (idx + 1)"></span>
                        <button type="button" @click="payload.events.splice(idx, 1)" class="text-xs font-semibold text-danger-600 cursor-pointer">Hapus</button>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input type="text" x-model="ev.name" placeholder="Nama Acara (Akad / Resepsi)" class="min-h-[40px] rounded-lg border border-line bg-white px-3 text-sm">
                        <input type="text" x-model="ev.date_label" placeholder="Minggu, 14 Februari 2027" class="min-h-[40px] rounded-lg border border-line bg-white px-3 text-sm">
                        <input type="text" x-model="ev.time_label" placeholder="08:00 - 10:00 WIB" class="min-h-[40px] rounded-lg border border-line bg-white px-3 text-sm">
                        <input type="text" x-model="ev.venue_name" placeholder="Nama Gedung / Masjid" class="min-h-[40px] rounded-lg border border-line bg-white px-3 text-sm">
                        <input type="text" x-model="ev.address" placeholder="Alamat Lengkap" class="sm:col-span-2 min-h-[40px] rounded-lg border border-line bg-white px-3 text-sm">
                        <input type="url" x-model="ev.maps_url" placeholder="https://maps.google.com/..." class="sm:col-span-2 min-h-[40px] rounded-lg border border-line bg-white px-3 text-xs font-mono">
                    </div>
                </div>
            </template>
        </div>
    </x-card>

    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">4. Galeri, Amplop Digital &amp; RSVP</h2>
        </x-slot:header>
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Tambah Foto Galeri (WebP &le; 250 KB)</label>
                <input type="file" accept="image/jpeg,image/png,image/webp" @change="uploadFile($event, 'gallery.photos', 'image', true)" class="block w-full text-xs text-ink-muted">
                <p class="mt-1 text-xs text-ink-muted" x-text="(payload.gallery?.photos || []).length + ' foto galeri terpasang.'"></p>
            </div>

            <div class="border-t border-line pt-4 space-y-3">
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                        <input type="checkbox" x-model="payload.digital_gift.enabled" class="h-4 w-4 rounded text-brand-600">
                        <span>Aktifkan Amplop Digital (Rekening / QRIS)</span>
                    </label>
                    <button type="button" @click="payload.digital_gift.accounts = payload.digital_gift.accounts || []; payload.digital_gift.accounts.push({ bank_name: 'BCA', account_number: '', account_holder: '' })"
                            class="text-xs font-semibold text-brand-600 hover:underline cursor-pointer">+ Rekening</button>
                </div>
                <template x-for="(acc, idx) in (payload.digital_gift?.accounts || [])" :key="idx">
                    <div class="grid gap-2 sm:grid-cols-3">
                        <input type="text" x-model="acc.bank_name" placeholder="Bank / E-Wallet" class="min-h-[38px] rounded-lg border border-line px-3 text-xs">
                        <input type="text" x-model="acc.account_number" placeholder="Nomor Rekening" class="min-h-[38px] rounded-lg border border-line px-3 text-xs font-mono">
                        <div class="flex gap-1.5">
                            <input type="text" x-model="acc.account_holder" placeholder="Atas Nama" class="flex-1 min-h-[38px] rounded-lg border border-line px-3 text-xs">
                            <button type="button" @click="payload.digital_gift.accounts.splice(idx, 1)" class="px-2 text-xs text-danger-600 cursor-pointer">&times;</button>
                        </div>
                    </div>
                </template>
                <div>
                    <label class="block text-xs font-semibold text-ink-secondary mb-1">Unggah Gambar QRIS (Opsional)</label>
                    <input type="file" accept="image/jpeg,image/png,image/webp" @change="uploadFile($event, 'digital_gift.qris_image_path', 'image')" class="block w-full text-xs text-ink-muted">
                </div>
            </div>

            <div class="border-t border-line pt-4 flex flex-wrap gap-5">
                <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" x-model="payload.rsvp.enabled" class="h-4 w-4 rounded text-brand-600">
                    <span>Aktifkan Form RSVP &amp; Ucapan</span>
                </label>
                <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" x-model="payload.rsvp.show_public_wishes" class="h-4 w-4 rounded text-brand-600">
                    <span>Tampilkan Daftar Ucapan Publik</span>
                </label>
            </div>
        </div>
    </x-card>
</div>
