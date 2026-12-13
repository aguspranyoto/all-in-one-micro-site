<x-layouts.admin title="Kelola Pengguna">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h1 class="text-2xl font-extrabold text-ink">Manajemen Pengguna &amp; Kredit Reseller</h1>
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama / email..." class="min-h-[40px] rounded-[var(--radius-control)] border border-line bg-surface px-3 text-sm">
            <select name="role" class="min-h-[40px] rounded-[var(--radius-control)] border border-line bg-surface px-3 text-sm">
                <option value="">Semua Role</option>
                @foreach($roles as $r)
                    <option value="{{ $r->value }}" @selected($selectedRole === $r->value)>{{ $r->label() }}</option>
                @endforeach
            </select>
            <x-button type="submit" variant="primary" size="sm">Filter</x-button>
        </form>
    </div>

    <x-card padding="p-0" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-surface-muted border-b border-line text-xs text-ink-muted">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Pengguna</th>
                        <th class="px-5 py-3.5 font-semibold">Halaman</th>
                        <th class="px-5 py-3.5 font-semibold">Role, Kredit &amp; Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach($users as $u)
                        <tr>
                            <td class="px-5 py-4 align-top">
                                <p class="font-semibold text-ink">{{ $u->name }}</p>
                                <p class="text-xs text-ink-muted">{{ $u->email }}</p>
                                @if($u->is_suspended)
                                    <x-badge variant="danger" class="mt-1">Suspended</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-4 align-top font-bold tabular-nums">{{ $u->pages_count }}</td>
                            <td class="px-5 py-4 align-top">
                                <form method="POST" action="{{ route('admin.users.update', $u) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="min-h-[38px] rounded-lg border border-line bg-surface px-2.5 text-xs">
                                        @foreach($roles as $r)
                                            <option value="{{ $r->value }}" @selected($u->role === $r)>{{ $r->label() }}</option>
                                        @endforeach
                                    </select>
                                    <div class="flex items-center gap-1">
                                        <span class="text-xs text-ink-muted">Kredit:</span>
                                        <input type="number" name="reseller_credits" min="0" value="{{ $u->reseller_credits }}" class="w-20 min-h-[38px] rounded-lg border border-line px-2 text-xs font-mono">
                                    </div>
                                    <label class="inline-flex items-center gap-1.5 text-xs cursor-pointer">
                                        <input type="hidden" name="is_suspended" value="0">
                                        <input type="checkbox" name="is_suspended" value="1" @checked($u->is_suspended) class="h-4 w-4 rounded text-danger-600">
                                        <span>Suspend</span>
                                    </label>
                                    <x-button type="submit" variant="secondary" size="sm">Simpan</x-button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <div class="mt-5">{{ $users->links() }}</div>
</x-layouts.admin>
