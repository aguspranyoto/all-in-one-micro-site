# Phased Execution Checklist — slira.id

> **Cara Penggunaan:** Kerjakan secara berurutan dari **Fase 1** hingga **Fase 4**. Tandai `- [x]` hanya setelah implementasi **dan** verifikasi (fitur/test berjalan bersih) selesai.  
> **Aturan Pra-Coding:** Pastikan seluruh 6 dokumen perencanaan (`PRD.md`, `ARCHITECTURE.md`, `DATABASE.md`, `SECURITY_SEO.md`, `TASKS.md`, `AGENTS.md`) telah disetujui sebelum mengeksekusi item pertama Fase 1.

---

## Fase 1 — Fondasi Proyek, Database & Autentikasi (Minggu 1)

*Skill aktif: `ponytail`, `superpowers`, `laravel/boost`, `laravel-best-practices`*

### 1.1 Inisialisasi Pure Laravel (Latest Stable) & Toolchain
- [x] Verifikasi runtime lokal menggunakan PHP 8.3/8.4+, Composer terbaru, dan Node.js LTS (hanya untuk build Vite lokal).
- [x] Instal proyek **Laravel versi stabil terbaru** tanpa mengunci versi lama (`composer create-project laravel/laravel .`) dan konfigurasikan `APP_NAME="slira.id"`, `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`.
- [x] Pasang package inti versi stabil terbaru:
  - `composer require laravel/breeze --dev && php artisan breeze:install blade`
  - `composer require laravel/socialite`
  - `composer require intervention/image-laravel`
  - `composer require spatie/laravel-sitemap`
- [x] Konfigurasikan **Tailwind CSS v4+** menggunakan `@tailwindcss/vite` di `vite.config.js` dan `@import "tailwindcss";` di `resources/css/app.css` (hapus sisa `tailwind.config.js` / `postcss.config.js` jika masih ada dari scaffold).
- [x] Verifikasi **Alpine.js v3+** terbundel di `resources/js/app.js` dan jalankan `npm run build` untuk memastikan aset kompilasi bersih tanpa error.
- [x] Konfigurasikan `.env` & `config/` untuk kompatibilitas Hostinger Business: `DB_CONNECTION=mysql` (pada `.env.example`), `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`, dukungan `APP_PUBLIC_PATH` di `bootstrap/app.php`, serta aktifkan `Model::preventLazyLoading(! app()->isProduction())` di `AppServiceProvider`.

### 1.2 Skema Database, Model, Enum & Seeder
- [x] Buat PHP Backed Enums di `app/Enums/`: `UserRole`, `PageType`, `PlanTier`, `PaymentStatus`, `SubmissionType`.
- [x] Buat seluruh file migrasi MySQL sesuai `docs/DATABASE.md` lengkap dengan foreign key dan composite index:
  - Alter `users` (`google_id`, `avatar`, `password` nullable, `role`, `reseller_credits`, `is_suspended`)
  - `pages` (termasuk `payload` JSON, `is_active`, `is_indexable`, `is_suspended`, `expires_at`, `deleted_at`)
  - `page_analytics` (unique `(page_id, date)`)
  - `transactions` (unique `payment_gateway_ref`)
  - `page_submissions`
  - `page_media`
- [x] Buat Eloquent Models (`User`, `Page` implements `Sitemapable`, `PageAnalytic`, `PageSubmission`, `PageMedia`, `Transaction`) menggunakan modern `casts()` method dan relasi lengkap.
- [x] Buat file konfigurasi domain: `config/reserved_slugs.php`, `config/plans.php`, `config/templates.php`, `config/moderation.php`.
- [x] Buat custom validation rules: `NotReservedSlug`, `SafeExternalUrl`, `NoBannedWords`.
- [x] Buat seeder (`UserSeeder`, `SamplePagesSeeder`, `SampleAnalyticsAndSubmissionsSeeder`) dan jalankan `php artisan migrate:fresh --seed`.

