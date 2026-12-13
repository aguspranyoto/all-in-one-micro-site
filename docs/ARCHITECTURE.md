# Technical & Deployment Architecture — slira.id

> **Stack:** Pure Laravel (Latest Stable, Laravel 13+) + Blade + Tailwind CSS v4+ + Alpine.js v3+  
> **Runtime Produksi:** PHP 8.3 / 8.4+ • MySQL 8+ / MariaDB • LiteSpeed Web Server (Hostinger Business)  
> **Prinsip Utama:** Zero SPA, Zero Node.js SSR di server produksi, Server-Side Rendered HTML murni untuk kecepatan maksimum, SEO optimal, dan kompatibilitas penuh dengan LiteSpeed Cache.

---

## 1. Standar Versi & Tech Stack (Konteks Desember 2026)

Seluruh instalasi wajib menggunakan **latest stable version** tanpa mengunci versi lama pada `composer.json` maupun `package.json`:

| Lapisan | Teknologi / Package | Standar Konfigurasi Versi Terbaru |
|---|---|---|
| **Runtime PHP** | PHP 8.3 / 8.4+ (tertinggi yang didukung Hostinger Business) | Ekstensi wajib: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd` atau `imagick` (dukungan WebP), `curl`, `xml`, `bcmath`, `intl`. |
| **Backend Framework** | `laravel/framework` (Latest Stable — Laravel 13+) | Struktur ramping modern: konfigurasi middleware, exception, & routing di `bootstrap/app.php`; scheduler di `routes/console.php`; Eloquent `casts()` method. |
| **Frontend Templating** | Blade Components (`<x-...>`) | Server-side HTML rendering; multi-template terisolasi di `resources/views/templates/{type}/{theme}.blade.php`. |
| **Styling** | Tailwind CSS v4+ (`@tailwindcss/vite`) | **CSS-first configuration** melalui `@import "tailwindcss";` dan `@theme { ... }` di `resources/css/app.css`. Tanpa `tailwind.config.js` dan tanpa `postcss.config.js`. |
| **Interaktivitas Klien** | Alpine.js v3+ (latest) | Dibundel lokal via Vite di `resources/js/app.js` untuk kalkulator cicilan, keranjang WA, countdown, clipboard, dan live preview Form Builder. |
| **Asset Bundler** | Vite + `laravel-vite-plugin` | **Hanya dijalankan saat build lokal / CI (`npm run build`)**. Hasil statis (`public/build/`) diunggah ke produksi; tidak ada proses Node.js di server Hostinger. |
| **Autentikasi** | `laravel/breeze` (Blade stack) + `laravel/socialite` | Registrasi/login standar (SMTP Hostinger) + 1-klik `Login with Google`. |
| **Pengolahan Gambar** | `intervention/image-laravel` (v3/v4 latest) | Menggunakan API modern `Image::read(...)->scaleDown(...)->toWebp(...)`. |
| **SEO Sitemap** | `spatie/laravel-sitemap` (latest) | Generasi berbasis model `Sitemapable` via Artisan scheduler (tanpa headless browser/Node). |
| **Database, Session & Cache** | MySQL (`SESSION_DRIVER=database`, `CACHE_STORE=database`) | Tidak bergantung pada Redis/Memcached yang tidak selalu tersedia pada shared hosting. |

### Konfigurasi Asset Pipeline Modern (Tailwind CSS v4 + Vite)

```js
// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
```

```css
/* resources/css/app.css */
@import "tailwindcss";

