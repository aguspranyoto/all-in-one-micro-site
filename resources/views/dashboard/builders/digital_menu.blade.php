<div class="space-y-6" x-if="payload.outlet">
    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">2. Profil Outlet &amp; WhatsApp Kasir</h2>
        </x-slot:header>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Nama Kafe / Warung</label>
                <input type="text" x-model="payload.outlet.name" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">WhatsApp Kasir (628...)</label>
                <input type="tel" x-model="payload.outlet.whatsapp_cashier" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Alamat Outlet</label>
                <input type="text" x-model="payload.outlet.address" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Jam Buka</label>
                <input type="text" x-model="payload.outlet.operating_hours" class="w-full min-h-[42px] rounded-[var(--radius-control)] border border-line px-3 text-sm">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Deskripsi Singkat</label>
                <textarea rows="2" x-model="payload.outlet.description" class="w-full rounded-[var(--radius-control)] border border-line px-3 py-2 text-sm"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-ink-secondary mb-1">Logo Outlet (WebP &le; 250 KB)</label>
                <input type="file" accept="image/jpeg,image/png,image/webp" @change="uploadFile($event, 'outlet.logo_path', 'image')" class="block w-full text-xs text-ink-muted">
            </div>
        </div>
    </x-card>

    <x-card>
        <x-slot:header>
            <h2 class="text-sm font-bold text-ink">3. Kategori &amp; Daftar Menu</h2>
            <button type="button" @click="payload.categories = payload.categories || []; payload.categories.push({ id: 'cat_' + Date.now(), name: 'Kategori Baru', items: [] })"
                    class="rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white cursor-pointer">+ Tambah Kategori</button>
        </x-slot:header>

        <div class="space-y-5">
            <template x-for="(cat, ci) in (payload.categories || [])" :key="ci">
                <div class="rounded-xl border border-line bg-canvas p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <input type="text" x-model="cat.name" placeholder="Nama Kategori (mis. Kopi)" class="flex-1 min-h-[38px] rounded-lg border border-line bg-white px-3 text-sm font-bold">
                        <button type="button" @click="cat.items.push({ id: 'item_' + Date.now(), name: '', description: '', price: 20000, image_path: null, badge: '', is_available: true })"
                                class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white cursor-pointer">+ Item</button>
                        <button type="button" @click="payload.categories.splice(ci, 1)" class="text-xs font-semibold text-danger-600 cursor-pointer">Hapus</button>
                    </div>

                    <template x-for="(item, ii) in (cat.items || [])" :key="ii">
                        <div class="rounded-lg border border-line bg-white p-3 grid gap-2 sm:grid-cols-12 items-center">
                            <input type="text" x-model="item.name" placeholder="Nama Menu" class="sm:col-span-4 min-h-[36px] rounded border border-line px-2.5 text-xs font-semibold">
                            <input type="number" x-model.number="item.price" placeholder="Harga" class="sm:col-span-3 min-h-[36px] rounded border border-line px-2.5 text-xs font-mono">
                            <input type="text" x-model="item.badge" placeholder="Best Seller" class="sm:col-span-2 min-h-[36px] rounded border border-line px-2.5 text-xs">
                            <label class="sm:col-span-2 inline-flex items-center gap-1 text-[11px] cursor-pointer">
                                <input type="checkbox" x-model="item.is_available" class="h-3.5 w-3.5 rounded text-brand-600">
                                <span>Tersedia</span>
                            </label>
                            <button type="button" @click="cat.items.splice(ii, 1)" class="sm:col-span-1 text-danger-600 text-xs font-bold cursor-pointer">&times;</button>
                            <input type="text" x-model="item.description" placeholder="Deskripsi singkat menu..." class="sm:col-span-8 min-h-[34px] rounded border border-line px-2.5 text-xs">
                            <input type="file" accept="image/jpeg,image/png,image/webp" @change="uploadFile($event, 'categories.' + ci + '.items.' + ii + '.image_path', 'image')" class="sm:col-span-4 text-[11px] text-ink-muted">
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </x-card>
</div>