### 1.3 Autentikasi Google OAuth + SMTP Fallback & Routing Dasar
- [x] Implementasikan `GoogleAuthController` (`redirect` & `callback`) dengan validasi email terverifikasi Google, penautan akun eksisting yang aman, pengecekan `is_suspended`, dan `$request->session()->regenerate()`.
- [x] Konfigurasikan tampilan tombol **Masuk dengan Google** di halaman Login & Register Breeze serta siapkan konfigurasi mail SMTP Hostinger di `.env.example`.
- [x] Daftarkan middleware `EnsureUserHasRole` (`role`), `EnsureAccountNotSuspended` (`not_suspended`), dan `LiteSpeedCacheHeaders` (`litespeed.public`) di `bootstrap/app.php`.
- [x] Susun kerangka `routes/web.php`, `routes/auth.php`, `routes/admin.php`, dan `routes/console.php` dengan memastikan wildcard `GET /{slug}` berada di **posisi paling bawah** dan ber-regex `^[a-z0-9]+(?:-[a-z0-9]+)*$`.
- [x] Buat Feature Test Fase 1: autentikasi Breeze, callback Google OAuth (mock Socialite), proteksi *reserved slugs*, dan tidak bentroknya rute sistem dengan `/{slug}`.

---

## Fase 2 — Design System & Komponen Layout Utama (Awal Minggu 2)

*Skill wajib: `ui-ux-pro-max` (WAJIB dijalankan pertama sebelum menulis view layout), `laravel-best-practices`*

### 2.1 Generasi Design System
- [x] **Langkah Pertama Fase Frontend:** Jalankan skill **`ui-ux-pro-max`** untuk merancang identitas visual platform `slira.id` dan menghasilkan file **`docs/DESIGN_SYSTEM.md`** (palet warna, tipografi, skala spacing, radius, elevasi, state tombol/form/tabel, dan standar responsif mobile-first).
- [x] Terjemahkan seluruh token desain dari `docs/DESIGN_SYSTEM.md` ke blok `@theme { ... }` pada `resources/css/app.css` (Tailwind CSS v4 CSS-first).

### 2.2 Layout Utama & Komponen Blade Reusable (`<x-...>`)
- [x] Bangun layout utama sesuai `docs/DESIGN_SYSTEM.md`:
  - `resources/views/layouts/marketing.blade.php` (landing page, `/pricing`, `/templates`, halaman legal)
  - `resources/views/layouts/app.blade.php` (dashboard pengguna dengan sidebar/navigasi mobile-friendly berbasis Alpine.js)
  - `resources/views/layouts/admin.blade.php` (panel admin)
  - `resources/views/layouts/microsite.blade.php` (cangkang publik `/{slug}` yang ringan, bebas bloat dashboard, dengan `<x-seo-head>`, `<x-json-ld>`, dan footer watermark kondisional)
- [x] Bangun komponen Blade inti di `resources/views/components/`: `<x-seo-head>`, `<x-json-ld>`, `<x-button>`, `<x-card>`, `<x-badge>`, `<x-modal>`, `<x-alert>`, `<x-empty-state>`, `<x-watermark-footer>`.
- [x] Implementasikan halaman pemasaran (`MarketingController`): Landing Page (`/`), Harga (`/pricing`), Katalog Template (`/templates` + live preview `/templates/preview/{type}/{theme}`), Syarat Ketentuan (`/terms`), dan Privasi (`/privacy`).
- [x] Buat halaman error khusus (`404`, `403`, `429`, `500`) serta view ramah untuk halaman nonaktif/kedaluwarsa (`errors/expired-page.blade.php`).

---

## Fase 3 — Fitur Inti, Multi-Template Publik, Form Builder & Monetisasi (Minggu 2 – Minggu 4)

*Skill aktif: `frontend-design` (WAJIB untuk variasi estetika tiap template di `resources/views/templates/`), `ponytail`, `laravel/boost`, `laravel-best-practices`*