@theme {
    /* Token warna, tipografi, dan spacing akan diisi dari docs/DESIGN_SYSTEM.md
       hasil generate skill ui-ux-pro-max pada Fase 2 */
}
```

---

## 2. Struktur Direktori Aplikasi

Struktur berikut menjaga pemisahan tanggung jawab yang jelas tanpa *over-engineering* (selaras dengan prinsip `ponytail` dan konvensi Laravel terbaru):

```text
laravel-app/
├── app/
│   ├── Enums/
│   │   ├── PageType.php                 # sales_portfolio, event_invitation, links_hub, digital_menu, freelancer_cv, promo_landing
│   │   ├── PlanTier.php                 # free, pay_per_event, pro_monthly, pro_yearly, reseller_credit
│   │   ├── PaymentStatus.php            # pending, paid, expired, failed, refunded
│   │   ├── SubmissionType.php           # rsvp_wish, lead_inquiry, quick_order
│   │   └── UserRole.php                 # user, reseller, admin
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── ...                  # Controller bawaan Laravel Breeze (Blade)
│   │   │   │   └── GoogleAuthController.php
│   │   │   ├── Admin/
│   │   │   │   ├── AdminDashboardController.php
│   │   │   │   ├── AdminPageController.php
│   │   │   │   ├── AdminTransactionController.php
│   │   │   │   └── AdminUserController.php
│   │   │   ├── Dashboard/
│   │   │   │   ├── BillingController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── MediaUploadController.php
│   │   │   │   ├── PageController.php
│   │   │   │   └── SubmissionManagementController.php
│   │   │   ├── MarketingController.php  # Landing page, /pricing, /templates
│   │   │   ├── PublicPageController.php # Render /{slug}, /{slug}/vcard, /{slug}/submit, tracking klik WA
│   │   │   └── WebhookController.php    # Callback payment gateway terverifikasi
│   │   ├── Middleware/
│   │   │   ├── EnsureUserHasRole.php    # Middleware alias 'role' (mis. role:admin)
│   │   │   ├── EnsureAccountNotSuspended.php
│   │   │   └── LiteSpeedCacheHeaders.php # Atur header cache aman untuk halaman publik
│   │   └── Requests/
│   │       ├── StorePageRequest.php
│   │       ├── UpdatePageRequest.php
│   │       ├── UploadMediaRequest.php
│   │       ├── StoreSubmissionRequest.php
│   │       └── CheckoutRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Page.php                     # implements Spatie\Sitemap\Contracts\Sitemapable
│   │   ├── PageAnalytic.php
│   │   ├── PageMedia.php
│   │   ├── PageSubmission.php
│   │   └── Transaction.php
│   ├── Policies/
│   │   ├── PagePolicy.php               # Pastikan user hanya bisa edit/hapus halaman miliknya (atau admin)
│   │   └── PageSubmissionPolicy.php
│   ├── Rules/
│   │   ├── NotReservedSlug.php          # Validasi ketat daftar reserved slugs
│   │   ├── SafeExternalUrl.php          # Hanya izinkan http/https, blokir javascript:/data:/domain terlarang
│   │   └── NoBannedWords.php            # Filter anti-spam kata terlarang
│   ├── Services/
│   │   ├── MediaOptimizerService.php    # Konversi WebP <= 250 KB via intervention/image-laravel
│   │   ├── TemplateRegistry.php         # Membaca daftar template per PageType dari config/templates.php
│   │   ├── PageAnalyticsService.php     # Upsert views_count & wa_clicks_count harian
│   │   ├── VCardService.php             # Generator file .vcf (RFC 6350) untuk sales_portfolio
│   │   ├── LiteSpeedPurgeService.php    # Mengirim header X-LiteSpeed-Purge saat halaman diperbarui
│   │   └── Payment/
│   │       ├── PaymentGatewayInterface.php
│   │       └── MidtransGateway.php      # Implementasi default (bisa ditukar Xendit/Mayar)
│   └── Console/
│       └── Commands/
│           ├── GenerateSitemapCommand.php
│           ├── CleanupOrphanMediaCommand.php
│           └── DeactivateExpiredPagesCommand.php
├── bootstrap/
│   └── app.php                          # Registrasi routes, middleware alias, public path Hostinger
├── config/
│   ├── reserved_slugs.php               # Daftar lengkap slug terlarang (single source of truth)
│   ├── templates.php                    # Metadata 15-20 template (kode, nama, type, tier, preview)
│   ├── plans.php                        # Harga, durasi, kuota item/foto/halaman tiap paket
│   └── services.php                     # Kredensial Google OAuth & Payment Gateway
├── resources/
│   ├── css/app.css
│   ├── js/app.js                        # Alpine.js + komponen reusable (calculator, cart, countdown, preview)
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php            # Layout dashboard user (design system utama)
│       │   ├── marketing.blade.php      # Layout landing page, /pricing, /templates
│       │   ├── admin.blade.php          # Layout panel admin
│       │   └── microsite.blade.php      # Base layout halaman publik /{slug} (SEO, OG, JSON-LD, watermark)
│       ├── components/                  # Blade UI components (<x-button>, <x-card>, <x-modal>, <x-seo-head>)
│       ├── marketing/                   # home, pricing, templates, legal (terms, privacy)
│       ├── dashboard/                   # index, pages/{create,edit,analytics,submissions}, billing
│       │   └── builders/                # Partial form builder spesifik per PageType (6 file)
│       ├── admin/                       # dashboard, users, pages, transactions
│       ├── errors/                      # 404, 403, 429, 500, expired-page
│       └── templates/                   # Multi-template publik (diisolasi per type & theme)
│           ├── sales_portfolio/
│           │   ├── executive-auto.blade.php
│           │   ├── modern-property.blade.php
│           │   └── corporate-clean.blade.php
│           ├── event_invitation/
│           │   ├── botanical-ivory.blade.php
│           │   ├── royal-emerald.blade.php
│           │   └── minimalist-arch.blade.php
│           ├── links_hub/
│           │   ├── creator-editorial.blade.php
│           │   ├── masjid-serenity.blade.php
│           │   └── umkm-warm-market.blade.php
│           ├── digital_menu/
│           │   ├── artisan-coffee.blade.php
│           │   └── warung-fresh.blade.php
│           ├── freelancer_cv/
│           │   ├── studio-mono.blade.php
│           │   └── creative-grid.blade.php
│           └── promo_landing/
│               ├── conversion-bold.blade.php
│               └── skincare-soft.blade.php
└── routes/
    ├── web.php                          # Rute platform + wildcard /{slug} DI POSISI PALING BAWAH
    ├── auth.php                         # Rute Breeze + Google Socialite
    ├── admin.php                        # Rute /admin/*
    └── console.php                      # Jadwal cron sitemap & pembersihan data
