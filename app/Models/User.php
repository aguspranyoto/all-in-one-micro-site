<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PlanTier;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'email_verified_at',
    'google_id',
    'avatar',
    'password',
    'role',
    'reseller_credits',
    'is_suspended',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'reseller_credits' => 'integer',
            'is_suspended' => 'boolean',
        ];
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(PageMedia::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    public function isReseller(): bool
    {
        return $this->role === UserRole::RESELLER;
    }

    public function hasRole(UserRole|string ...$roles): bool
    {
        $allowed = array_map(
            static fn (UserRole|string $role): string => $role instanceof UserRole ? $role->value : $role,
            $roles
        );

        return in_array($this->role?->value ?? UserRole::USER->value, $allowed, true);
    }

    public function isNewFreeAccount(): bool
    {
        if ($this->isAdmin() || $this->isReseller()) {
            return false;
        }

        $hasPaidPage = $this->pages()
            ->where('plan_tier', '!=', PlanTier::FREE->value)
            ->exists();

        if ($hasPaidPage) {
            return false;
        }

        return $this->created_at === null || $this->created_at->gt(now()->subDays(7));
    }
}
