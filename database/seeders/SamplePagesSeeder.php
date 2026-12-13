<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PageType;
use App\Enums\PlanTier;
use App\Models\Page;
use App\Models\User;
use App\Services\DefaultPayloadFactory;
use Illuminate\Database\Seeder;

class SamplePagesSeeder extends Seeder
{
    public function run(): void
    {
        $demoUser = User::query()->where('email', 'demo@slira.id')->firstOrFail();
        $resellerUser = User::query()->where('email', 'agency@slira.id')->firstOrFail();

        $samples = [
            [
                'user_id' => $demoUser->id,
                'slug' => 'budi-toyota',
                'type' => PageType::SALES_PORTFOLIO,
                'theme' => 'executive-auto',
                'plan_tier' => PlanTier::PRO_YEARLY,
                'title' => 'Budi Santoso — Senior Sales Executive Auto2000',
                'meta_description' => 'Promo kredit mobil Toyota terbaru Jakarta Selatan. Simulasi cicilan cepat, ready stock, dan konsultasi langsung via WhatsApp.',
                'is_active' => true,
                'is_indexable' => true,
                'expires_at' => now()->addYear(),
            ],
            [
                'user_id' => $resellerUser->id,
                'slug' => 'romeo-juliet',
                'type' => PageType::EVENT_INVITATION,
                'theme' => 'botanical-ivory',
                'plan_tier' => PlanTier::PAY_PER_EVENT,
                'title' => 'Undangan Pernikahan Romeo & Juliet',
                'meta_description' => 'Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan Romeo & Juliet.',
                'is_active' => true,
                'is_indexable' => true,
                'expires_at' => now()->addYear(),
            ],
            [
                'user_id' => $demoUser->id,
                'slug' => 'masjid-al-ikhlas',
                'type' => PageType::LINKS_HUB,
                'theme' => 'masjid-serenity',
                'plan_tier' => PlanTier::FREE,
                'title' => 'Masjid Al-Ikhlas Bintaro — Informasi & Jadwal Kajian',
                'meta_description' => 'Informasi jadwal kajian rutin, lokasi Google Maps, sekretariat DKM, dan infaq digital Masjid Al-Ikhlas Bintaro Sektor 5.',
                'is_active' => true,
                'is_indexable' => true,
                'expires_at' => null,
            ],
            [
                'user_id' => $demoUser->id,
                'slug' => 'kopi-senja',
                'type' => PageType::DIGITAL_MENU,
                'theme' => 'artisan-coffee',
                'plan_tier' => PlanTier::PRO_MONTHLY,
                'title' => 'Menu Digital Kopi Senja & Roti Bakar Kemang',
                'meta_description' => 'Lihat daftar menu kopi susu gula aren & roti bakar hangat Kopi Senja Kemang. Pesan langsung ke kasir via WhatsApp.',
                'is_active' => true,
                'is_indexable' => true,
                'expires_at' => now()->addMonth(),
            ],
            [
                'user_id' => $demoUser->id,
                'slug' => 'rina-designer',
                'type' => PageType::FREELANCER_CV,
                'theme' => 'studio-mono',
                'plan_tier' => PlanTier::FREE,
                'title' => 'Rina Kusuma — Brand & UI/UX Product Designer',
                'meta_description' => 'Portofolio, pengalaman kerja, rate card layanan desain UI/UX & identitas visual oleh Rina Kusuma di Bandung (Remote).',
                'is_active' => true,
                'is_indexable' => true,
                'expires_at' => null,
            ],
            [
                'user_id' => $demoUser->id,
                'slug' => 'serum-glow',
                'type' => PageType::PROMO_LANDING,
                'theme' => 'conversion-bold',
                'plan_tier' => PlanTier::PAY_PER_EVENT,
                'title' => 'Promo Serum Niacinamide 10% BPOM — Diskon 40%',
                'meta_description' => 'Kulit cerah merata dalam 14 hari tanpa rasa lengket. Terdaftar BPOM, bisa COD, stok promo terbatas hari ini.',
                'is_active' => true,
                'is_indexable' => true,
                'expires_at' => now()->addMonths(6),
            ],
        ];

        foreach ($samples as $item) {
            Page::withTrashed()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $item['user_id'],
                    'type' => $item['type'],
                    'theme' => $item['theme'],
                    'plan_tier' => $item['plan_tier'],
                    'title' => $item['title'],
                    'meta_description' => $item['meta_description'],
                    'payload' => DefaultPayloadFactory::forType($item['type'], $item['theme']),
                    'is_active' => $item['is_active'],
                    'is_indexable' => $item['is_indexable'],
                    'is_suspended' => false,
                    'expires_at' => $item['expires_at'],
                    'deleted_at' => null,
                ]
            );
        }
    }
}