```

### Arsitektur Multi-Template Blade
1. `config/templates.php` mendaftarkan setiap template dengan `type`, `theme` (nama file Blade tanpa ekstensi), `label`, `tier` (`free` / `premium`), `thumbnail`, dan `default_accent`.
2. `PublicPageController@show(string $slug)` hanya mengambil record `Page`, memvalidasi status aktif/kedaluwarsa, lalu merender view `templates.{$page->type->value}.{$page->theme}` — dengan fallback aman ke template default tipe terkait jika file tidak ditemukan.
3. Menambah puluhan desain template baru cukup menambahkan 1 file Blade di `resources/views/templates/{type}/{theme}.blade.php` dan 1 entri di `config/templates.php` tanpa menyentuh controller maupun skema database.

---

## 3. Desain Routing Lengkap & Urutan Wildcard

> **Aturan Kritis:** Route wildcard `/{slug}` **WAJIB** didefinisikan di urutan **paling bawah** pada `routes/web.php` setelah seluruh rute statis, autentikasi, dashboard, admin, dan webhook, serta dibatasi regex `->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')`.

### Peta Routing (`routes/web.php`, `routes/auth.php`, `routes/admin.php`)

| Prioritas | Method & URI | Controller / Handler | Middleware | Keterangan |
|---|---|---|---|---|
| 1 | `GET /` | `MarketingController@home` | `web` | Landing page utama `slira.id` |
| 1 | `GET /pricing` | `MarketingController@pricing` | `web` | Daftar paket & harga |
| 1 | `GET /templates` | `MarketingController@templates` | `web` | Katalog preview seluruh template |
| 1 | `GET /templates/preview/{type}/{theme}` | `MarketingController@previewTemplate` | `web` | Live preview template dengan data demo |
| 1 | `GET /terms`, `GET /privacy` | `MarketingController@legal` | `web` | Syarat ketentuan & kebijakan privasi |
| 2 | `GET/POST /login`, `/register`, `/logout`, `/forgot-password`, `/reset-password/*`, `/verify-email/*` | Laravel Breeze (`routes/auth.php`) | `web`, `guest` / `auth` | Autentikasi standar & reset password SMTP |
| 2 | `GET /auth/google/redirect` | `GoogleAuthController@redirect` | `web`, `guest`, `throttle:20,1` | Redirect ke consent screen Google OAuth |
| 2 | `GET /auth/google/callback` | `GoogleAuthController@callback` | `web`, `guest`, `throttle:20,1` | Handle callback & buat/tautkan akun user |
| 3 | `GET /dashboard` | `DashboardController@index` | `web`, `auth`, `not_suspended` | Ringkasan halaman & statistik user |
| 3 | `RESOURCE /dashboard/pages` | `PageController` | `web`, `auth`, `not_suspended` | CRUD micro-site & Form Builder |
| 3 | `GET /dashboard/pages/check-slug` | `PageController@checkSlug` | `web`, `auth`, `throttle:60,1` | Cek ketersediaan & reserved slug real-time |
| 3 | `POST /dashboard/media/upload` | `MediaUploadController@store` | `web`, `auth`, `throttle:20,1` | Upload gambar → konversi WebP ≤ 250 KB & CV PDF ≤ 2 MB |
| 3 | `DELETE /dashboard/media/{media}` | `MediaUploadController@destroy` | `web`, `auth` | Hapus media milik sendiri |
| 3 | `GET /dashboard/pages/{page}/submissions` | `SubmissionManagementController@index` | `web`, `auth` | Daftar RSVP / lead / order + moderasi & ekspor CSV |
| 3 | `PATCH/DELETE /dashboard/submissions/{submission}` | `SubmissionManagementController` | `web`, `auth` | Sembunyikan/tampilkan/hapus ucapan atau lead |
| 3 | `GET/POST /dashboard/billing/*` | `BillingController` | `web`, `auth`, `not_suspended` | Upgrade paket, aktivasi kredit reseller, riwayat transaksi |
| 4 | `ALL /admin/*` | `routes/admin.php` | `web`, `auth`, `role:admin` | Panel admin (users, pages, transactions, moderasi) |
| 5 | `POST /webhooks/payment/{provider}` | `WebhookController@handle` | `throttle:120,1` (CSRF exempt via `bootstrap/app.php`) | Verifikasi signature webhook payment gateway |
| 6 | `GET /csrf-token` | Closure (`no-cache`) | `web`, `throttle:60,1` | Token CSRF segar untuk form pada halaman yang di-cache LiteSpeed |
| 6 | `POST /api/track/{slug}/view` | `PublicPageController@trackView` | `throttle:30,1` | Endpoint ringan (`sendBeacon`) pencatat `views_count` (kompatibel LSCache) |
| 6 | `POST /api/track/{slug}/wa-click` | `PublicPageController@trackWaClick` | `throttle:30,1` | Endpoint ringan (`sendBeacon`) pencatat `wa_clicks_count` |
| 7 | `GET /{slug}/vcard` | `PublicPageController@vcard` | `web`, `throttle:60,1` | Unduh kontak `.vcf` (`sales_portfolio`) |
| 7 | `GET /{slug}/cv` | `PublicPageController@downloadCv` | `web`, `throttle:30,1` | Unduh aman CV PDF (`freelancer_cv`, `Content-Disposition: attachment`) |
| 7 | `POST /{slug}/submit` | `PublicPageController@submit` | `web`, `throttle:public-submit` | Submit RSVP/ucapan, Request Penawaran, atau Order Cepat (5/mnt, 15/jam per IP+page) |
| **8 (TERAKHIR)** | `GET /{slug}` | `PublicPageController@show` | `web`, `litespeed.public` | **Wildcard publik micro-site** (`where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')`) |