### 3.1 Mesin Renderer Micro-Site & 3 Kategori Prioritas Pertama (Minggu 2)
- [x] Implementasikan `TemplateRegistry`, `PublicPageController@show`, `VCardService` (`GET /{slug}/vcard`), `PageAnalyticsService` (atomic upsert `views_count` & `wa_clicks_count` via `sendBeacon`), dan `LiteSpeedPurgeService`.
- [x] Gunakan skill **`frontend-design`** untuk merancang **gelombang pertama (3 kategori prioritas, masing-masing 1–2 tema berbeda yang memiliki karakter visual unik)**:
  - `sales_portfolio`: `executive-auto.blade.php` (profil, katalog unit, kalkulator cicilan Alpine.js, floating WA, tombol `.vcf`, form request penawaran)
  - `event_invitation`: `botanical-ivory.blade.php` (cover dengan personalisasi `?to=` via Alpine `x-text`, countdown, jadwal + Maps, galeri, audio preset toggle, amplop digital + tombol salin & QRIS, RSVP & buku ucapan)
  - `links_hub`: `masjid-serenity.blade.php` & `umkm-warm-market.blade.php` (header identitas, tombol tautan, modul kajian/pengumuman/infaq masjid, modul katalog mini & testimoni UMKM)
- [x] Implementasikan `POST /{slug}/submit` (`StoreSubmissionRequest` dengan rate limit, honeypot, timestamp guard, `NoBannedWords`, dan blokir tautan pada ucapan RSVP).

### 3.2 Dashboard Form Builder Interaktif & Optimasi Media WebP (Minggu 3)
- [x] Implementasikan `PagePolicy` & `PageSubmissionPolicy` untuk mencegah IDOR.
- [x] Implementasikan `MediaOptimizerService` (menggunakan `intervention/image-laravel` v4: `Image::decodePath()->scaleDown()->encode(new WebpEncoder(..., strip: true))`, target ukuran akhir ≤ 250 KB, validasi MIME ketat, tolak SVG) dan `MediaUploadController` + validasi PDF CV (≤ 2 MB).
- [x] Bangun `DashboardController` (daftar halaman dengan eager loading + agregasi views/klik WA) dan `PageController` (`StorePageRequest`, `UpdatePageRequest`, endpoint `/dashboard/pages/check-slug`).
- [x] Bangun **Form Builder Interaktif + Live Preview (Alpine.js)** di `resources/views/dashboard/pages/` dengan partial per tipe (`resources/views/dashboard/builders/*.blade.php`) sehingga user dapat menambah/mengubah/mengurutkan item produk, link, menu, jadwal, dan galeri sambil melihat preview langsung di layar.
- [x] Implementasikan `SubmissionManagementController` (melihat daftar RSVP/leads/orders per halaman, sembunyikan/hapus spam, dan ekspor CSV) serta generator QR Code ringan di dashboard untuk halaman aktif.
- [x] Pastikan setiap update halaman di dashboard memicu invalidasi cache database dan header `X-LiteSpeed-Purge`.

### 3.3 Payment Gateway Lokal & Ekspansi 15–20 Desain Template (Minggu 4)
- [x] Implementasikan `PaymentGatewayInterface` dan adapter default (`MidtransGateway`), `BillingController` (checkout *Pay-Per-Event*, *Pro Monthly/Yearly*, pembelian & penukaran kredit *Reseller*), dan `WebhookController` (verifikasi signature `hash_equals` + idempotensi `payment_gateway_ref` dalam transaksi DB).
- [x] Implementasikan pembatasan kuota & fitur otomatis sesuai `config/plans.php` (jumlah halaman aktif, batas foto/item, watermark `slira.id`, dan masa berlaku `expires_at`).
- [x] Gunakan skill **`frontend-design`** untuk membangun 3 kategori tersisa + ekspansi total menjadi **18 desain template publik** dengan identitas visual yang beragam:
  - `digital_menu` (3 tema: `artisan-coffee`, `warung-fresh`, `bistro-dark` — lengkap dengan filter kategori & keranjang belanja ke WhatsApp via Alpine.js)
  - `freelancer_cv` (2 tema: `studio-mono`, `creative-grid` — lengkap dengan rate card, portofolio, & unduh CV PDF)
  - `promo_landing` (2 tema: `conversion-bold`, `skincare-soft` — lengkap dengan timer promo, before-after, FAQ akordeon, & order cepat)
  - Tambahan variasi tema untuk `sales_portfolio` (`modern-property`, `corporate-clean`), `event_invitation` (`royal-emerald`, `minimalist-arch`, `javanese-gold`), dan `links_hub` (`creator-editorial`, `community-clean`) hingga total 18 template terdaftar di `config/templates.php`.
