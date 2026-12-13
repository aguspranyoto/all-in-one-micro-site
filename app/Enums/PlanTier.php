<?php

declare(strict_types=1);

namespace App\Enums;

enum PlanTier: string
{
    case FREE = 'free';
    case PAY_PER_EVENT = 'pay_per_event';
    case PRO_MONTHLY = 'pro_monthly';
    case PRO_YEARLY = 'pro_yearly';
    case RESELLER_CREDIT = 'reseller_credit';

    public function label(): string
    {
        return match ($this) {
            self::FREE => 'Gratis (Free)',
            self::PAY_PER_EVENT => 'Pay-Per-Event',
            self::PRO_MONTHLY => 'Pro Bulanan',
            self::PRO_YEARLY => 'Pro Tahunan',
            self::RESELLER_CREDIT => 'Kredit Reseller',
        };
    }

    public function isPaid(): bool
    {
        return $this !== self::FREE;
    }

    public function showsWatermark(): bool
    {
        return $this === self::FREE;
    }
}