---

## 4. Alur Autentikasi: Google OAuth & Fallback Email SMTP Hostinger

### 4.1 Google OAuth (`laravel/socialite`)
1. Kredensial `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI=https://slira.id/auth/google/callback` dikonfigurasi di `.env` dan `config/services.php`.
2. Saat callback diterima di `GoogleAuthController@callback`:
   * Ambil profil Google dengan `Socialite::driver('google')->user()`.
   * Pastikan email Google terverifikasi (`$googleUser->user['email_verified'] ?? true`).
   * **Urutan pencarian akun:**
     1. Cari `User::where('google_id', $googleUser->getId())->first()`.
     2. Jika belum ada, cari `User::where('email', $googleUser->getEmail())->first()`. Jika ditemukan, tautkan `google_id`, isi `avatar` bila kosong, dan pastikan `email_verified_at` terisi.
     3. Jika user baru sama sekali, buat `User` baru dengan `google_id`, `email`, `name`, `avatar`, `email_verified_at = now()`, `password = null`, `role = UserRole::USER`.
   * Periksa `is_suspended`: jika tersuspend, tolak login dengan pesan generik.
   * Panggil `Auth::login($user, remember: true)` lalu `$request->session()->regenerate()` (pencegahan *session fixation*).
   * Redirect ke `intended('/dashboard')`.

