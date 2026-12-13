@props([
    'page',
    'payload',
    'isPreview' => false,
    'barBg' => 'bg-slate-900 text-white',
    'btnBg' => 'bg-emerald-600 hover:bg-emerald-700 text-white',
])

<div x-show="totalItems > 0" x-cloak class="fixed bottom-4 inset-x-0 z-40 px-4">
    <div class="mx-auto max-w-lg rounded-2xl {{ $barBg }} p-3 shadow-2xl flex items-center justify-between gap-3">
        <div class="pl-2">
            <p class="text-xs opacity-80"><span x-text="totalItems"></span> item dipilih</p>
            <p class="text-base font-extrabold tabular-nums" x-text="idr(subtotal)"></p>
        </div>
        <button type="button" @click="drawerOpen = true"
                class="min-h-[44px] rounded-xl px-5 text-sm font-bold cursor-pointer {{ $btnBg }}">
            Lihat Pesanan
        </button>
    </div>
</div>

{{-- Order Drawer Modal --}}
<div x-show="drawerOpen" x-cloak @keydown.escape.window="drawerOpen = false"
     class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-slate-950/65 p-0 sm:p-4"
     role="dialog" aria-modal="true" aria-label="Keranjang Pesanan">
    <div @click.outside="drawerOpen = false" class="w-full max-w-lg rounded-t-3xl sm:rounded-2xl bg-white text-slate-900 p-6 max-h-[88vh] overflow-y-auto shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
            <h2 class="text-lg font-bold">Ringkasan Pesanan</h2>
            <button type="button" @click="drawerOpen = false" class="min-h-[38px] min-w-[38px] inline-flex items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 cursor-pointer" aria-label="Tutup keranjang">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            <template x-for="item in cartList" :key="item.id">
                <div class="py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-900" x-text="item.name"></p>
                        <p class="text-xs text-slate-500 tabular-nums" x-text="idr(item.price) + ' × ' + item.qty"></p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" @click="decrement(item.id)" class="h-8 w-8 rounded-lg border border-slate-300 font-bold text-slate-700 cursor-pointer">−</button>
                        <span class="w-5 text-center text-sm font-bold tabular-nums" x-text="item.qty"></span>
                        <button type="button" @click="add(item)" class="h-8 w-8 rounded-lg border border-slate-300 font-bold text-slate-700 cursor-pointer">+</button>
                    </div>
                </div>
            </template>
        </div>

        <div class="mt-4 space-y-3 border-t border-slate-200 pt-4">
            <div>
                <label for="cart_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Pemesan</label>
                <input id="cart_name" type="text" x-model="customerName" placeholder="Nama Anda" class="w-full min-h-[42px] rounded-xl border border-slate-300 px-3 text-sm">
            </div>
            <div x-show="askTableNumber">
                <label for="cart_table" class="block text-xs font-semibold text-slate-700 mb-1">Nomor Meja / Takeaway</label>
                <input id="cart_table" type="text" x-model="tableNumber" placeholder="Contoh: Meja 04 / Takeaway" class="w-full min-h-[42px] rounded-xl border border-slate-300 px-3 text-sm">
            </div>
            <div>
                <label for="cart_note" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Pesanan (Opsional)</label>
                <input id="cart_note" type="text" x-model="orderNote" placeholder="Less sugar, pedas sedang, dll." class="w-full min-h-[42px] rounded-xl border border-slate-300 px-3 text-sm">
            </div>
        </div>

        <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4">
            <div>
                <p class="text-xs text-slate-500">Total Estimasi</p>
                <p class="text-xl font-extrabold text-slate-900 tabular-nums" x-text="idr(subtotal)"></p>
            </div>
            <button type="button" @click="checkoutWhatsapp()"
                    class="min-h-[46px] rounded-xl bg-emerald-600 px-6 text-sm font-bold text-white hover:bg-emerald-700 cursor-pointer">
                Pesan via WhatsApp
            </button>
        </div>
    </div>
</div>
