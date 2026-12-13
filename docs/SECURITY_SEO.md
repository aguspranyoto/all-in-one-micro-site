# Security, Anti-Spam & Technical SEO Guardrails — slira.id

> **Tujuan:** Menjadi pagar pengaman wajib bagi seluruh fitur *user-generated content* (UGC), unggahan media, pembayaran, dan halaman publik `slira.id/{slug}` sebelum masuk produksi di Hostinger Business.  
> **Audit Wajib:** Seluruh handler UGC dan upload diverifikasi dengan skill `differential-review`; seluruh layout publik diaudit dengan skill `seo-audit` dan `schema-markup`.

---

## 1. Proteksi Reserved Slugs & Validasi URL Path

Karena micro-site publik menggunakan root-level path `slira.id/{slug}`, bentrokan antara slug pengguna dan rute sistem/brand adalah risiko kritis.

### 1.1 Format Slug yang Diizinkan
* Regex wajib: `^[a-z0-9]+(?:-[a-z0-9]+)*$`
* Panjang karakter: **minimal 3 karakter**, **maksimal 60 karakter**.
* Normalisasi otomatis sebelum validasi: `Str::lower(trim($slug))`.
* Dilarang diawali/diakhiri tanda hubung (`-`), dilarang double hyphen (`--`), dilarang titik (`.`) agar tidak meniru ekstensi file (`.php`, `.env`, `.xml`).

### 1.2 Daftar Reserved Slugs (`config/reserved_slugs.php`)
Daftar berikut **wajib ditolak** pada `StorePageRequest`, `UpdatePageRequest`, dan endpoint `/dashboard/pages/check-slug` melalui custom rule `App\Rules\NotReservedSlug`:

```php
// config/reserved_slugs.php
return [
    // Rute autentikasi & akun
    'login', 'logout', 'register', 'signup', 'signin', 'auth', 'oauth',
    'password', 'forgot-password', 'reset-password', 'verify-email', 'email',
    'account', 'profile', 'settings', 'billing', 'checkout', 'upgrade',

    // Rute sistem & aplikasi inti
    'admin', 'administrator', 'moderator', 'mod', 'mods', 'staff', 'support',
    'dashboard', 'app', 'panel', 'console', 'portal', 'studio', 'editor',
    'api', 'v1', 'v2', 'graphql', 'webhook', 'webhooks', 'callback', 'csrf-token',
    'storage', 'public', 'assets', 'build', 'vendor', 'media', 'uploads', 'files', 'cdn',
    'up', 'health', 'status', 'metrics', 'horizon', 'telescope', 'pulse',

    // Rute publik, pemasaran & komunitas
    'home', 'index', 'about', 'pricing', 'plans', 'features', 'templates', 'themes',
    'demo', 'preview', 'examples', 'showcase', 'blog', 'articles', 'guides', 'docs',
    'help', 'faq', 'contact', 'forum', 'community', 'careers', 'press', 'partners',
    'reseller', 'agency', 'affiliate', 'terms', 'privacy', 'tos', 'legal', 'dmca', 'report',

    // File standar web & brand protection
    'sitemap', 'sitemap-xml', 'robots', 'robots-txt', 'favicon', 'manifest',
    'well-known', 'ads-txt', 'security-txt',
    'slira', 'slira-id', 'official', 'verified', 'root', 'system', 'null', 'undefined',
];
```

---

## 2. Keamanan Unggahan Media (`intervention/image-laravel`)

Seluruh file yang diunggah pengguna diperlakukan sebagai **untrusted input** dan tidak pernah disimpan langsung tanpa validasi ulang serta re-encoding.

### 2.1 Aturan Unggahan Gambar (Profil, Produk, Galeri, QRIS, OG Image)
1. **Validasi di `UploadMediaRequest`:**
   * Hanya menerima `image`, `mimes:jpg,jpeg,png,webp`, `mimetypes:image/jpeg,image/png,image/webp`.
   * **SVG (`image/svg+xml`) DILARANG KERAS** untuk unggahan pengguna guna mencegah *Stored XSS* via skrip tertanam dalam SVG.
   * Ukuran file mentah maksimal: **5 MB (`max:5120`)** sebelum kompresi, serta batas dimensi wajar (`dimensions:max_width=6000,max_height=6000`) untuk mencegah *decompression bomb* (kehabisan RAM PHP di shared hosting).