### 4.2 Fallback Email & Password (Laravel Breeze + SMTP Hostinger)
* Menggunakan email domain resmi (`no-reply@slira.id`) melalui SMTP gratis Hostinger Business:
  ```env
  MAIL_MAILER=smtp
  MAIL_HOST=smtp.hostinger.com
  MAIL_PORT=465
  MAIL_SCHEME=smtps
  MAIL_USERNAME=no-reply@slira.id
  MAIL_PASSWORD=********
  MAIL_FROM_ADDRESS="no-reply@slira.id"
  MAIL_FROM_NAME="slira.id"
  ```
* Pengguna yang mendaftar via Google tetap dapat menetapkan password di halaman `/profile` kapan pun bila ingin login dengan email + password.
* Batas pengiriman SMTP shared hosting dijaga dengan mengirim email transaksi/verifikasi secara terukur (tidak mengirim email massal/broadcast dari SMTP Hostinger).

---

## 5. Strategi Performa, LiteSpeed Cache & Database Driver

### 5.1 Driver Database untuk Shared Hosting
Di `.env` produksi Hostinger Business:
```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
CACHE_STORE=database
QUEUE_CONNECTION=database
```
* Alasan: Shared hosting tidak selalu menjamin proses Redis persisten; penyimpanan sesi & cache di MySQL bersifat stabil, *crash-safe*, dan mudah dibersihkan oleh Laravel garbage collector.

### 5.2 Strategi LiteSpeed Cache (Hostinger Business)
Hostinger Business menggunakan **LiteSpeed Web Server** dengan modul **LSCache** tingkat server yang dapat menyajikan HTML cache dalam < 30 ms tanpa mengeksekusi PHP.

Aturan ketat agar LSCache **tidak pernah** membocorkan sesi atau menyebabkan error `419 CSRF Token Mismatch`:
1. **Rute Privat (`/dashboard/*`, `/admin/*`, `/login`, `/register`, `/profile`)**: Selalu kirim `X-LiteSpeed-Cache-Control: no-cache` dan `Cache-Control: no-store, private`.
2. **Halaman Publik (`GET /{slug}`) untuk Pengunjung Tanpa Sesi Login (`Auth::guest()`)**:
   * **Halaman murni baca (`links_hub`, `digital_menu`, `freelancer_cv`):** Aktifkan penuh `X-LiteSpeed-Cache-Control: public, max-age=3600` dan `X-LiteSpeed-Tag: page_{$page->id},slug_{$page->slug}`.
   * **Halaman dengan form publik (`event_invitation`, `sales_portfolio`, `promo_landing`):**
     * Personalisasi nama tamu `?to=Nama+Tamu` pada `event_invitation` **dibaca di browser oleh Alpine.js** (`new URLSearchParams(window.location.search).get('to')` + dirender menggunakan `x-text`, **bukan** `x-html`), sehingga seluruh tamu membagikan 1 entri cache HTML yang sama!
     * Untuk form `POST /{slug}/submit` pada halaman yang di-cache LSCache, halaman publik memuat token CSRF segar via endpoint ringan non-cache (`GET /csrf-token` saat form dibuka/difokuskan) atau menggunakan `X-LiteSpeed-Cache-Control: public, max-age=300` untuk halaman dengan daftar ucapan aktif agar komentar baru cepat muncul.