- [x] Tulis Feature Test Fase 3: CRUD halaman, upload & kompresi WebP (verifikasi ukuran ≤ 250 KB & penolakan SVG), submit RSVP/lead + anti-spam, download `.vcf`, serta simulasi webhook pembayaran (valid, signature invalid, dan duplicate webhook).

---

## Fase 4 — Panel Admin, Audit Keamanan & SEO, dan Deployment Hostinger Business (Akhir Minggu 4)

*Skill wajib: `differential-review`, `seo-audit`, `schema-markup`, `verification-before-completion`*

### 4.1 Panel Admin, Moderasi & Otomasi Scheduler
- [x] Implementasikan Panel Admin (`/admin`) dengan middleware `role:admin`:
  - `AdminDashboardController`: ringkasan KPI (total user, halaman aktif, transaksi lunas, laporan masuk).
  - `AdminUserController`: pencarian user, ubah role, tambah/kurangi kredit reseller manual, suspend/aktifkan akun.
  - `AdminPageController`: pencarian halaman per slug/tipe, takedown (`is_suspended = true`) + purge cache LiteSpeed.
  - `AdminTransactionController`: daftar transaksi, filter status, detail payload audit webhook.
- [x] Implementasikan command terjadwal di `routes/console.php`:
  - `php artisan sitemap:generate` (harian 02:00 WIB via `spatie/laravel-sitemap`, memfilter `publiclyIndexable()`).
  - `php artisan media:cleanup-orphans` (mingguan, menghapus file WebP yang tidak lagi direferensikan).
  - `php artisan pages:deactivate-expired` (per jam).

### 4.2 Audit Keamanan & Technical SEO Wajib
- [x] Jalankan audit **`differential-review`** untuk memverifikasi:
  - Seluruh view Blade di `resources/views/templates/` & `resources/views/dashboard/` (nol `{!! !!}` pada UGC, nol `x-html` pada Alpine).
  - `MediaUploadController` & `MediaOptimizerService` (validasi MIME, penolakan SVG, limit dimensi, batas 250 KB, pencegahan path traversal).
  - `StoreSubmissionRequest` (rate limit, honeypot, `NoBannedWords`, pembatasan URL akun baru & tamu).
  - `WebhookController`, `GoogleAuthController`, dan seluruh `Policy` (pencegahan IDOR & replay attack).
- [x] Jalankan audit **`seo-audit`** dan **`schema-markup`** pada landing page, `/pricing`, `/templates`, dan sampel dari seluruh 6 tipe template publik `/{slug}`:
  - Verifikasi 1 `<h1>` per halaman, canonical URL bersih tanpa query string, meta `robots` dinamis, OpenGraph preview valid, dan JSON-LD valid tanpa error sintaks.
  - Verifikasi hasil `sitemap.xml` dan `robots.txt`.

