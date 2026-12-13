<div x-data="pageBuilder({
        type: @json($initialType),
        theme: @json($initialTheme),
        slug: @json($initialSlug),
        title: @json($initialTitle),
        metaDescription: @json($initialMeta),
        isActive: {{ $initialActive ? 'true' : 'false' }},
        isIndexable: {{ $initialIndexable ? 'true' : 'false' }},
        payload: {{ json_encode($initialPayload) }},
        templatesByType: {{ json_encode($templatesByType) }},
        defaultPayloads: {{ json_encode($defaultPayloads) }},
        pageId: {{ $page ? $page->id : 'null' }},
        csrfToken: @json(csrf_token()),
        checkSlugUrl: @json(route('dashboard.pages.check-slug')),
        uploadUrl: @json(route('dashboard.media.upload'))
    })"
     class="grid gap-6 lg:grid-cols-12 items-start">

    {{-- Left Column: Structured Builder Form --}}
    <form method="POST" action="{{ $action }}" class="lg:col-span-7 space-y-6">
        @csrf
        @if($mode === 'edit')
            @method('PUT')
        @endif

        <input type="hidden" name="payload" :value="payloadJson">
        <input type="hidden" name="is_active" :value="isActive ? 1 : 0">
        <input type="hidden" name="is_indexable" :value="isIndexable ? 1 : 0">

        {{-- Upload Error Banner --}}
        <template x-if="uploadError">
            <div role="alert" class="rounded-[var(--radius-control)] border border-red-200 bg-danger-50 px-4 py-3 text-xs font-medium text-red-900" x-text="uploadError"></div>
        </template>

        {{-- Section 1: Category, Template, Slug & SEO --}}
        <x-card>
            <x-slot:header>
                <h2 class="text-sm font-bold text-ink">1. Identitas Halaman, Template &amp; SEO</h2>
            </x-slot:header>

            <div class="space-y-4">
                @if($mode === 'create')
                    <div>
                        <label for="page_type" class="block text-xs font-semibold text-ink-secondary mb-1.5">Kategori Micro-Site</label>
                        <select id="page_type" name="type" x-model="type" @change="onTypeChange()"
                                class="w-full min-h-[44px] rounded-[var(--radius-control)] border border-line bg-surface px-3.5 text-sm font-medium text-ink">
                            @foreach($pageTypes as $pt)
                                <option value="{{ $pt->value }}">{{ $pt->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="type" value="{{ $page->type->value }}">
                @endif

                <div>
                    <label for="page_theme" class="block text-xs font-semibold text-ink-secondary mb-1.5">Desain Template</label>
                    <select id="page_theme" name="theme" x-model="theme"
                            class="w-full min-h-[44px] rounded-[var(--radius-control)] border border-line bg-surface px-3.5 text-sm font-medium text-ink">
                        <template x-for="(meta, key) in availableThemes" :key="key">
                            <option :value="key" x-text="meta.label + (meta.tier === 'premium' ? ' (Premium)' : ' (Gratis)')"></option>
                        </template>
                    </select>
                </div>

                <div>
                    <label for="page_slug" class="block text-xs font-semibold text-ink-secondary mb-1.5">Alamat URL (Slug)</label>
                    <div class="flex items-stretch rounded-[var(--radius-control)] border border-line overflow-hidden focus-within:border-brand-600 focus-within:ring-2 focus-within:ring-brand-600/20">
                        <span class="inline-flex items-center bg-surface-muted px-3 font-mono text-xs text-ink-muted border-r border-line">slira.id/</span>
                        <input id="page_slug" name="slug" type="text" x-model="slug" @input="scheduleSlugCheck()" @blur="normalizeSlug()" required maxlength="60" placeholder="nama-bisnis-anda"
                               class="flex-1 min-h-[44px] border-0 bg-surface px-3 font-mono text-sm text-ink focus:outline-none">
                    </div>
                    <p class="mt-1.5 text-xs"
                       :class="slugStatus === 'available' ? 'text-success-600 font-medium' : (slugStatus === 'unavailable' ? 'text-danger-600 font-medium' : 'text-ink-muted')"
                       x-text="checkingSlug ? 'Memeriksa ketersediaan...' : (slugMessage || 'Gunakan huruf kecil, angka, dan tanda hubung (min. 3 karakter).')"></p>
                </div>

                <div>
                    <label for="page_title" class="block text-xs font-semibold text-ink-secondary mb-1.5">Judul Halaman (Tag &lt;title&gt; &amp; WhatsApp Preview)</label>
                    <input id="page_title" name="title" type="text" x-model="title" required maxlength="160" placeholder="Contoh: Budi Santoso — Sales Toyota Jakarta"
                           class="w-full min-h-[44px] rounded-[var(--radius-control)] border border-line bg-surface px-3.5 text-sm text-ink">
                </div>

                <div>
                    <label for="page_meta" class="block text-xs font-semibold text-ink-secondary mb-1.5">Deskripsi SEO &amp; Preview WhatsApp (Maks. 155 karakter ideal)</label>
                    <textarea id="page_meta" name="meta_description" rows="2" x-model="metaDescription" maxlength="320" placeholder="Deskripsi singkat yang tampil saat tautan dibagikan ke WhatsApp atau muncul di Google..."
                              class="w-full rounded-[var(--radius-control)] border border-line bg-surface px-3.5 py-2.5 text-sm text-ink"></textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 pt-2 border-t border-line">
                    <div>
                        <label for="accent_color" class="block text-xs font-semibold text-ink-secondary mb-1.5">Warna Aksen Utama</label>
                        <div class="flex items-center gap-2">
                            <input id="accent_color" type="color" x-model="payload.appearance.accent_color" class="h-10 w-12 rounded-lg border border-line cursor-pointer">
                            <input type="text" x-model="payload.appearance.accent_color" maxlength="7" class="flex-1 min-h-[40px] rounded-[var(--radius-control)] border border-line px-3 font-mono text-xs uppercase">
                        </div>
                    </div>
                    <div class="flex flex-col justify-center gap-2">
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-ink-secondary cursor-pointer">
                            <input type="checkbox" x-model="isActive" class="h-4 w-4 rounded border-line text-brand-600">
                            <span>Publikasikan halaman (Aktif)</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-ink-secondary cursor-pointer">
                            <input type="checkbox" x-model="isIndexable" class="h-4 w-4 rounded border-line text-brand-600">
                            <span>Izinkan Google mengindeks (SEO)</span>
                        </label>
                    </div>
                </div>
            </div>
        </x-card>

        {{-- Section 2: Type-Specific Builder Partials --}}
        <div x-show="type === 'sales_portfolio'" x-cloak>
            @include('dashboard.builders.sales_portfolio')
        </div>
        <div x-show="type === 'event_invitation'" x-cloak>
            @include('dashboard.builders.event_invitation', ['audioPresets' => $audioPresets])
        </div>
        <div x-show="type === 'links_hub'" x-cloak>
            @include('dashboard.builders.links_hub')
        </div>
        <div x-show="type === 'digital_menu'" x-cloak>
            @include('dashboard.builders.digital_menu')
        </div>
        <div x-show="type === 'freelancer_cv'" x-cloak>
            @include('dashboard.builders.freelancer_cv')
        </div>
        <div x-show="type === 'promo_landing'" x-cloak>
            @include('dashboard.builders.promo_landing')
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <x-button :href="route('dashboard')" variant="secondary">Batal</x-button>
            <x-button type="submit" variant="cta" size="lg">
                {{ $mode === 'create' ? 'Simpan & Terbitkan Halaman' : 'Simpan Perubahan' }}
            </x-button>
        </div>
    </form>

    {{-- Right Column: Live Mobile Preview (Alpine.js) --}}
    <aside class="lg:col-span-5 lg:sticky lg:top-20">
        <div class="rounded-[var(--radius-card)] border border-line bg-surface p-4 shadow-[var(--shadow-card)]">
            <div class="mb-3 flex items-center justify-between text-xs">
                <span class="font-bold text-ink">Pratinjau Langsung (Mobile)</span>
                <span class="font-mono text-ink-muted" x-text="'slira.id/' + (slug || 'slug-anda')"></span>
            </div>

            <div class="mx-auto max-w-[340px] rounded-[1.8rem] border-8 border-slate-900 bg-white overflow-hidden shadow-lg">
                <div class="bg-slate-900 px-3 py-2 text-[10px] font-mono text-slate-300 flex items-center justify-between">
                    <span class="truncate" x-text="'https://slira.id/' + (slug || 'slug-anda')"></span>
                    <span class="rounded bg-emerald-500/20 px-1.5 py-0.5 text-emerald-300" x-text="theme"></span>
                </div>

                <div class="p-4 max-h-[540px] overflow-y-auto text-slate-900 space-y-4">
                    {{-- Dynamic Header Preview --}}
                    <div class="rounded-2xl p-4 text-white" :style="'background-color: ' + (payload.appearance?.accent_color || '#2563EB')">
                        <p class="text-[10px] uppercase tracking-wider opacity-80" x-text="type.replace('_', ' ')"></p>
                        <p class="mt-1 text-lg font-extrabold leading-tight"
                           x-text="title || payload.profile?.full_name || payload.profile?.display_name || payload.cover?.couple_short_name || payload.outlet?.name || payload.hero?.headline || 'Judul Halaman Anda'"></p>
                        <p class="mt-1 text-xs opacity-90 line-clamp-2"
                           x-text="metaDescription || payload.profile?.bio || payload.outlet?.description || payload.hero?.subheadline || payload.cover?.opening_quote || ''"></p>
                    </div>

                    {{-- Live Preview Snippets by Type --}}
                    <template x-if="type === 'sales_portfolio' && Array.isArray(payload.products)">
                        <div class="space-y-2">
                            <p class="text-xs font-bold text-slate-700">Katalog Unit (<span x-text="payload.products.length"></span>)</p>
                            <template x-for="(p, idx) in payload.products.slice(0, 3)" :key="idx">
                                <div class="rounded-xl border border-slate-200 p-3">
                                    <p class="text-xs font-bold" x-text="p.name || 'Nama Unit'"></p>
                                    <p class="text-xs font-extrabold mt-0.5" :style="'color:' + (payload.appearance?.accent_color || '#2563EB')" x-text="p.price_label || window.sliraFormatIdr(p.price)"></p>
                                </div>
                            </template>
                        </div>
                    </template>

                    <template x-if="type === 'event_invitation'">
                        <div class="space-y-2 text-center">
                            <p class="text-xs text-slate-500" x-text="payload.cover?.title || 'The Wedding of'"></p>
                            <p class="text-xl font-serif font-bold" :style="'color:' + (payload.appearance?.accent_color || '#2D5A3D')" x-text="payload.cover?.couple_short_name || 'Nama Mempelai'"></p>
                            <template x-for="(ev, idx) in (payload.events || []).slice(0, 2)" :key="idx">
                                <div class="rounded-xl border border-slate-200 p-2.5 text-left">
                                    <p class="text-xs font-bold" x-text="ev.name"></p>
                                    <p class="text-[11px] text-slate-500" x-text="(ev.date_label || '') + ' • ' + (ev.venue_name || '')"></p>
                                </div>
                            </template>
                        </div>
                    </template>

                    <template x-if="type === 'links_hub' && Array.isArray(payload.links)">
                        <div class="space-y-2">
                            <template x-for="(lk, idx) in payload.links.slice(0, 5)" :key="idx">
                                <div class="rounded-xl px-3.5 py-2.5 text-xs font-semibold text-center"
                                     :class="lk.highlight ? 'text-white' : 'border border-slate-200 bg-slate-50 text-slate-800'"
                                     :style="lk.highlight ? 'background-color:' + (payload.appearance?.accent_color || '#0F766E') : ''"
                                     x-text="lk.label || 'Tautan'"></div>
                            </template>
                        </div>
                    </template>

                    <template x-if="type === 'digital_menu' && Array.isArray(payload.categories)">
                        <div class="space-y-2">
                            <template x-for="(cat, ci) in payload.categories.slice(0, 2)" :key="ci">
                                <div>
                                    <p class="text-xs font-bold text-slate-700 mb-1" x-text="cat.name"></p>
                                    <template x-for="(item, ii) in (cat.items || []).slice(0, 3)" :key="ii">
                                        <div class="flex justify-between items-center py-1.5 border-b border-slate-100 text-xs">
                                            <span class="font-medium truncate pr-2" x-text="item.name"></span>
                                            <span class="font-bold shrink-0" x-text="window.sliraFormatIdr(item.price)"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>

                    <template x-if="type === 'freelancer_cv'">
                        <div class="space-y-2">
                            <div class="flex flex-wrap gap-1">
                                <template x-for="(sk, idx) in (payload.skills || []).slice(0, 6)" :key="idx">
                                    <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-semibold" x-text="sk"></span>
                                </template>
                            </div>
                            <template x-for="(sv, idx) in (payload.services || []).slice(0, 2)" :key="idx">
                                <div class="rounded-xl border border-slate-200 p-2.5 flex justify-between text-xs">
                                    <span class="font-semibold" x-text="sv.name"></span>
                                    <span class="font-bold" x-text="sv.rate_label"></span>
                                </div>
                            </template>
                        </div>
                    </template>

                    <template x-if="type === 'promo_landing'">
                        <div class="space-y-2">
                            <template x-for="(pk, idx) in (payload.packages || []).slice(0, 3)" :key="idx">
                                <div class="rounded-xl border p-2.5 flex justify-between items-center text-xs"
                                     :class="pk.highlight ? 'border-red-400 bg-red-50/40' : 'border-slate-200'">
                                    <span class="font-bold" x-text="pk.name"></span>
                                    <span class="font-extrabold" x-text="window.sliraFormatIdr(pk.promo_price)"></span>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </aside>
</div>