3. **Cache Invalidation Otomatis (`LiteSpeedPurgeService`):**
   * Setiap kali pemilik memperbarui halaman, menonaktifkan halaman, atau menyetujui/menghapus ucapan RSVP di dashboard, response menyertakan header `X-LiteSpeed-Purge: tag=page_{$page->id}` dan menghapus cache aplikasi (`Cache::forget("page:slug:{$page->slug}")`).
4. **Pelacakan *Page Views* yang Kompatibel dengan Cache:**
   * Karena LSCache dapat melayani `GET /{slug}` tanpa menyentuh PHP, pencatatan *views* menggunakan 1 panggilan ringan `navigator.sendBeacon('/api/track/{slug}/view')` (dengan deduplikasi per hari via `sessionStorage` di klien + rate-limit di server), sehingga *analytics* tetap akurat bahkan saat tingkat *cache hit* LiteSpeed mencapai > 90%.

### 5.3 Optimasi Query & Media
* Halaman `/{slug}` di-cache di `CACHE_STORE=database` selama 10 menit (key `page:slug:{slug}`) termasuk 20 ucapan terbaru (khusus `event_invitation`).
* Seluruh query daftar di Dashboard & Admin wajib menggunakan *eager loading* (`with(...)`, `withCount(...)`, `withSum(...)`) dan mengaktifkan `Model::preventLazyLoading(! app()->isProduction())` di `AppServiceProvider::boot()` agar N+1 query langsung terdeteksi saat development.
* Setiap unggahan gambar langsung diproses `MediaOptimizerService` (`Image::read($file)->scaleDown(width: 1200)->toWebp(quality: 80)` dengan penurunan kualitas bertahap hingga 55 jika ukuran masih > 250 KB) dan disimpan di `storage/app/public/pages/{page_id}/`.

---

## 6. Blueprint Deployment di Hostinger Business

### 6.1 Struktur Folder Server Produksi
Core Laravel **dilarang keras** ditempatkan di dalam `public_html/` agar `.env`, `storage/`, dan `vendor/` tidak pernah dapat diakses via HTTP.

```text
/home/uXXXXXXXXX/domains/slira.id/
├── laravel-app/                 # Seluruh source code Laravel (di luar web root)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/                 # Permission 775 (app/public, framework, logs)
│   ├── vendor/
│   ├── artisan
│   └── .env                     # APP_ENV=production, APP_DEBUG=false
└── public_html/                 # Web root resmi Hostinger Business (isi dari folder public/)
    ├── build/                   # Hasil `npm run build` (CSS Tailwind v4 + JS Alpine.js)
    ├── storage -> ../laravel-app/storage/app/public   # Symlink publik untuk file WebP
    ├── favicon.ico
    ├── robots.txt
    ├── sitemap.xml              # Di-generate rutin oleh `php artisan sitemap:generate`
    ├── .htaccess                # Rewrite rule Laravel + proteksi dotfiles + aturan LSCache
    └── index.php                # Diarahkan ke ../laravel-app/
```

### 6.2 Penyesuaian Entry Point (`public_html/index.php`) & Public Path (`bootstrap/app.php`)

