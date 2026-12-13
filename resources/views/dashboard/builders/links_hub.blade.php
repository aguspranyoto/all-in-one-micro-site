<div class="space-y-6" x-if="payload.profile">
    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">2. Identitas Brand / Masjid / Komunitas</h2>
        </x-slot:header>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Nama Tampil</label>
                <input type="text" x-model="payload.profile.display_name" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Nomor WhatsApp (628...)</label>
                <input type="tel" x-model="payload.profile.whatsapp" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Alamat</label>
                <input type="text" x-model="payload.profile.address" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Jam Operasional</label>
                <input type="text" x-model="payload.profile.operating_hours" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Bio Singkat</label>
                <textarea rows="2" x-model="payload.profile.bio" class="w-full rounded-[var(--radius-control)] border border-line px-3 py-2 text-sm"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Logo (WebP &le; 250 KB)</label>
                <input type="file" accept="image/jpeg,image/png,image/webp" @change="uploadFile($event, 'profile.logo_path', 'image')" class="block w-full text-xs text-ink-muted">
            </div>
        </div>
    </x-card>

    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">3. Daftar Tautan Kustom</h2>
            <button type="button" @click="payload.links = payload.links || []; payload.links.push({ label: '', url: 'https://', icon: 'link', highlight: false })"
                    class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white cursor-pointer">+ Tambah Tautan</button>
        </x-slot:header>
        <div class="space-y-3">
            <template x-for="(lk, idx) in (payload.links || [])" :key="idx">
                <div class="rounded-xl border border-line bg-canvas p-3.5 grid gap-2.5 sm:grid-cols-12 items-center">
                    <input type="text" x-model="lk.label" placeholder="Label Tombol" class="sm:col-span-4 min-h-[38px] rounded-lg border border-line bg-white px-3 text-xs">
                    <input type="url" x-model="lk.url" placeholder="https://..." class="sm:col-span-5 min-h-[38px] rounded-lg border border-line bg-white px-3 text-xs font-mono">
                    <label class="sm:col-span-2 inline-flex items-center gap-1.5 text-xs cursor-pointer">
                        <input type="checkbox" x-model="lk.highlight" class="h-4 w-4 rounded text-brand-600">
                        <span>Sorot</span>
                    </label>
                    <button type="button" @click="payload.links.splice(idx, 1)" class="sm:col-span-1 text-xs font-bold text-danger-600 cursor-pointer">Hapus</button>
                </div>
            </template>
        </div>
    </x-card>

    <x-card x-if="payload.modules">
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">4. Sub-Modul Organisasi/Masjid &amp; UMKM</h2>
        </x-slot:header>
        <div class="space-y-4">
            <label class="inline-flex items-center gap-2 text-xs font-bold text-ink cursor-pointer">
                <input type="checkbox" x-model="payload.modules.organization.enabled" class="h-4 w-4 rounded text-brand-600">
                <span>Aktifkan Mode Organisasi / Masjid (Pengumuman, Jadwal Kajian, Kotak Infaq)</span>
            </label>
            <div x-show="payload.modules?.organization?.enabled" class="pl-4 border-l-2 border-brand-100 space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-ink-secondary mb-1">Banner Pengumuman</label>
                    <input type="text" x-model="payload.modules.organization.announcement" class="w-full min-h-[40px] rounded-lg border border-line px-3 text-sm">
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs font-semibold text-ink-secondary">Jadwal Kajian / Kegiatan</span>
                    <button type="button" @click="payload.modules.organization.schedules.push({ day: '', title: '', speaker: '', location: '' })" class="text-xs font-semibold text-brand-600 cursor-pointer">+ Jadwal</button>
                </div>
                <template x-for="(sc, idx) in (payload.modules?.organization?.schedules || [])" :key="idx">
                    <div class="grid gap-2 sm:grid-cols-4">
                        <input type="text" x-model="sc.day" placeholder="Hari & Jam" class="min-h-[38px] rounded-lg border border-line px-2.5 text-xs">
                        <input type="text" x-model="sc.title" placeholder="Judul Kajian" class="min-h-[38px] rounded-lg border border-line px-2.5 text-xs">
                        <input type="text" x-model="sc.speaker" placeholder="Pemateri" class="min-h-[38px] rounded-lg border border-line px-2.5 text-xs">
                        <div class="flex gap-1">
                            <input type="text" x-model="sc.location" placeholder="Lokasi" class="flex-1 min-h-[38px] rounded-lg border border-line px-2.5 text-xs">
                            <button type="button" @click="payload.modules.organization.schedules.splice(idx, 1)" class="text-danger-600 px-1.5 cursor-pointer">&times;</button>
                        </div>
                    </div>
                </template>
            </div>

            <div class="border-t border-line pt-4">
                <label class="inline-flex items-center gap-2 text-xs font-bold text-ink cursor-pointer">
                    <input type="checkbox" x-model="payload.modules.umkm.enabled" class="h-4 w-4 rounded text-brand-600">
                    <span>Aktifkan Mode UMKM (Katalog Mini &amp; Testimoni)</span>
                </label>
                <div x-show="payload.modules?.umkm?.enabled" class="mt-3 pl-4 border-l-2 border-cta-50 space-y-2">
                    <button type="button" @click="payload.modules.umkm.mini_catalog.push({ name: '', price_label: '', image_path: null, wa_message: '' })" class="text-xs font-semibold text-brand-600 cursor-pointer">+ Tambah Produk Mini</button>
                    <template x-for="(it, idx) in (payload.modules?.umkm?.mini_catalog || [])" :key="idx">
                        <div class="grid gap-2 sm:grid-cols-3">
                            <input type="text" x-model="it.name" placeholder="Nama Produk" class="min-h-[38px] rounded-lg border border-line px-2.5 text-xs">
                            <input type="text" x-model="it.price_label" placeholder="Rp 50.000" class="min-h-[38px] rounded-lg border border-line px-2.5 text-xs">
                            <button type="button" @click="payload.modules.umkm.mini_catalog.splice(idx, 1)" class="text-xs text-danger-600 text-left cursor-pointer">Hapus</button>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </x-card>
</div>
