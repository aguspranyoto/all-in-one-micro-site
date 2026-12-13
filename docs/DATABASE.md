# Database Schema & JSON Contracts — slira.id

> **Engine:** MySQL 8.0+ / MariaDB 10.6+ (InnoDB)  
> **Charset & Collation:** `utf8mb4` / `utf8mb4_unicode_ci` (wajib mendukung emoji pada bio, ucapan RSVP, dan nama menu)  
> **Konvensi Laravel:** Migrasi menggunakan tipe eksplisit, foreign key terindeks, dan Eloquent `casts()` method pada Model.

---

## 1. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ pages : "owns"
    users ||--o{ transactions : "makes"
    users ||--o{ page_media : "uploads"
    pages ||--o{ page_analytics : "tracks daily"
    pages ||--o{ page_submissions : "receives"
    pages ||--o{ page_media : "uses"
    pages ||--o{ transactions : "paid by"

    users {
        bigint id PK
        string name
        string email UK
        string google_id UK
        string role
        int reseller_credits
        boolean is_suspended
    }

    pages {
        bigint id PK
        bigint user_id FK
        string slug UK
        string type
        string theme
        string plan_tier
        json payload
        boolean is_active
        boolean is_indexable
        timestamp expires_at
    }

    page_analytics {
        bigint id PK
        bigint page_id FK
        date date
        int views_count
        int wa_clicks_count
    }

    page_submissions {
        bigint id PK
        bigint page_id FK
        string submission_type
        string sender_name
        boolean is_approved
    }

    page_media {
        bigint id PK
        bigint user_id FK
        bigint page_id FK
        string disk_path UK
        int size_bytes
    }

    transactions {
        bigint id PK
        bigint user_id FK
        bigint page_id FK
        string plan_type
        bigint amount
        string payment_status
        string payment_gateway_ref UK
    }
```

---

## 2. Spesifikasi Tabel Aplikasi (MySQL)

### 2.1 Tabel `users`
Menyimpan akun pengguna standar, reseller/agency, dan admin.

| Kolom | Tipe MySQL | Nullable | Default | Keterangan & Constraint |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | AUTO_INCREMENT | Primary Key |
| `name` | `VARCHAR(120)` | No | — | Nama lengkap pengguna |
| `email` | `VARCHAR(191)` | No | — | **UNIQUE** (`users_email_unique`) |
| `email_verified_at` | `TIMESTAMP` | Yes | `NULL` | Terisi otomatis saat login Google atau verifikasi email |
| `google_id` | `VARCHAR(64)` | Yes | `NULL` | **UNIQUE** (`users_google_id_unique`), ID sub Google OAuth |
| `avatar` | `VARCHAR(255)` | Yes | `NULL` | Path storage WebP lokal atau URL foto profil Google |
| `password` | `VARCHAR(255)` | Yes | `NULL` | Bcrypt/Argon2 hash; `NULL` diizinkan untuk akun Google-only |
| `role` | `VARCHAR(20)` | No | `'user'` | Nilai valid (`UserRole` enum): `user`, `reseller`, `admin` |
| `reseller_credits` | `INT UNSIGNED` | No | `0` | Sisa kuota kredit pembuatan halaman untuk role `reseller` |
| `is_suspended` | `TINYINT(1)` | No | `0` | Memblokir akses login & pengelolaan akun pelanggar |
| `remember_token` | `VARCHAR(100)` | Yes | `NULL` | Token remember-me Breeze |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | Timestamp pembaruan |

**Indexes:**
* `PRIMARY (id)`
* `UNIQUE (email)`
* `UNIQUE (google_id)`
* `INDEX users_role_suspended_idx (role, is_suspended)` — mempercepat filter di panel admin.

---

### 2.2 Tabel `pages`
Tabel inti penyimpan seluruh micro-site publik (`slira.id/{slug}`).

| Kolom | Tipe MySQL | Nullable | Default | Keterangan & Constraint |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | AUTO_INCREMENT | Primary Key |
| `user_id` | `BIGINT UNSIGNED` | No | — | **FK** → `users.id` (`ON DELETE CASCADE`) |
| `slug` | `VARCHAR(100)` | No | — | **UNIQUE** (`pages_slug_unique`), huruf kecil/angka/tanda hubung |
| `type` | `VARCHAR(32)` | No | — | Nilai valid (`PageType` enum): `sales_portfolio`, `event_invitation`, `links_hub`, `digital_menu`, `freelancer_cv`, `promo_landing` |
| `theme` | `VARCHAR(64)` | No | — | Nama file Blade template tanpa `.blade.php` (terdaftar di `config/templates.php`) |
| `plan_tier` | `VARCHAR(32)` | No | `'free'` | `free`, `pay_per_event`, `pro_monthly`, `pro_yearly`, `reseller_credit` |
| `title` | `VARCHAR(160)` | No | — | Judul utama halaman & tag `<title>` / `og:title` |
| `meta_description` | `VARCHAR(320)` | Yes | `NULL` | Deskripsi untuk SEO & preview WhatsApp (`og:description`) |
| `og_image` | `VARCHAR(255)` | Yes | `NULL` | Path relatif di disk `public` (format WebP, rasio 1200×630 ideal) |
| `payload` | `JSON` | No | — | Seluruh konten dinamis, tema warna, daftar produk/link/acara (lihat Bagian 4) |
| `is_active` | `TINYINT(1)` | No | `1` | Toggle publikasi oleh pemilik halaman |
| `is_indexable` | `TINYINT(1)` | No | `1` | `1` = `index, follow` & masuk `sitemap.xml`; `0` = `noindex, nofollow` (berguna untuk undangan privat) |
| `is_suspended` | `TINYINT(1)` | No | `0` | Takedown paksa oleh admin jika melanggar aturan |
| `expires_at` | `TIMESTAMP` | Yes | `NULL` | `NULL` = aktif selamanya (paket `free`); terisi untuk paket berbayar/berjangka |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | Timestamp pembaruan |
| `deleted_at` | `TIMESTAMP` | Yes | `NULL` | Soft delete untuk pemulihan darurat & integritas audit |

**Indexes (Pencegahan Slow Query):**
* `PRIMARY (id)`
* `UNIQUE (slug)` — lookup O(1) pada rute wildcard `GET /{slug}`.
* `INDEX pages_user_active_updated_idx (user_id, is_active, updated_at)` — daftar halaman di dashboard user.
* `INDEX pages_sitemap_idx (is_active, is_suspended, is_indexable, expires_at)` — query efisien untuk `php artisan sitemap:generate` & cron cek halaman kedaluwarsa.
* `INDEX pages_type_active_idx (type, is_active, created_at)` — filter tipe halaman pada panel admin.

---

### 2.3 Tabel `page_analytics`
Menyimpan agregasi statistik harian per halaman agar jumlah baris tetap sangat kecil meski trafik tinggi.

| Kolom | Tipe MySQL | Nullable | Default | Keterangan & Constraint |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | AUTO_INCREMENT | Primary Key |
| `page_id` | `BIGINT UNSIGNED` | No | — | **FK** → `pages.id` (`ON DELETE CASCADE`) |
| `date` | `DATE` | No | — | Tanggal agregasi (zona waktu `Asia/Jakarta`) |
| `views_count` | `INT UNSIGNED` | No | `0` | Jumlah kunjungan halaman pada tanggal tersebut |
| `wa_clicks_count` | `INT UNSIGNED` | No | `0` | Jumlah klik tombol WhatsApp / order WA pada tanggal tersebut |

**Indexes & Pola Penulisan Atomik:**
* `PRIMARY (id)`
* `UNIQUE page_analytics_page_date_unique (page_id, date)` — mencegah duplikasi baris harian sekaligus menjadi covering index untuk rentang grafik 7/30/90 hari.
* Penulisan wajib memakai **atomic upsert** (`INSERT INTO page_analytics ... ON DUPLICATE KEY UPDATE views_count = views_count + 1`) melalui `DB::statement` / `PageAnalytic::upsert` agar bebas *race condition*.

---

### 2.4 Tabel `transactions`
Menyimpan riwayat pembayaran paket *Pay-Per-Event*, langganan Pro, dan pembelian kredit Reseller.

| Kolom | Tipe MySQL | Nullable | Default | Keterangan & Constraint |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | AUTO_INCREMENT | Primary Key |
| `user_id` | `BIGINT UNSIGNED` | No | — | **FK** → `users.id` (`ON DELETE RESTRICT`) |
| `page_id` | `BIGINT UNSIGNED` | Yes | `NULL` | **FK** → `pages.id` (`ON DELETE SET NULL`), `NULL` untuk pembelian kredit reseller |
| `plan_type` | `VARCHAR(40)` | No | — | Contoh: `pay_per_event_6m`, `pay_per_event_12m`, `pro_monthly`, `pro_yearly`, `reseller_10`, `reseller_25` |
| `amount` | `BIGINT UNSIGNED` | No | — | Nominal dalam Rupiah penuh (IDR, tanpa koma desimal, mis. `49000`) |
| `payment_status` | `VARCHAR(20)` | No | `'pending'` | `pending`, `paid`, `expired`, `failed`, `refunded` |
| `payment_gateway` | `VARCHAR(32)` | No | `'midtrans'` | Nama provider (`midtrans`, `xendit`, `mayar`, `manual_admin`) |
| `payment_gateway_ref` | `VARCHAR(120)` | Yes | `NULL` | **UNIQUE** (`transactions_gateway_ref_unique`), Order ID / External ID unik untuk idempotensi webhook |
| `paid_at` | `TIMESTAMP` | Yes | `NULL` | Waktu konfirmasi lunas dari webhook |
| `meta` | `JSON` | Yes | `NULL` | Ringkasan payload webhook terverifikasi (metode bayar, channel, bank/QRIS — tanpa data kartu sensitif) |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | Timestamp pembaruan |

**Indexes:**
* `PRIMARY (id)`
* `UNIQUE (payment_gateway_ref)` — menjamin webhook yang dikirim ulang tidak pernah memproses pembayaran dua kali (*idempotent*).
* `INDEX transactions_user_status_created_idx (user_id, payment_status, created_at)` — riwayat billing user.
* `INDEX transactions_status_paid_idx (payment_status, paid_at)` — laporan pendapatan di panel admin.

---

### 2.5 Tabel `page_submissions`
Menampung interaksi pengunjung publik (RSVP & ucapan undangan, Request Penawaran sales, Order Cepat promo) secara terpisah dari kolom `pages.payload` agar bebas *write contention* dan mudah dimoderasi.

| Kolom | Tipe MySQL | Nullable | Default | Keterangan & Constraint |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | AUTO_INCREMENT | Primary Key |
| `page_id` | `BIGINT UNSIGNED` | No | — | **FK** → `pages.id` (`ON DELETE CASCADE`) |
| `submission_type` | `VARCHAR(32)` | No | — | `rsvp_wish`, `lead_inquiry`, `quick_order` |
| `sender_name` | `VARCHAR(100)` | No | — | Nama pengirim / tamu / calon pembeli |
| `sender_contact` | `VARCHAR(60)` | Yes | `NULL` | Nomor WhatsApp / email (opsional pada RSVP, wajib pada lead/order) |
| `attendance_status` | `VARCHAR(20)` | Yes | `NULL` | Khusus `rsvp_wish`: `hadir`, `tidak_hadir`, `ragu` |
| `guest_count` | `TINYINT UNSIGNED` | Yes | `NULL` | Khusus `rsvp_wish`: jumlah tamu (1–10) |
| `message` | `TEXT` | Yes | `NULL` | Ucapan doa / detail permintaan penawaran / catatan pesanan (maks. 500 karakter) |
| `meta` | `JSON` | Yes | `NULL` | Data kontekstual tambahan (mis. unit yang diminati, varian & qty order, alamat singkat) |
| `ip_hash` | `CHAR(64)` | Yes | `NULL` | Hash SHA-256 `(IP + APP_KEY)` untuk deteksi spam tanpa menyimpan IP mentah |
| `is_approved` | `TINYINT(1)` | No | `1` | Moderasi tampil/sembunyi untuk ucapan publik |
| `created_at` | `TIMESTAMP` | Yes | `NULL` | Timestamp masuk |
| `updated_at` | `TIMESTAMP` | Yes | `NULL` | Timestamp pembaruan |

**Indexes:**
* `PRIMARY (id)`
* `INDEX submissions_page_type_approved_created_idx (page_id, submission_type, is_approved, created_at)` — query daftar ucapan terbaru di halaman undangan & tabel leads di dashboard.
* `INDEX submissions_page_ip_created_idx (page_id, ip_hash, created_at)` — pencegahan duplikasi/spam beruntun per halaman.

---

### 2.6 Tabel `page_media`
Melacak seluruh file gambar WebP dan PDF CV milik user agar kuota storage terkontrol dan file yang tidak lagi dipakai dapat dibersihkan otomatis dari disk Hostinger.

| Kolom | Tipe MySQL | Nullable | Default | Keterangan & Constraint |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | No | AUTO_INCREMENT | Primary Key |
| `user_id` | `BIGINT UNSIGNED` | No | — | **FK** → `users.id` (`ON DELETE CASCADE`) |
| `page_id` | `BIGINT UNSIGNED` | Yes | `NULL` | **FK** → `pages.id` (`ON DELETE SET NULL`) |
| `disk_path` | `VARCHAR(255)` | No | — | **UNIQUE**, path relatif pada disk `public` (contoh: `pages/12/a1b2c3.webp`) |
| `mime_type` | `VARCHAR(64)` | No | — | `image/webp` atau `application/pdf` |
| `size_bytes` | `INT UNSIGNED` | No | — | Ukuran akhir file setelah kompresi (≤ 256.000 byte untuk WebP) |
| `created_at` | `TIMESTAMP` | No | CURRENT_TIMESTAMP | Waktu unggah |

**Indexes:**
* `PRIMARY (id)`
* `UNIQUE (disk_path)`
* `INDEX page_media_user_page_idx (user_id, page_id)`

---

## 3. Tabel Sistem Laravel Wajib (Shared Hosting)

Migrasi bawaan Laravel tetap dipertahankan karena produksi menggunakan driver database penuh:
* `password_reset_tokens` (`email` PK, `token`, `created_at`) — reset password Breeze.
* `sessions` (`id` PK, `user_id` indexed, `ip_address`, `user_agent`, `payload`, `last_activity` indexed) — `SESSION_DRIVER=database`.
* `cache` & `cache_locks` — `CACHE_STORE=database`.
* `jobs`, `job_batches`, `failed_jobs` — `QUEUE_CONNECTION=database`.

---

## 4. Kontrak Struktur Baku Kolom JSON (`pages.payload`)

Seluruh nilai `pages.payload` **wajib** memiliki kunci tingkat atas yang konsisten:
* `schema_version` (`int`, saat ini `1`) — memudahkan migrasi skema di masa depan tanpa merusak halaman lama.
* `appearance` (`object`) — kustomisasi warna aksen terbatasi (`accent_color` format hex `#RRGGBB`, `font_preset` dari daftar putih) agar desain template tetap terjaga.
* `settings` (`object`) — pengaturan perilaku halaman (mis. `whatsapp_number` format internasional `628...`, `show_watermark` ditentukan server dari `plan_tier`).
* Blok konten spesifik per `PageType` di bawah ini. Seluruh URL divalidasi oleh `SafeExternalUrl` dan seluruh teks di-escape otomatis saat dirender oleh Blade (`{{ }}`).

### 4.1 Kontrak `sales_portfolio`
```json
{
  "schema_version": 1,
  "appearance": {
    "accent_color": "#0F4C81",
    "font_preset": "modern_sans"
  },
  "profile": {
    "avatar_path": "pages/1/avatar.webp",
    "full_name": "Budi Santoso",
    "job_title": "Senior Sales Executive",
    "company": "Auto2000 Jakarta Selatan",
    "location": "Jakarta Selatan & Sekitarnya",
    "bio": "Konsultasi pembelian unit baru cash & kredit dengan proses cepat dan transparan.",
    "is_verified_display": true,
    "whatsapp": "6281234567890",
    "email": "budi.santoso@example.com",
    "default_wa_message": "Halo Pak Budi, saya tertarik konsultasi pembelian unit.",
    "social_links": [
      { "platform": "instagram", "url": "https://instagram.com/buditoyota" }
    ]
  },
  "products": [
    {
      "id": "prod_1",
      "name": "All New Avanza 1.5 G CVT",
      "price": 276700000,
      "price_label": "Mulai Rp 276,7 Juta",
      "badge": "Promo DP Ringan",
      "image_path": "pages/1/avanza.webp",
      "specs": ["Mesin 1.5L Dual VVT-i", "Transmisi CVT", "7 Penumpang", "Garansi 3 Tahun"],
      "wa_message": "Halo Pak Budi, saya tertarik dengan unit All New Avanza 1.5 G CVT."
    }
  ],
  "calculator": {
    "enabled": true,
    "default_dp_percent": 20,
    "default_interest_rate": 5.5,
    "tenor_options": [12, 24, 36, 48, 60]
  },
  "lead_form": {
    "enabled": true,
    "heading": "Minta Simulasi & Penawaran Terbaik"
  }
}
```

### 4.2 Kontrak `event_invitation`
```json
{
  "schema_version": 1,
  "appearance": {
    "accent_color": "#1E5631",
    "font_preset": "editorial_serif"
  },
  "cover": {
    "title": "The Wedding of",
    "couple_short_name": "Romeo & Juliet",
    "event_date_iso": "2027-02-14T09:00:00+07:00",
    "cover_image_path": "pages/2/cover.webp",
    "opening_quote": "Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup..."
  },
  "couple": [
    {
      "role": "Mempelai Pria",
      "full_name": "Romeo Pratama, S.Kom.",
      "parents_info": "Putra pertama dari Bapak Hendra & Ibu Sari",
      "photo_path": "pages/2/groom.webp",
      "instagram": "@romeopratama"
    },
    {
      "role": "Mempelai Wanita",
      "full_name": "Juliet Kartika, S.E.",
      "parents_info": "Putri kedua dari Bapak Darmawan & Ibu Lestari",
      "photo_path": "pages/2/bride.webp",
      "instagram": "@julietkartika"
    }
  ],
  "events": [
    {
      "name": "Akad Nikah",
      "date_label": "Minggu, 14 Februari 2027",
      "time_label": "08:00 – 10:00 WIB",
      "venue_name": "Masjid Agung Al-Azhar",
      "address": "Jl. Sisingamangaraja No.1, Kebayoran Baru, Jakarta Selatan",
      "maps_url": "https://maps.google.com/?q=-6.2355,106.7991"
    },
    {
      "name": "Resepsi Pernikahan",
      "date_label": "Minggu, 14 Februari 2027",
      "time_label": "11:00 – 14:00 WIB",
      "venue_name": "Aula Buya Hamka",
      "address": "Jl. Sisingamangaraja No.1, Jakarta Selatan",
      "maps_url": "https://maps.google.com/?q=-6.2355,106.7991"
    }
  ],
  "gallery": {
    "photos": ["pages/2/gal-1.webp", "pages/2/gal-2.webp"],
    "youtube_video_id": null
  },
  "audio": {
    "enabled": true,
    "preset_track": "romantic-piano-01"
  },
  "digital_gift": {
    "enabled": true,
    "note": "Doa restu Anda merupakan karunia terindah bagi kami.",
    "accounts": [
      { "bank_name": "BCA", "account_number": "1234567890", "account_holder": "Romeo Pratama" }
    ],
    "qris_image_path": "pages/2/qris.webp"
  },
  "rsvp": {
    "enabled": true,
    "show_public_wishes": true
  }
}
```

### 4.3 Kontrak `links_hub`
```json
{
  "schema_version": 1,
  "appearance": {
    "accent_color": "#0D9488",
    "font_preset": "modern_sans"
  },
  "profile": {
    "logo_path": "pages/3/logo.webp",
    "display_name": "Masjid Al-Ikhlas Bintaro",
    "bio": "Pusat ibadah, kajian rutin, dan pemberdayaan umat di Bintaro Sektor 5.",
    "address": "Jl. Bintaro Utama Sektor 5, Tangerang Selatan",
    "operating_hours": "Buka setiap hari 04:00 – 22:00 WIB",
    "whatsapp": "6281398765432"
  },
  "links": [
    { "label": "Lokasi Google Maps", "url": "https://maps.google.com/?q=Masjid+Al+Ikhlas", "icon": "map-pin", "highlight": false },
    { "label": "Hubungi Pengurus via WhatsApp", "url": "https://wa.me/6281398765432", "icon": "whatsapp", "highlight": true }
  ],
  "modules": {
    "organization": {
      "enabled": true,
      "announcement": "Pendaftaran Qurban 1448H telah dibuka hingga 10 Dzulhijjah.",
      "schedules": [
        { "day": "Sabtu Ba'da Subuh", "title": "Kajian Tafsir Al-Qur'an", "speaker": "Ust. Ahmad Fauzi", "location": "Ruang Utama" }
      ],
      "donation": {
        "enabled": true,
        "label": "Infaq Operasional & Pembangunan Masjid",
        "accounts": [
          { "bank_name": "BSI", "account_number": "7001234567", "account_holder": "DKM Masjid Al-Ikhlas" }
        ],
        "qris_image_path": "pages/3/qris-masjid.webp"
      }
    },
    "umkm": {
      "enabled": false,
      "mini_catalog": [],
      "testimonials": []
    }
  }
}
```

### 4.4 Kontrak `digital_menu`
```json
{
  "schema_version": 1,
  "appearance": {
    "accent_color": "#B45309",
    "font_preset": "warm_display"
  },
  "outlet": {
    "logo_path": "pages/4/logo.webp",
    "name": "Kopi Senja & Roti Bakar",
    "description": "Kopi susu gula aren racikan harian & roti panggang hangat.",
    "address": "Jl. Kemang Timur No. 22, Jakarta Selatan",
    "operating_hours": "09:00 – 22:00 WIB",
    "whatsapp_cashier": "6281911223344",
    "service_modes": ["Dine-In", "Takeaway"]
  },
  "categories": [
    {
      "id": "cat_kopi",
      "name": "Kopi Signature",
      "items": [
        {
          "id": "item_1",
          "name": "Es Kopi Susu Senja",
          "description": "Espresso arabika, susu segar, dan gula aren organik.",
          "price": 24000,
          "image_path": "pages/4/kopi-susu.webp",
          "badge": "Best Seller",
          "is_available": true
        }
      ]
    }
  ],
  "cart": {
    "enabled": true,
    "ask_table_number": true,
    "wa_header_template": "Halo Kopi Senja, saya ingin memesan:"
  }
}
```

### 4.5 Kontrak `freelancer_cv`
```json
{
  "schema_version": 1,
  "appearance": {
    "accent_color": "#111827",
    "font_preset": "studio_mono"
  },
  "profile": {
    "avatar_path": "pages/5/avatar.webp",
    "full_name": "Rina Kusuma",
    "headline": "Brand & UI/UX Designer",
    "availability_status": "Open for Projects",
    "location": "Bandung, Indonesia (Remote)",
    "bio": "Membantu UMKM & startup membangun identitas visual dan antarmuka produk yang jelas dan konversi tinggi.",
    "whatsapp": "6285612345678",
    "email": "rina@example.com",
    "cv_pdf_path": "pages/5/cv-rina-kusuma.pdf"
  },
  "skills": ["Figma", "Design System", "Brand Identity", "Tailwind CSS", "Webflow"],
  "experiences": [
    { "period": "2024 – Sekarang", "role": "Independent Product Designer", "company": "Freelance", "summary": "Menangani 18+ proyek redesign SaaS & e-commerce lokal." }
  ],
  "services": [
    { "name": "Landing Page UI Design", "rate_label": "Mulai Rp 2.500.000", "turnaround": "5 hari kerja" }
  ],
  "portfolio": [
    { "title": "Redesign Aplikasi Kasir WarungKita", "summary": "Meningkatkan kecepatan input transaksi 40%.", "image_path": "pages/5/work-1.webp", "project_url": "https://behance.net/example" }
  ]
}
```

### 4.6 Kontrak `promo_landing`
```json
{
  "schema_version": 1,
  "appearance": {
    "accent_color": "#DC2626",
    "font_preset": "bold_commerce"
  },
  "hero": {
    "badge": "DISKON 40% HARI INI",
    "headline": "Kulit Cerah Merata dalam 14 Hari Tanpa Lengket",
    "subheadline": "Serum Niacinamide 10% + Tranexamic Acid terdaftar BPOM, cocok untuk kulit sensitif.",
    "hero_image_path": "pages/6/hero.webp",
    "countdown_mode": "evergreen_minutes",
    "countdown_value": 180,
    "cta_label": "Ambil Promo Sekarang"
  },
  "benefits": [
    { "title": "Cepat Meresap", "description": "Tekstur water-based nyaman dipakai di iklim tropis." }
  ],
  "before_after": {
    "enabled": true,
    "before_label": "Kusam & Noda Bekas Jerawat",
    "after_label": "Lebih Cerah & Tekstur Halus",
    "image_path": "pages/6/before-after.webp"
  },
  "packages": [
    { "id": "pkg_1", "name": "Paket 1 Botol (30 ml)", "original_price": 165000, "promo_price": 99000, "highlight": false },
    { "id": "pkg_2", "name": "Paket Hemat 2 Botol + Gratis Ongkir", "original_price": 330000, "promo_price": 179000, "highlight": true }
  ],
  "testimonials": [
    { "name": "Dina, Surabaya", "quote": "Pemakaian minggu kedua bekas jerawat mulai pudar." }
  ],
  "faqs": [
    { "question": "Apakah sudah terdaftar BPOM?", "answer": "Ya, terdaftar resmi BPOM NA18260100001." }
  ],
  "order_form": {
    "whatsapp": "6287712345678",
    "save_to_leads": true,
    "redirect_to_wa": true
  }
}
```

### 4.7 Kontrak JSON Pendukung (`transactions.meta` & `page_submissions.meta`)
* **`transactions.meta`:** `{ "payment_method": "qris", "channel": "gopay", "gateway_transaction_id": "tx_...", "verified_signature": true }`
* **`page_submissions.meta`:**
  * Untuk `lead_inquiry`: `{ "product_name": "All New Avanza 1.5 G CVT", "estimated_dp": 55340000 }`
  * Untuk `quick_order`: `{ "package_id": "pkg_2", "package_name": "Paket Hemat 2 Botol", "quantity": 1, "city": "Bekasi" }`

---

## 5. Rancangan Database Seeder Awal

Urutan eksekusi pada `database/seeders/DatabaseSeeder.php` (idempoten menggunakan `updateOrCreate` agar aman dijalankan ulang saat development):

1. **`UserSeeder`**:
   * Akun **Admin** default (`admin@slira.id`, role `admin`, password dari `.env` `SEED_ADMIN_PASSWORD` atau random lokal — **tidak pernah** menggunakan password lemah di produksi).
   * Akun **Demo User** (`demo@slira.id`, role `user`) pemilik halaman sampel.
   * Akun **Demo Reseller** (`agency@slira.id`, role `reseller`, `reseller_credits: 10`).
2. **`SamplePagesSeeder`** (menciptakan 6 halaman demo publik representatif untuk `/templates` dan pengujian end-to-end):
   * `budi-toyota` (`sales_portfolio`, theme `executive-auto`, `pro_yearly`)
   * `romeo-juliet` (`event_invitation`, theme `botanical-ivory`, `pay_per_event`, `expires_at: +12 months`)
   * `masjid-al-ikhlas` (`links_hub`, theme `masjid-serenity`, `free`)
   * `kopi-senja` (`digital_menu`, theme `artisan-coffee`, `pro_monthly`)
   * `rina-designer` (`freelancer_cv`, theme `studio-mono`, `free`)
   * `serum-glow` (`promo_landing`, theme `conversion-bold`, `pay_per_event`, `expires_at: +6 months`)
3. **`SampleAnalyticsAndSubmissionsSeeder`** (khusus environment `local` / `testing`):
   * Mengisi data agregat 14 hari terakhir pada `page_analytics` untuk menguji grafik dashboard.
   * Mengisi 5 ucapan RSVP sampel pada `romeo-juliet` dan 3 lead sampel pada `budi-toyota` di `page_submissions`.