2. **Re-Encoding & Kompresi Wajib ke `.webp` (`MediaOptimizerService`):**
   * Gunakan API terbaru `intervention/image-laravel` (v3/v4):
     ```php
     use Intervention\Image\Laravel\Facades\Image;

     $image = Image::read($uploadedFile->getRealPath());
     $image->scaleDown(width: 1200, height: 1200);

     $quality = 82;
     do {
         $encoded = $image->toWebp(quality: $quality);
         $quality -= 8;
     } while (strlen((string) $encoded) > 256_000 && $quality >= 42);
     ```
   * Jika hasil akhir setelah kualitas terendah masih > 250 KB (256.000 byte), lakukan `scaleDown(width: 900)` ulang sekali lagi; jika tetap melebihi batas, tolak dengan pesan error validasi yang jelas.
   * Proses re-encoding WebP secara otomatis membersihkan payload PHP tersembunyi (*polyglot file*) dan menghapus metadata sensitif EXIF (lokasi GPS foto pengantin/sales).
3. **Penamaan & Penyimpanan Aman:**
   * Simpan dengan nama acak UUID (`pages/{page_id}/{uuid}.webp`) di disk `public`; jangan pernah gunakan `getClientOriginalName()`.
   * Catat metadata ke tabel `page_media` dan terapkan batas kuota jumlah foto sesuai paket (`config/plans.php`).
   * Pastikan `.htaccess` di `public_html/storage/` menonaktifkan eksekusi skrip PHP (`php_flag engine off` / `RemoveHandler .php .phtml`).

### 2.2 Aturan Unggahan CV PDF (Khusus `freelancer_cv`)
* Validasi ketat `mimes:pdf`, `mimetypes:application/pdf`, ukuran maksimal **2 MB (`max:2048`)**.
* Cek 4 byte pertama file harus `%PDF` (verifikasi *magic bytes*).
* Simpan dengan nama acak UUID dan sajikan melalui endpoint download aman dengan header `Content-Type: application/pdf`, `Content-Disposition: attachment; filename="cv-{slug}.pdf"`, dan `X-Content-Type-Options: nosniff`.

---

## 3. Keamanan Output, Payload JSON, Otorisasi & Webhook

1. **Zero Unescaped Blade Output (Anti-XSS):**
   * Dilarang menggunakan `{!! $var !!}` pada seluruh field dari `pages.payload`, `pages.title`, `pages.meta_description`, dan `page_submissions`. Wajib menggunakan `{{ $var }}`.
   * Pada Alpine.js (seperti pembacaan query `?to=Nama+Tamu` di `event_invitation`), wajib gunakan `x-text`, **dilarang** menggunakan `x-html`.
2. **Validasi URL & CSS Injection:**
   * Setiap tautan pengguna (`links`, `maps_url`, `project_url`, `social_links`) wajib lolos rule `SafeExternalUrl`: hanya mengizinkan protokol `http://` atau `https://`, memblokir `javascript:`, `data:`, `vbscript:`, IP lokal/private (`127.0.0.1`, `169.254.x.x`), serta domain dalam blocklist phishing/judi.
   * Field `appearance.accent_color` divalidasi ketat dengan regex `/^#[0-9A-Fa-f]{6}$/` sebelum dirender ke inline CSS variable `--accent: {{ $accent }}`.
   * Nomor WhatsApp dinormalisasi hanya berisi digit (`preg_replace('/\D+/', '', $phone)`) dengan awalan kode negara (`62...`, 10–15 digit).
3. **Otorisasi & Pencegahan IDOR:**
   * Seluruh operasi `edit`, `update`, `destroy`, `submissions`, dan `delete media` wajib memeriksa Laravel Policy (`$this->authorize('update', $page)`) agar pengguna tidak bisa memodifikasi halaman atau media milik pengguna lain dengan mengganti ID.
4. **Verifikasi Webhook Payment Gateway:**
   * Endpoint `POST /webhooks/payment/{provider}` wajib memverifikasi tanda tangan kriptografis (mis. SHA-512 `order_id + status_code + gross_amount + server_key` untuk Midtrans, atau HMAC header sesuai provider) menggunakan `hash_equals()`.
   * Tolak request jika signature tidak cocok (`HTTP 403`) dan lakukan pemrosesan dalam `DB::transaction()` dengan `lockForUpdate()` pada baris `transactions` berdasarkan `payment_gateway_ref` agar webhook duplikat bersifat *idempotent*.

---

## 4. Pertahanan Anti-Spam & Moderasi Konten

