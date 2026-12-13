<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\PageType;

class DefaultPayloadFactory
{
    /**
     * @return array<string, mixed>
     */
    public static function forType(PageType $type, ?string $theme = null): array
    {
        $resolvedTheme = $theme ?: $type->defaultTheme();
        $defaultAccent = (string) config("templates.{$type->value}.{$resolvedTheme}.default_accent", '#0F766E');

        return match ($type) {
            PageType::SALES_PORTFOLIO => [
                'schema_version' => 1,
                'appearance' => [
                    'accent_color' => $defaultAccent,
                    'font_preset' => 'modern_sans',
                ],
                'profile' => [
                    'avatar_path' => null,
                    'full_name' => 'Budi Santoso',
                    'job_title' => 'Senior Sales Executive',
                    'company' => 'Auto2000 Jakarta Selatan',
                    'location' => 'Jakarta Selatan & Jabodetabek',
                    'bio' => 'Konsultasi pembelian unit baru cash & kredit dengan proses cepat, bunga ringan, dan layanan antar unit.',
                    'is_verified_display' => true,
                    'whatsapp' => '6281234567890',
                    'email' => 'budi.santoso@slira.id',
                    'default_wa_message' => 'Halo Pak Budi, saya ingin konsultasi promo & simulasi cicilan unit terbaru.',
                    'social_links' => [
                        ['platform' => 'instagram', 'url' => 'https://instagram.com/buditoyota.id'],
                    ],
                ],
                'products' => [
                    [
                        'id' => 'prod_1',
                        'name' => 'All New Avanza 1.5 G CVT',
                        'price' => 276700000,
                        'price_label' => 'Mulai Rp 276,7 Juta',
                        'badge' => 'Promo DP Ringan',
                        'image_path' => null,
                        'specs' => ['Mesin 1.5L Dual VVT-i', 'Transmisi CVT Halus', '7 Penumpang Nyaman', 'Garansi Resmi 3 Tahun'],
                        'wa_message' => 'Halo Pak Budi, saya tertarik dengan unit All New Avanza 1.5 G CVT.',
                    ],
                    [
                        'id' => 'prod_2',
                        'name' => 'Innova Zenix Hybrid 2.0 V',
                        'price' => 541750000,
                        'price_label' => 'Mulai Rp 541,7 Juta',
                        'badge' => 'Terlaris',
                        'image_path' => null,
                        'specs' => ['Hybrid Gen-5 Irit BBM', 'Panoramic Retractable Roof', 'Toyota Safety Sense 3.0', 'Captain Seat'],
                        'wa_message' => 'Halo Pak Budi, saya ingin info kredit Innova Zenix Hybrid 2.0 V.',
                    ],
                    [
                        'id' => 'prod_3',
                        'name' => 'Raize 1.0T GR Sport CVT',
                        'price' => 287200000,
                        'price_label' => 'Mulai Rp 287,2 Juta',
                        'badge' => 'Ready Stock',
                        'image_path' => null,
                        'specs' => ['1.0L Turbo Responsif', 'Two-Tone Roof Sporty', 'Paddle Shift & Cruise Control', 'Free Jasa Servis'],
                        'wa_message' => 'Halo Pak Budi, apakah Raize 1.0T GR Sport ready stock?',
                    ],
                ],
                'calculator' => [
                    'enabled' => true,
                    'default_dp_percent' => 20,
                    'default_interest_rate' => 5.5,
                    'tenor_options' => [12, 24, 36, 48, 60],
                ],
                'lead_form' => [
                    'enabled' => true,
                    'heading' => 'Minta Simulasi & Penawaran Terbaik',
                ],
            ],

            PageType::EVENT_INVITATION => [
                'schema_version' => 1,
                'appearance' => [
                    'accent_color' => $defaultAccent,
                    'font_preset' => 'editorial_serif',
                ],
                'cover' => [
                    'title' => 'The Wedding of',
                    'couple_short_name' => 'Romeo & Juliet',
                    'event_date_iso' => now()->addMonths(4)->setTime(9, 0)->toIso8601String(),
                    'cover_image_path' => null,
                    'opening_quote' => 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup dari jenismu sendiri, supaya kamu merasa tenteram kepadanya.',
                ],
                'couple' => [
                    [
                        'role' => 'Mempelai Pria',
                        'full_name' => 'Romeo Pratama, S.Kom.',
                        'parents_info' => 'Putra pertama dari Bapak Hendra Wijaya & Ibu Sari Dewi',
                        'photo_path' => null,
                        'instagram' => '@romeopratama',
                    ],
                    [
                        'role' => 'Mempelai Wanita',
                        'full_name' => 'Juliet Kartika, S.E.',
                        'parents_info' => 'Putri kedua dari Bapak Darmawan Putra & Ibu Lestari',
                        'photo_path' => null,
                        'instagram' => '@julietkartika',
                    ],
                ],
                'events' => [
                    [
                        'name' => 'Akad Nikah',
                        'date_label' => 'Minggu, 14 Februari 2027',
                        'time_label' => '08:00 – 10:00 WIB',
                        'venue_name' => 'Masjid Agung Al-Azhar',
                        'address' => 'Jl. Sisingamangaraja No. 1, Kebayoran Baru, Jakarta Selatan',
                        'maps_url' => 'https://maps.google.com/?q=-6.2355,106.7991',
                    ],
                    [
                        'name' => 'Resepsi Pernikahan',
                        'date_label' => 'Minggu, 14 Februari 2027',
                        'time_label' => '11:00 – 14:00 WIB',
                        'venue_name' => 'Aula Buya Hamka',
                        'address' => 'Jl. Sisingamangaraja No. 1, Kebayoran Baru, Jakarta Selatan',
                        'maps_url' => 'https://maps.google.com/?q=-6.2355,106.7991',
                    ],
                ],
                'gallery' => [
                    'photos' => [],
                    'youtube_video_id' => null,
                ],
                'audio' => [
                    'enabled' => true,
                    'preset_track' => 'romantic-piano-01',
                ],
                'digital_gift' => [
                    'enabled' => true,
                    'note' => 'Doa restu Bapak/Ibu/Saudara/i merupakan karunia terindah bagi kami. Apabila berkenan memberikan tanda kasih, dapat disalurkan melalui rekening berikut.',
                    'accounts' => [
                        ['bank_name' => 'BCA', 'account_number' => '1234567890', 'account_holder' => 'Romeo Pratama'],
                        ['bank_name' => 'Mandiri', 'account_number' => '1310009876543', 'account_holder' => 'Juliet Kartika'],
                    ],
                    'qris_image_path' => null,
                ],
                'rsvp' => [
                    'enabled' => true,
                    'show_public_wishes' => true,
                ],
            ],

            PageType::LINKS_HUB => [
                'schema_version' => 1,
                'appearance' => [
                    'accent_color' => $defaultAccent,
                    'font_preset' => 'modern_sans',
                ],
                'profile' => [
                    'logo_path' => null,
                    'display_name' => 'Masjid Al-Ikhlas Bintaro',
                    'bio' => 'Pusat ibadah, kajian rutin, pendidikan Al-Qur’an, dan pemberdayaan umat di Bintaro Sektor 5.',
                    'address' => 'Jl. Bintaro Utama Sektor 5, Tangerang Selatan',
                    'operating_hours' => 'Buka setiap hari 04:00 – 22:00 WIB',
                    'whatsapp' => '6281398765432',
                ],
                'links' => [
                    ['label' => 'Lokasi Google Maps Masjid', 'url' => 'https://maps.google.com/?q=Masjid+Al+Ikhlas+Bintaro', 'icon' => 'map-pin', 'highlight' => false],
                    ['label' => 'Hubungi Sekretariat DKM via WhatsApp', 'url' => 'https://wa.me/6281398765432', 'icon' => 'whatsapp', 'highlight' => true],
                    ['label' => 'Kanal YouTube Kajian Live', 'url' => 'https://youtube.com', 'icon' => 'youtube', 'highlight' => false],
                    ['label' => 'Instagram Resmi DKM', 'url' => 'https://instagram.com', 'icon' => 'instagram', 'highlight' => false],
                ],
                'modules' => [
                    'organization' => [
                        'enabled' => true,
                        'announcement' => 'Pendaftaran TPA Semester Baru & Tabungan Qurban telah dibuka di Sekretariat DKM.',
                        'schedules' => [
                            ['day' => 'Sabtu Ba’da Subuh', 'title' => 'Kajian Tafsir Al-Qur’an', 'speaker' => 'Ust. Ahmad Fauzi, Lc.', 'location' => 'Ruang Utama'],
                            ['day' => 'Ahad 09:00 WIB', 'title' => 'Kajian Fiqih Muamalah', 'speaker' => 'Ust. Muhammad Ridwan', 'location' => 'Aula Lantai 2'],
                            ['day' => 'Rabu Ba’da Maghrib', 'title' => 'Tahsin & Tadabbur Dewasa', 'speaker' => 'Ust. Hasan Basri', 'location' => 'Ruang Utama'],
                        ],
                        'donation' => [
                            'enabled' => true,
                            'label' => 'Infaq Operasional & Program Sosial Masjid',
                            'accounts' => [
                                ['bank_name' => 'BSI', 'account_number' => '7001234567', 'account_holder' => 'DKM Masjid Al-Ikhlas'],
                            ],
                            'qris_image_path' => null,
                        ],
                    ],
                    'umkm' => [
                        'enabled' => false,
                        'mini_catalog' => [
                            ['name' => 'Paket Kue Kering Lebaran', 'price_label' => 'Rp 145.000', 'image_path' => null, 'wa_message' => 'Halo, saya mau pesan Paket Kue Kering.'],
                        ],
                        'testimonials' => [
                            ['name' => 'Ibu Ratna, Bintaro', 'quote' => 'Rasanya selalu konsisten dan pengirimannya rapi sekali.'],
                        ],
                    ],
                ],
            ],

            PageType::DIGITAL_MENU => [
                'schema_version' => 1,
                'appearance' => [
                    'accent_color' => $defaultAccent,
                    'font_preset' => 'warm_display',
                ],
                'outlet' => [
                    'logo_path' => null,
                    'name' => 'Kopi Senja & Roti Bakar',
                    'description' => 'Kopi susu gula aren racikan harian dengan biji arabika Nusantara & roti panggang hangat.',
                    'address' => 'Jl. Kemang Timur No. 22, Jakarta Selatan',
                    'operating_hours' => 'Setiap Hari • 09:00 – 22:00 WIB',
                    'whatsapp_cashier' => '6281911223344',
                    'service_modes' => ['Dine-In', 'Takeaway', 'Delivery Lokal'],
                ],
                'categories' => [
                    [
                        'id' => 'cat_kopi',
                        'name' => 'Kopi Signature',
                        'items' => [
                            [
                                'id' => 'item_1',
                                'name' => 'Es Kopi Susu Senja',
                                'description' => 'Double espresso arabika Gayo, susu segar creamy, dan gula aren organik.',
                                'price' => 24000,
                                'image_path' => null,
                                'badge' => 'Best Seller',
                                'is_available' => true,
                            ],
                            [
                                'id' => 'item_2',
                                'name' => 'Salted Caramel Latte',
                                'description' => 'Espresso house blend dengan saus karamel gurih buatan dapur sendiri.',
                                'price' => 29000,
                                'image_path' => null,
                                'badge' => 'Baru',
                                'is_available' => true,
                            ],
                        ],
                    ],
                    [
                        'id' => 'cat_roti',
                        'name' => 'Roti Bakar & Camilan',
                        'items' => [
                            [
                                'id' => 'item_3',
                                'name' => 'Roti Bakar Kaya Butter',
                                'description' => 'Roti shokupan tebal panggang mentega dengan selai srikaya pandan.',
                                'price' => 22000,
                                'image_path' => null,
                                'badge' => 'Favorit',
                                'is_available' => true,
                            ],
                            [
                                'id' => 'item_4',
                                'name' => 'Pisang Goreng Wijen Keju',
                                'description' => 'Pisang kepok manis balut tepung renyah wijen dengan taburan keju parut.',
                                'price' => 25000,
                                'image_path' => null,
                                'badge' => '',
                                'is_available' => true,
                            ],
                        ],
                    ],
                ],
                'cart' => [
                    'enabled' => true,
                    'ask_table_number' => true,
                    'wa_header_template' => 'Halo Kopi Senja, saya ingin memesan:',
                ],
            ],

            PageType::FREELANCER_CV => [
                'schema_version' => 1,
                'appearance' => [
                    'accent_color' => $defaultAccent,
                    'font_preset' => 'studio_mono',
                ],
                'profile' => [
                    'avatar_path' => null,
                    'full_name' => 'Rina Kusuma',
                    'headline' => 'Brand & UI/UX Product Designer',
                    'availability_status' => 'Open for Projects',
                    'location' => 'Bandung, Indonesia (Remote)',
                    'bio' => 'Membantu UMKM, agensi, dan startup membangun identitas visual dan antarmuka produk yang bersih, cepat dipahami, dan fokus pada konversi.',
                    'whatsapp' => '6285612345678',
                    'email' => 'rina.kusuma@slira.id',
                    'cv_pdf_path' => null,
                    'cv_external_url' => null,
                ],
                'skills' => ['Figma', 'Design System', 'Brand Identity', 'UI Prototyping', 'Tailwind CSS', 'UX Research'],
                'experiences' => [
                    [
                        'period' => '2024 – Sekarang',
                        'role' => 'Independent Product Designer',
                        'company' => 'Rina Studio (Freelance)',
                        'summary' => 'Menangani 18+ proyek redesign SaaS, landing page UMKM, dan aplikasi kasir lokal.',
                    ],
                    [
                        'period' => '2021 – 2024',
                        'role' => 'Senior UI/UX Designer',
                        'company' => 'PT Kreasi Digital Nusantara',
                        'summary' => 'Memimpin sistem desain untuk 4 produk web & mobile dengan 120 ribu pengguna aktif.',
                    ],
                ],
                'services' => [
                    ['name' => 'Landing Page UI Design', 'rate_label' => 'Mulai Rp 2.500.000', 'turnaround' => '5 hari kerja'],
                    ['name' => 'Full Brand Identity Kit', 'rate_label' => 'Mulai Rp 4.500.000', 'turnaround' => '10 hari kerja'],
                    ['name' => 'UX Audit & Redesign Sprint', 'rate_label' => 'Mulai Rp 3.200.000', 'turnaround' => '7 hari kerja'],
                ],
                'portfolio' => [
                    [
                        'title' => 'Redesign Aplikasi Kasir WarungKita',
                        'summary' => 'Menyederhanakan alur input pesanan hingga 40% lebih cepat untuk kasir layar kecil.',
                        'image_path' => null,
                        'project_url' => 'https://behance.net',
                    ],
                    [
                        'title' => 'Identitas Visual & Kemasan Kopi Hutan',
                        'summary' => 'Rebranding menyeluruh lini kopi kemasan UMKM yang masuk ke 35 gerai ritel modern.',
                        'image_path' => null,
                        'project_url' => 'https://dribbble.com',
                    ],
                ],
            ],

            PageType::PROMO_LANDING => [
                'schema_version' => 1,
                'appearance' => [
                    'accent_color' => $defaultAccent,
                    'font_preset' => 'bold_commerce',
                ],
                'hero' => [
                    'badge' => 'PROMO HARI INI • HEMAT 40%',
                    'headline' => 'Kulit Cerah Merata dalam 14 Hari Tanpa Rasa Lengket',
                    'subheadline' => 'Serum Niacinamide 10% + Tranexamic Acid terdaftar resmi BPOM, aman untuk kulit sensitif & iklim tropis Indonesia.',
                    'hero_image_path' => null,
                    'countdown_mode' => 'evergreen_minutes',
                    'countdown_value' => 180,
                    'cta_label' => 'Ambil Promo Sekarang',
                ],
                'benefits' => [
                    ['title' => 'Tekstur Cepat Meresap', 'description' => 'Formula water-based ringan, nyaman dipakai sebelum sunscreen maupun riasan harian.'],
                    ['title' => 'Terdaftar Resmi BPOM', 'description' => 'Bebas alkohol keras, paraben, dan pewangi sintetis — teruji dermatologis.'],
                    ['title' => 'Garansi Uang Kembali', 'description' => 'Pengiriman cepat COD/Transfer dengan jaminan produk asli tersegel pabrik.'],
                ],
                'before_after' => [
                    'enabled' => true,
                    'before_label' => 'Kusam, warna kulit tidak rata & noda bekas jerawat membandel',
                    'after_label' => 'Tampak lebih cerah sehat, lembap, dan tekstur wajah terasa lebih halus',
                    'image_path' => null,
                ],
                'packages' => [
                    ['id' => 'pkg_1', 'name' => 'Paket Coba 1 Botol (30 ml)', 'original_price' => 165000, 'promo_price' => 99000, 'highlight' => false],
                    ['id' => 'pkg_2', 'name' => 'Paket Hemat 2 Botol + Gratis Ongkir', 'original_price' => 330000, 'promo_price' => 179000, 'highlight' => true],
                    ['id' => 'pkg_3', 'name' => 'Paket Glowing 3 Botol + Mini Facial Wash', 'original_price' => 495000, 'promo_price' => 249000, 'highlight' => false],
                ],
                'testimonials' => [
                    ['name' => 'Dina P., Surabaya', 'quote' => 'Pemakaian minggu kedua noda bekas jerawat di pipi jauh memudar dan tidak bikin berminyak.'],
                    ['name' => 'Siti A., Bekasi', 'quote' => 'Sudah botol ketiga! Cepat meresap bahkan saat dipakai siang hari.'],
                ],
                'faqs' => [
                    ['question' => 'Apakah produk ini sudah terdaftar BPOM?', 'answer' => 'Ya, terdaftar resmi di BPOM RI dan diproduksi di fasilitas bersertifikat CPKB & Halal.'],
                    ['question' => 'Apakah bisa bayar di tempat (COD)?', 'answer' => 'Bisa, kami melayani pembayaran transfer bank, QRIS, e-wallet, maupun COD ke seluruh Indonesia.'],
                    ['question' => 'Apakah aman untuk ibu hamil dan kulit sensitif?', 'answer' => 'Diformulasikan tanpa retinol, alkohol keras, maupun parfum buatan sehingga lembut untuk kulit sensitif.'],
                ],
                'order_form' => [
                    'whatsapp' => '6287712345678',
                    'save_to_leads' => true,
                    'redirect_to_wa' => true,
                ],
            ],
        };
    }
}
