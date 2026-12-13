<?php

declare(strict_types=1);

namespace App\Enums;

enum SubmissionType: string
{
    case RSVP_WISH = 'rsvp_wish';
    case LEAD_INQUIRY = 'lead_inquiry';
    case QUICK_ORDER = 'quick_order';
    case PAGE_REPORT = 'page_report';

    public function label(): string
    {
        return match ($this) {
            self::RSVP_WISH => 'RSVP & Ucapan',
            self::LEAD_INQUIRY => 'Permintaan Penawaran',
            self::QUICK_ORDER => 'Pesanan Cepat',
            self::PAGE_REPORT => 'Laporan Halaman',
        };
    }
}