### 4.1 Rate Limiting (`bootstrap/app.php` / `AppServiceProvider`)
| Endpoint / Aksi | Batas `throttle` | Kunci Pembatasan |
|---|---|---|
| `POST /{slug}/submit` (RSVP, Request Penawaran, Order Cepat) | `5 request / menit` & `15 / jam` | Kombinasi `IP + page_id` |
| `POST /api/track/{slug}/wa-click` & `/view` | `30 request / menit` | `IP` |
| `POST /dashboard/media/upload` | `20 request / menit` | `user_id` |
| `POST /login`, `/register`, `/forgot-password` | `10 request / menit` | `IP + email` |
| `GET /dashboard/pages/check-slug` | `60 request / menit` | `user_id` |

### 4.2 Pertahanan Berlapis pada Form Publik (`StoreSubmissionRequest`)
1. **Honeypot & Timestamp Guard:** Sertakan input tersembunyi `website_url` (wajib kosong) dan token timestamp terenkripsi `form_rendered_at` (tolak jika disubmit < 2 detik setelah halaman dibuka — efektif memblokir bot otomatis tanpa CAPTCHA yang mengganggu tamu undangan).
2. **Filter Kata Terlarang (`App\Rules\NoBannedWords`):**
   * Diterapkan pada `slug`, `title`, `meta_description`, `payload` teks, serta `sender_name` & `message` di `page_submissions`.
   * Daftar kata terlarang disimpan di `config/moderation.php` (mencakup pola judi online seperti *slot gacor*, *maxwin*, *togel*, *zeus*, *scatter*, tautan situs terlarang, serta kata kasar/SARA).
3. **Pembatasan Tautan Eksternal untuk Akun Baru & Pengunjung Publik:**
   * Kolom `message` pada form RSVP/ucapan (`rsvp_wish`) **menolak segala bentuk URL** (`http://`, `https://`, `www.`, atau pola domain `.com/.id/.xyz`) agar buku tamu publik tidak dijadikan sasaran *comment link spam*.
   * Untuk akun pengguna baru (**umur akun < 7 hari** dan berstatus **`free`**):
     * Maksimal 4 tautan eksternal aktif di `links_hub` (batas penuh 8 tautan terbuka setelah akun berumur ≥ 7 hari & email terverifikasi, atau langsung terbuka saat upgrade berbayar).
     * Dilarang menggunakan *URL shortener* anonim yang rawan phishing (`bit.ly`, `tinyurl.com`, `s.id`, `cutt.ly` dapat dibatasi atau diberi peringatan verifikasi pada akun free baru).
4. **Moderasi Pemilik & Admin:**
   * Pemilik halaman dapat menyembunyikan/menghapus ucapan RSVP spam dalam 1 klik dari dashboard (`PATCH/DELETE /dashboard/submissions/{submission}`).
   * Halaman publik menyediakan tautan kecil "Laporkan halaman ini" di footer yang mengirim laporan ke antrean moderasi admin agar halaman phishing/judi bisa segera di-suspend (`pages.is_suspended = true`).

---

## 5. Standar Technical SEO, OpenGraph & JSON-LD Schema

### 5.1 Struktur HTML Semantik & Meta Tag Dinamis (`<x-seo-head>`)
Setiap layout publik (`layouts/marketing.blade.php` dan `layouts/microsite.blade.php`) wajib merender komponen `<x-seo-head>` yang menghasilkan:
* **Heading Hierarchy:** Tepat **1 tag `<h1>`** per halaman (nama brand/sales/mempelai/produk utama), diikuti `<h2>` untuk setiap seksi dan `<h3>` untuk item kartu.
* **Title & Description:**
  * `<title>{{ $page->title }} | slira.id</title>` (maks. 60 karakter ideal).
  * `<meta name="description" content="{{ Str::limit($page->meta_description ?: $fallbackDesc, 155) }}">`.
* **Canonical & Robots:**
  * `<link rel="canonical" href="{{ url('/' . $page->slug) }}">` (menghapus parameter query seperti `?to=...` atau `?utm_source=...` agar tidak terjadi *duplicate content* di Google!).
  * `<meta name="robots" content="{{ $page->shouldBeIndexed() ? 'index, follow' : 'noindex, nofollow' }}">` (halaman tidak aktif, kedaluwarsa, tersuspend, preview template, atau undangan yang ditandai privat otomatis mendapat `noindex, nofollow`).

