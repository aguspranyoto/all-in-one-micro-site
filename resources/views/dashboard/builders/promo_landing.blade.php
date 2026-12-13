<div class="space-y-6" x-if="payload.hero">
    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">2. Penawaran Utama &amp; Countdown Promo</h2>
        </x-slot:header>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Badge Penawaran</label>
                <input type="text" x-model="payload.hero.badge" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Teks Tombol CTA</label>
                <input type="text" x-model="payload.hero.cta_label" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Headline Utama</label>
                <input type="text" x-model="payload.hero.headline" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm font-semibold">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Sub-Headline</label>
                <textarea rows="2" x-model="payload.hero.subheadline" class="w-full rounded-[var(--radius-control)] border border-line px-3 py-2 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Durasi Timer Evergreen (Menit)</label>
                <input type="number" min="15" max="1440" x-model.number="payload.hero.countdown_value" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">WhatsApp Penjual (628...)</label>
                <input type="tel" x-model="payload.order_form.whatsapp" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm font-mono">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Foto Produk Utama (WebP &le; 250 KB)</label>
                <input type="file" accept="image/jpeg,image/png,image/webp" @change="uploadFile($event, 'hero.hero_image_path', 'image')" class="block w-full text-xs text-ink-muted">
            </div>
        </div>
    </x-card>

    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">3. Paket Harga / Bundling</h2>
            <button type="button" @click="payload.packages = payload.packages || []; payload.packages.push({ id: 'pkg_' + Date.now(), name: '', original_price: 200000, promo_price: 129000, highlight: false })"
                    class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white cursor-pointer">+ Tambah Paket</button>
        </x-slot:header>
        <div class="space-y-3">
            <template x-for="(pkg, idx) in (payload.packages || [])" :key="idx">
                <div class="rounded-xl border border-line bg-canvas p-3 grid gap-2 sm:grid-cols-12 items-center">
                    <input type="text" x-model="pkg.name" placeholder="Nama Paket" class="sm:col-span-5 min-h-[38px] rounded-lg border border-line bg-white px-2.5 text-xs font-semibold">
                    <input type="number" x-model.number="pkg.original_price" placeholder="Harga Coret" class="sm:col-span-2 min-h-[38px] rounded-lg border border-line bg-white px-2 text-xs">
                    <input type="number" x-model.number="pkg.promo_price" placeholder="Harga Promo" class="sm:col-span-2 min-h-[38px] rounded-lg border border-line bg-white px-2 text-xs font-bold">
                    <label class="sm:col-span-2 inline-flex items-center gap-1 text-[11px] cursor-pointer">
                        <input type="checkbox" x-model="pkg.highlight" class="h-3.5 w-3.5 rounded text-brand-600">
                        <span>Terlaris</span>
                    </label>
                    <button type="button" @click="payload.packages.splice(idx, 1)" class="sm:col-span-1 text-danger-600 text-xs font-bold cursor-pointer">&times;</button>
                </div>
            </template>
        </div>
    </x-card>
</div>
