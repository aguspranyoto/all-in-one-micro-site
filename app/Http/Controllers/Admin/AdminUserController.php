<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', '');

        $users = User::query()
            ->withCount('pages')
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q): void {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            }))
            ->when(in_array($role, array_map(static fn (UserRole $r): string => $r->value, UserRole::cases()), true), fn ($query) => $query->where('role', $role))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users', [
            'users' => $users,
            'roles' => UserRole::cases(),
            'q' => $q,
            'selectedRole' => $role,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(array_map(static fn (UserRole $r): string => $r->value, UserRole::cases()))],
            'reseller_credits' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_suspended' => ['nullable', 'boolean'],
        ]);

        $suspend = (bool) ($validated['is_suspended'] ?? false);
        if ($user->id === $request->user()->id && $suspend) {
            return back()->with('error', 'Anda tidak dapat menangguhkan akun admin Anda sendiri.');
        }

        $user->update([
            'role' => UserRole::from($validated['role']),
            'reseller_credits' => (int) $validated['reseller_credits'],
            'is_suspended' => $suspend,
        ]);

        return back()->with('success', "Data pengguna {$user->email} berhasil diperbarui.");
    }
}
