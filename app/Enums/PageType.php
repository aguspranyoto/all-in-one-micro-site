<?php

declare(strict_types=1);

namespace App\Enums;

enum PageType: string
{
    case SALES_PORTFOLIO = 'sales_portfolio';
    case EVENT_INVITATION = 'event_invitation';
    case LINKS_HUB = 'links_hub';
    case DIGITAL_MENU = 'digital_menu';
    case FREELANCER_CV = 'freelancer_cv';
    case PROMO_LANDING = 'promo_landing';

    public function label(): string
    {
        return match ($this) {
            self::SALES_PORTFOLIO => 'Sales & Agent Digital Card',
            self::EVENT_INVITATION => 'Undangan Pernikahan & Acara',
            self::LINKS_HUB => 'Smart Links & Organization Hub',
            self::DIGITAL_MENU => 'Digital Menu Kafe & Resto',
            self::FREELANCER_CV => 'Digital CV & Freelancer',
            self::PROMO_LANDING => 'Mini Product Launch & Promo',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::SALES_PORTFOLIO => 'Sales Portfolio',
            self::EVENT_INVITATION => 'Undangan Digital',
            self::LINKS_HUB => 'Links & Hub',
            self::DIGITAL_MENU => 'Menu Digital',
            self::FREELANCER_CV => 'CV Freelancer',
            self::PROMO_LANDING => 'Promo Landing',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::SALES_PORTFOLIO => 'Kartu nama digital, katalog unit, kalkulator cicilan, simpan kontak .vcf, dan form penawaran.',
            self::EVENT_INVITATION => 'Undangan elegan dengan personalisasi tamu, countdown, peta, galeri, amplop digital, dan RSVP.',
            self::LINKS_HUB => 'Profil brand/UMKM/masjid, kumpulan tautan, jadwal kajian/kegiatan, katalog mini, dan donasi QRIS.',
            self::DIGITAL_MENU => 'QR menu terkategori dengan keranjang belanja otomatis ke WhatsApp kasir.',
            self::FREELANCER_CV => 'Portofolio ringkas, keahlian, pengalaman, rate card layanan, dan unduh CV PDF.',
            self::PROMO_LANDING => 'Halaman konversi satu produk dengan timer promo, before-after, paket harga, FAQ, dan order cepat.',
        };
    }

    public function defaultTheme(): string
    {
        return match ($this) {
            self::SALES_PORTFOLIO => 'executive-auto',
            self::EVENT_INVITATION => 'botanical-ivory',
            self::LINKS_HUB => 'masjid-serenity',
            self::DIGITAL_MENU => 'artisan-coffee',
            self::FREELANCER_CV => 'studio-mono',
            self::PROMO_LANDING => 'conversion-bold',
        };
    }

    public function submissionType(): ?SubmissionType
    {
        return match ($this) {
            self::EVENT_INVITATION => SubmissionType::RSVP_WISH,
            self::SALES_PORTFOLIO => SubmissionType::LEAD_INQUIRY,
            self::PROMO_LANDING => SubmissionType::QUICK_ORDER,
            default => null,
        };
    }

    public function hasPublicForm(): bool
    {
        return $this->submissionType() !== null;
    }
}