### 5.2 OpenGraph & Preview WhatsApp / Telegram
Agar tautan `slira.id/{slug}` selalu tampil dengan kartu gambar besar dan teks tajam saat dibagikan ke WhatsApp, Telegram, Instagram, Facebook, dan X:
```html
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:site_name" content="slira.id">
<meta property="og:locale" content="id_ID">
<meta property="og:url" content="{{ url('/' . $page->slug) }}">
<meta property="og:title" content="{{ $page->title }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:image" content="{{ $ogImageUrl }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $page->title }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $page->title }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
<meta name="twitter:image" content="{{ $ogImageUrl }}">
```
* **Fallback OG Image:** Jika `pages.og_image` kosong, otomatis gunakan foto profil/hero/cover halaman (yang sudah WebP/JPG publik), atau fallback terakhir ke `asset('images/og-default-slira.jpg')` (ukuran tepat 1200×630 px, < 200 KB agar crawler WhatsApp tidak timeout).

### 5.3 JSON-LD Structured Data (`schema-markup`)
Komponen `<x-json-ld :page="$page" />` menghasilkan blok `<script type="application/ld+json">` valid menggunakan `json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)` (flag `JSON_HEX_TAG` mencegah penutupan tag `</script>` dari teks user!):

| Konteks / Tipe Halaman | Tipe JSON-LD Schema | Properti Inti |
|---|---|---|
| `sales_portfolio` | `ProfilePage` + `Person` | `name`, `jobTitle`, `worksFor`, `image`, `url`, `sameAs` |
| `event_invitation` | `Event` (hanya jika `is_indexable = true`) | `name`, `startDate`, `location` (`Place` + `PostalAddress`), `image` |
| `links_hub` | `Organization` atau `LocalBusiness` | `name`, `description`, `logo`, `address`, `openingHours`, `sameAs` |
| `digital_menu` | `Restaurant` / `FoodEstablishment` + `hasMenu` | `name`, `address`, `openingHours`, `hasMenu` (`MenuSection` & `MenuItem` + `Offer`) |
| `freelancer_cv` | `ProfilePage` + `Person` | `name`, `jobTitle`, `knowsAbout`, `image`, `url` |
| `promo_landing` | `Product` + `Offer` | `name`, `description`, `image`, `offers` (`priceCurrency: IDR`, `price`, `availability`) |
| Landing Page `slira.id` | `WebSite` + `SoftwareApplication` | `name`, `url`, `applicationCategory: BusinessApplication`, `offers` |
| Halaman Panduan / FAQ Platform | `Article` & `FAQPage` / `QAPage` | `headline`, `datePublished`, `dateModified`, `mainEntity` (`Question` + `acceptedAnswer`) |

---

## 6. Generasi Otomatis `sitemap.xml` & `robots.txt`

### 6.1 `spatie/laravel-sitemap` (Tanpa Headless Browser)
* Model `App\Models\Page` mengimplementasikan `Spatie\Sitemap\Contracts\Sitemapable` dengan `toSitemapTag()` yang mengembalikan `Url::create(url('/' . $this->slug))->setLastModificationDate($this->updated_at)->setPriority(0.7)`.
* Command `php artisan sitemap:generate` membangun `public_path('sitemap.xml')` (otomatis mengarah ke `public_html/sitemap.xml` di Hostinger berkat `APP_PUBLIC_PATH`):
  1. Menambahkan rute statis platform (`/`, `/pricing`, `/templates`, `/terms`, `/privacy`) dengan prioritas `1.0`–`0.8`.
  2. Melakukan `chunkById(500)` terhadap `Page::query()->publiclyIndexable()` (`is_active = true`, `is_suspended = false`, `is_indexable = true`, `expires_at` null atau di masa depan) agar hemat memori di shared hosting.
  3. Bila jumlah URL melampaui 10.000 halaman di masa depan, otomatis dipecah menjadi Sitemap Index (`sitemap-pages-1.xml`, dst.).
* **Jadwal Cron:** Terdaftar di `routes/console.php` dengan `Schedule::command('sitemap:generate')->dailyAt('02:00')->timezone('Asia/Jakarta')->withoutOverlapping();` dan dieksekusi oleh Cron Job Hostinger `* * * * *`.

### 6.2 `public_html/robots.txt`
```text
User-agent: *
Disallow: /admin
Disallow: /dashboard
Disallow: /login
Disallow: /register
Disallow: /auth/
Disallow: /api/
Disallow: /webhooks/
Disallow: /templates/preview/

Sitemap: https://slira.id/sitemap.xml
```