**1. `public_html/index.php`:**
```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../laravel-app/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../laravel-app/vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../laravel-app/bootstrap/app.php';

$app->handleRequest(Request::capture());
```

**2. Penyesuaian `public_path()` di `bootstrap/app.php`:**
Karena folder publik produksi bernama `public_html` (bukan `laravel-app/public`), kita menetapkan `PUBLIC_PATH` opsional via `.env` agar `public_path('sitemap.xml')`, Vite manifest (`public_path('build/manifest.json')`), dan `php artisan storage:link` selalu menunjuk ke `public_html/`:

```php
// Di bagian akhir bootstrap/app.php sebelum return $app;
if ($publicPath = env('APP_PUBLIC_PATH')) {
    $app->usePublicPath($publicPath);
}
```
Pada `.env` produksi Hostinger:
```env
APP_PUBLIC_PATH=/home/uXXXXXXXXX/domains/slira.id/public_html
```

**3. Symlink Storage (`php artisan storage:link`):**
Dengan `APP_PUBLIC_PATH` terkonfigurasi di atas, menjalankan perintah berikut via SSH Hostinger otomatis membuat tautan `/home/uXXXXXXXXX/domains/slira.id/public_html/storage` → `/home/uXXXXXXXXX/domains/slira.id/laravel-app/storage/app/public`:
```bash
cd /home/uXXXXXXXXX/domains/slira.id/laravel-app
/usr/bin/php artisan storage:link
```
*(Pastikan path binary PHP CLI di Hostinger sesuai versi PHP hPanel, mis. `/opt/alt/php84/usr/bin/php` atau `/usr/bin/php` yang terverifikasi via `php -v`.)*

### 6.3 `.htaccess` Produksi (`public_html/.htaccess`)
* Paksa HTTPS (`https://slira.id`) dan hilangkan `www.` secara konsisten (`301`) demi kanonikal SEO.
* Aktifkan modul LiteSpeed Cache (`<IfModule LiteSpeed> CacheLookup on </IfModule>`).
* Teruskan seluruh request non-file/non-direktori ke `index.php`.
* Tambahkan header keamanan dasar (`X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`).

### 6.4 Cron Job Hostinger (hPanel → Advanced → Cron Jobs)
Karena shared hosting tidak menjalankan Supervisor daemon secara bebas, seluruh tugas terjadwal (sitemap, pembersihan media yatim, penandaan halaman kedaluwarsa, dan pemrosesan antrean email bila memakai queue) dijalankan melalui **1 Cron Job Laravel Scheduler** setiap menit:

```cron
* * * * * /usr/bin/php /home/uXXXXXXXXX/domains/slira.id/laravel-app/artisan schedule:run >> /dev/null 2>&1
```

Jadwal di `routes/console.php`:
* `sitemap:generate` → harian pukul `02:00 WIB` (`dailyAt('02:00')->timezone('Asia/Jakarta')`).
* `media:cleanup-orphans` → mingguan hari Minggu pukul `03:00 WIB`.
* `pages:deactivate-expired` → setiap jam (menandai halaman dengan `expires_at < now()` dan mem-purge cache LiteSpeed bila perlu).
* `queue:work --stop-when-empty --max-time=50` → setiap menit (`withoutOverlapping()`) jika ada job email/notifikasi asinkron.

### 6.5 Checklist Rilis Produksi (Zero-Node Deployment)
1. Di lokal / GitHub Actions: jalankan `npm ci && npm run build` untuk menghasilkan `public/build/`.
2. Sinkronkan kode aplikasi ke `laravel-app/` dan isi `public/` (termasuk `build/`) ke `public_html/` (kecuali `public_html/index.php` dan `.htaccess` produksi yang sudah disesuaikan).
3. Via SSH di `laravel-app/`:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan event:cache
   php artisan storage:link
   php artisan sitemap:generate
   ```
4. Verifikasi keamanan pasca-deploy: akses `https://slira.id/.env` dan `https://slira.id/storage/logs/laravel.log` harus mengembalikan `403` atau `404`.