### 4.3 Pengujian Akhir & Deployment ke Hostinger Business
- [x] Jalankan seluruh test suite (`php artisan test`) dan pastikan 100% lulus tanpa N+1 query (`preventLazyLoading`).
- [ ] Uji skor Lighthouse Mobile pada minimal 3 halaman template publik setelah tayang di domain produksi (target Performance ≥ 90, SEO ≥ 95, Accessibility ≥ 90).
- [x] Jalankan build aset produksi di lokal (`npm ci && npm run build`) — verifikasi `public/build/manifest.json` terbentuk dan skrip distribusi `deploy/hostinger/*` siap pakai.
- [ ] Deploy ke Hostinger Business sesuai `docs/ARCHITECTURE.md` Bagian 6 & `deploy/hostinger/build-release.sh`:
  - Struktur `laravel-app/` sejajar dengan `public_html/`.
  - Sesuaikan `public_html/index.php`, `public_html/.htaccess`, dan `APP_PUBLIC_PATH` di `.env` produksi.
  - Jalankan `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `php artisan storage:link`, `php artisan sitemap:generate`, dan `php artisan optimize`.
  - Daftarkan 1 Cron Job `* * * * * /usr/bin/php .../laravel-app/artisan schedule:run >> /dev/null 2>&1` di hPanel.
- [ ] Verifikasi pasca-produksi (*smoke test* di `https://slira.id`):
  - `https://slira.id/.env` dan `https://slira.id/storage/logs/laravel.log` mengembalikan `403`/`404`.
  - Login with Google & pengiriman email SMTP Hostinger berfungsi.
  - Upload gambar menghasilkan `.webp` yang tampil melalui `https://slira.id/storage/...`.
  - Header respons `GET /{slug}` menunjukkan LiteSpeed Cache aktif (`x-litespeed-cache: hit`) pada kunjungan kedua tanpa mengganggu login atau form RSVP.

---

## Catatan Sisa Pekerjaan & Saran Lanjutan

### Yang Belum Diselesaikan (Memerlukan Server Produksi / Layanan Eksternal)
1. **Verifikasi MySQL 8 / MariaDB Nyata:** Seluruh migrasi, seeder, dan 48 test dijalankan terhadap SQLite karena server MySQL tidak terpasang di mesin lokal. Jalankan `php artisan migrate --force` dan uji klik tracking (`/api/track/{slug}/view` & `/wa-click`) pada MySQL Hostinger untuk memastikan query `ON DUPLICATE KEY UPDATE` di `PageAnalyticsService` berjalan mulus.
2. **Kredensial Produksi Pihak Ketiga:** Isi `GOOGLE_CLIENT_ID`/`GOOGLE_CLIENT_SECRET`, SMTP Hostinger (`no-reply@slira.id`), `MIDTRANS_SERVER_KEY` produksi (`MIDTRANS_IS_PRODUCTION=true`), dan `SEED_ADMIN_PASSWORD` kuat sebelum live.
3. **Deployment Hostinger Business & Smoke Test Live:** Unggah paket hasil `./deploy/hostinger/build-release.sh`, pasang Cron Job `schedule:run`, lalu uji `x-litespeed-cache: hit`, blokir `.env`, Login Google, dan skor Lighthouse Mobile pada domain `https://slira.id`.

### Saran Peningkatan Pasca-MVP
1. **Lengkapi Sub-Form Builder Sekunder:** Saat ini seluruh blok utama di 6 Form Builder sudah bisa diedit; blok sekunder seperti daftar profil mempelai (`couple`), *skills* & *experiences* (`freelancer_cv`), serta *benefits*, *before-after*, *testimonials*, & *FAQ* (`promo_landing`) masih memakai data bawaan default. Menambahkan input repeater untuk sub-blok tersebut di `resources/views/dashboard/builders/` akan membuat kustomisasi 100% tanpa menyentuh JSON.
2. **Audio Preset MP3 Asli untuk Undangan:** Saat ini pemutar audio undangan memakai Web Audio API synthesizer agar bebas file media besar dan tanpa broken link. Untuk nuansa pernikahan lebih hangat, tambahkan 3 file MP3 instrumental ringan (< 500 KB, bebas royalti) di `public/audio/` sebagai pilihan utama.
3. **Fitur Duplikasi Halaman (Reseller Workflow):** Tambahkan 1 tombol *Duplicate Page* di dashboard agar agensi/WO bisa menggandakan struktur undangan klien sebelumnya dalam 1 klik.
4. **Halaman Manajemen Media di Dashboard:** Tambahkan galeri sederhana untuk melihat dan menghapus file di `page_media` secara manual di samping cron mingguan `media:cleanup-orphans`.
5. **Backup MySQL Otomatis & Monitoring Webhook:** Aktifkan *Daily/Weekly Backup* di hPanel Hostinger dan pantau log `storage/logs/laravel.log` pada minggu pertama rilis untuk mendeteksi kegagalan signature webhook pembayaran lebih cepat.
