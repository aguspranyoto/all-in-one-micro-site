<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case USER = 'user';
    case RESELLER = 'reseller';
    case ADMIN = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::USER => 'Pengguna',
            self::RESELLER => 'Reseller / Agency',
            self::ADMIN => 'Administrator',
        };
    }
}
