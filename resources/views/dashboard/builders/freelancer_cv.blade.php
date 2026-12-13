<div class="space-y-6" x-if="payload.profile">
    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">2. Profil Freelancer &amp; Dokumen CV</h2>
        </x-slot:header>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Nama Lengkap</label>
                <input type="text" x-model="payload.profile.full_name" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Headline Keahlian</label>
                <input type="text" x-model="payload.profile.headline" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Status Ketersediaan</label>
                <select x-model="payload.profile.availability_status" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
                    <option value="Open for Projects">Open for Projects</option>
                    <option value="Available Part-Time">Available Part-Time</option>
                    <option value="Booked">Booked</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Lokasi / Remote</label>
                <input type="text" x-model="payload.profile.location" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Nomor WhatsApp (628...)</label>
                <input type="tel" x-model="payload.profile.whatsapp" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Email</label>
                <input type="email" x-model="payload.profile.email" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Ringkasan Bio</label>
                <textarea rows="2" x-model="payload.profile.bio" class="w-full rounded-[var(--radius-control)] border border-line px-3 py-2 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Foto Profil (WebP &le; 250 KB)</label>
                <input type="file" accept="image/jpeg,image/png,image/webp" @change="uploadFile($event, 'profile.avatar_path', 'image')" class="block w-full text-xs text-ink-muted">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Unggah File CV (PDF Maks. 2 MB)</label>
                <input type="file" accept="application/pdf" @change="uploadFile($event, 'profile.cv_pdf_path', 'pdf')" class="block w-full text-xs text-ink-muted">
                <p x-show="payload.profile?.cv_pdf_path" class="mt-1 font-mono text-[11px] text-success-600" x-text="'CV PDF tersimpan: ' + payload.profile?.cv_pdf_path"></p>
            </div>
        </div>
    </x-card>

    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">3. Layanan, Rate Card &amp; Portofolio</h2>
            <button type="button" @click="payload.services = payload.services || []; payload.services.push({ name: '', rate_label: 'Mulai Rp 1.500.000', turnaround: '5 hari kerja' })"
                    class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white cursor-pointer">+ Layanan</button>
        </x-slot:header>
        <div class="space-y-3">
            <template x-for="(svc, idx) in (payload.services || [])" :key="idx">
                <div class="grid gap-2 sm:grid-cols-3">
                    <input type="text" x-model="svc.name" placeholder="Nama Layanan" class="min-h-[38px] rounded-lg border border-line px-3 text-xs">
                    <input type="text" x-model="svc.rate_label" placeholder="Mulai Rp 2.500.000" class="min-h-[38px] rounded-lg border border-line px-3 text-xs">
                    <div class="flex gap-1.5">
                        <input type="text" x-model="svc.turnaround" placeholder="Durasi" class="flex-1 min-h-[38px] rounded-lg border border-line px-3 text-xs">
                        <button type="button" @click="payload.services.splice(idx, 1)" class="px-2 text-danger-600 cursor-pointer">&times;</button>
                    </div>
                </div>
            </template>

            <div class="pt-4 border-t border-line space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-ink">Studi Kasus / Portofolio</span>
                    <button type="button" @click="payload.portfolio = payload.portfolio || []; payload.portfolio.push({ title: '', summary: '', image_path: null, project_url: '' })" class="text-xs font-semibold text-brand-600 cursor-pointer">+ Karya</button>
                </div>
                <template x-for="(work, idx) in (payload.portfolio || [])" :key="idx">
                    <div class="rounded-xl border border-line bg-canvas p-3 space-y-2">
                        <div class="flex gap-2">
                            <input type="text" x-model="work.title" placeholder="Judul Karya" class="flex-1 min-h-[38px] rounded-lg border border-line bg-white px-3 text-xs font-semibold">
                            <button type="button" @click="payload.portfolio.splice(idx, 1)" class="text-xs text-danger-600 cursor-pointer">Hapus</button>
                        </div>
                        <input type="text" x-model="work.summary" placeholder="Hasil & dampak singkat" class="w-full min-h-[36px] rounded-lg border border-line bg-white px-3 text-xs">
                        <input type="url" x-model="work.project_url" placeholder="https://behance.net/..." class="w-full min-h-[36px] rounded-lg border border-line bg-white px-3 text-xs font-mono">
                    </div>
                </template>
            </div>
        </div>
    </x-card>
</div>
