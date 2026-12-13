<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = (string) env('SEED_ADMIN_PASSWORD', 'SliraAdmin!2026');

        User::query()->updateOrCreate(
            ['email' => 'admin@slira.id'],
            [
                'name' => 'Admin slira.id',
                'password' => Hash::make($adminPassword),
                'email_verified_at' => now(),
                'role' => UserRole::ADMIN,
                'reseller_credits' => 100,
                'is_suspended' => false,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'demo@slira.id'],
            [
                'name' => 'Budi Santoso (Demo)',
                'password' => Hash::make('DemoSlira!2026'),
                'email_verified_at' => now(),
                'role' => UserRole::USER,
                'reseller_credits' => 0,
                'is_suspended' => false,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'agency@slira.id'],
            [
                'name' => 'Studio Undangan Nusantara (Reseller)',
                'password' => Hash::make('ResellerSlira!2026'),
                'email_verified_at' => now(),
                'role' => UserRole::RESELLER,
                'reseller_credits' => 10,
                'is_suspended' => false,
            ]
        );
    }
}
