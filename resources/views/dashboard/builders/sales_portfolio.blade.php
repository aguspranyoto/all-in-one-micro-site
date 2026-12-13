<div class="space-y-6" x-if="payload.profile">
    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">2. Profil Sales &amp; Kontak WhatsApp</h2>
        </x-slot:header>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Nama Lengkap</label>
                <input type="text" x-model="payload.profile.full_name" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Jabatan</label>
                <input type="text" x-model="payload.profile.job_title" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Perusahaan / Dealer</label>
                <input type="text" x-model="payload.profile.company" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Wilayah Layanan</label>
                <input type="text" x-model="payload.profile.location" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Nomor WhatsApp (Format 628...)</label>
                <input type="tel" x-model="payload.profile.whatsapp" placeholder="6281234567890" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Email Bisnis</label>
                <input type="email" x-model="payload.profile.email" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Bio Singkat</label>
                <textarea rows="2" x-model="payload.profile.bio" class="w-full rounded-[var(--radius-control)] border border-line px-3 py-2 text-sm"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Foto Profil (Otomatis WebP &le; 250 KB)</label>
                <input type="file" accept="image/jpeg,image/png,image/webp" @change="uploadFile($event, 'profile.avatar_path', 'image')" class="block w-full text-xs text-ink-muted file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand-700">
                <p x-show="payload.profile?.avatar_path" class="mt-1 font-mono text-[11px] text-success-600" x-text="'Terunggah: ' + payload.profile?.avatar_path"></p>
            </div>
        </div>
    </x-card>

    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">3. Katalog Unit / Produk</h2>
            <button type="button" @click="payload.products = payload.products || []; payload.products.push({ id: 'prod_' + Date.now(), name: '', price: 0, price_label: '', badge: '', image_path: null, specs: [], wa_message: '' })"
                    class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-700 cursor-pointer">+ Tambah Unit</button>
        </x-slot:header>

        <div class="space-y-4">
            <template x-for="(prod, idx) in (payload.products || [])" :key="idx">
                <div class="rounded-xl border border-line bg-canvas p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-ink" x-text="'Unit #' + (idx + 1)"></span>
                        <button type="button" @click="payload.products.splice(idx, 1)" class="text-xs font-semibold text-danger-600 hover:underline cursor-pointer">Hapus</button>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block text-[11px] font-semibold text-ink-muted mb-1">Nama Unit / Produk</label>
                            <input type="text" x-model="prod.name" class="w-full min-h-[40px] rounded-lg border border-line bg-white px-3 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-ink-muted mb-1">Harga Numerik (untuk Kalkulator)</label>
                            <input type="number" x-model.number="prod.price" class="w-full min-h-[40px] rounded-lg border border-line bg-white px-3 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-ink-muted mb-1">Label Harga Tampil</label>
                            <input type="text" x-model="prod.price_label" placeholder="Mulai Rp 276,7 Juta" class="w-full min-h-[40px] rounded-lg border border-line bg-white px-3 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-ink-muted mb-1">Badge (Opsional)</label>
                            <input type="text" x-model="prod.badge" placeholder="Promo / Ready Stock" class="w-full min-h-[40px] rounded-lg border border-line bg-white px-3 text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-semibold text-ink-muted mb-1">Pesan WhatsApp Otomatis</label>
                            <input type="text" x-model="prod.wa_message" class="w-full min-h-[40px] rounded-lg border border-line bg-white px-3 text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-semibold text-ink-muted mb-1">Foto Unit (WebP &le; 250 KB)</label>
                            <input type="file" accept="image/jpeg,image/png,image/webp" @change="uploadFile($event, 'products.' + idx + '.image_path', 'image')" class="block w-full text-xs text-ink-muted">
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </x-card>

    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">4. Simulasi Cicilan &amp; Form Penawaran</h2>
        </x-slot:header>
        <div class="grid gap-4 sm:grid-cols-3">
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-ink cursor-pointer">
                <input type="checkbox" x-model="payload.calculator.enabled" class="h-4 w-4 rounded text-brand-600">
                <span>Aktifkan Kalkulator Cicilan</span>
            </label>
            <div>
                <label class="block text-[11px] font-semibold text-ink-muted mb-1">DP Default (%)</label>
                <input type="number" min="5" max="70" x-model.number="payload.calculator.default_dp_percent" class="w-full min-h-[40px] rounded-lg border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-ink-muted mb-1">Bunga Flat (%/thn)</label>
                <input type="number" step="0.5" min="0" max="30" x-model.number="payload.calculator.default_interest_rate" class="w-full min-h-[40px] rounded-lg border border-line px-3 text-sm">
            </div>
        </div>
    </x-card>
</div>
