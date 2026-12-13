<x-layouts.admin title="Moderasi Halaman">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h1 class="text-2xl font-extrabold text-ink">Moderasi Halaman Micro-Site</h1>
        <form method="GET" action="{{ route('admin.pages.index') }}" class="flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari slug atau judul..." class="min-h-[40px] rounded-[var(--radius-control)] border border-line bg-surface px-3 text-sm">
            <select name="type" class="min-h-[40px] rounded-[var(--radius-control)] border border-line bg-surface px-3 text-sm">
                <option value="">Semua Tipe</option>
                @foreach($pageTypes as $t)
                    <option value="{{ $t->value }}" @selected($selectedType === $t->value)>{{ $t->shortLabel() }}</option>
                @endforeach
            </select>
            <select name="status" class="min-h-[40px] rounded-[var(--radius-control)] border border-line bg-surface px-3 text-sm">
                <option value="">Semua Status</option>
                <option value="active" @selected($selectedStatus === 'active')>Aktif</option>
                <option value="suspended" @selected($selectedStatus === 'suspended')>Suspended</option>
            </select>
            <x-button type="submit" variant="primary" size="sm">Filter</x-button>
        </form>
    </div>

    <x-card padding="p-0" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-surface-muted border-b border-line text-xs text-ink-muted">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Slug &amp; Judul</th>
                        <th class="px-5 py-3.5 font-semibold">Pemilik</th>
                        <th class="px-5 py-3.5 font-semibold">Tipe / Paket</th>
                        <th class="px-5 py-3.5 font-semibold">Views</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Moderasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach($pages as $p)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-ink">{{ $p->title }}</p>
                                <a href="{{ $p->publicUrl() }}" target="_blank" class="font-mono text-xs text-brand-600 hover:underline">/{{ $p->slug }}</a>
                            </td>
                            <td class="px-5 py-4 text-xs text-ink-secondary">
                                {{ $p->user?->name }}<br>
                                <span class="text-ink-muted">{{ $p->user?->email }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs space-y-1">
                                <x-badge variant="brand">{{ $p->type->shortLabel() }}</x-badge>
                                <p class="text-ink-muted">{{ $p->plan_tier->label() }}</p>
                            </td>
                            <td class="px-5 py-4 font-bold tabular-nums">{{ number_format((int) ($p->total_views ?? 0)) }}</td>
                            <td class="px-5 py-4">
                                <x-badge :variant="$p->is_suspended ? 'danger' : ($p->is_active ? 'success' : 'neutral')">
                                    {{ $p->is_suspended ? 'Takedown' : ($p->is_active ? 'Aktif' : 'Nonaktif') }}
                                </x-badge>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="{{ route('admin.pages.toggle-suspend', $p) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-button type="submit" :variant="$p->is_suspended ? 'secondary' : 'danger'" size="sm">
                                        {{ $p->is_suspended ? 'Pulihkan' : 'Takedown' }}
                                    </x-button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <div class="mt-5">{{ $pages->links() }}</div>
</x-layouts.admin>
