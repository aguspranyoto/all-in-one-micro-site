# slira.id — All-in-One Personal & Business Micro-Site Builder

Platform *micro-site builder* instan berbasis template untuk Indonesia dengan URL path-based `slira.id/{slug}`. Dibangun dengan **Pure Laravel 13 + Blade + Tailwind CSS v4 (CSS-first) + Alpine.js v3**, dioptimalkan untuk **Hostinger Business Web Hosting (PHP 8.3/8.4 + MySQL + LiteSpeed Cache)** tanpa proses Node.js di server produksi.

## 6 Kategori Micro-Site & 18 Desain Template

1. **Sales & Agent Digital Card (`sales_portfolio`):** Kartu nama digital, katalog unit, kalkulator cicilan Alpine.js, simpan kontak `.vcf`, dan form *Request Penawaran*. (`executive-auto`, `modern-property`, `corporate-clean`)
2. **Undangan Pernikahan & Acara (`event_invitation`):** Layar sampul dengan personalisasi nama tamu `?to=`, countdown, jadwal + Google Maps, galeri, audio preset, amplop digital + salin rekening/QRIS, serta RSVP & buku ucapan. (`botanical-ivory`, `royal-emerald`, `minimalist-arch`, `javanese-gold`)
3. **Smart Links & Organization Hub (`links_hub`):** Daftar tautan kustom, sub-modul Masjid/Organisasi (pengumuman, jadwal kajian, kotak infaq QRIS), dan sub-modul UMKM (katalog mini & testimoni). (`masjid-serenity`, `umkm-warm-market`, `creator-editorial`, `community-clean`)
4. **Digital Menu Kafe & Warung (`digital_menu`):** Tab kategori menu, status tersedia/habis, dan keranjang belanja langsung terformat ke WhatsApp kasir. (`artisan-coffee`, `warung-fresh`, `bistro-dark`)
5. **Digital CV & Freelancer (`freelancer_cv`):** Profil, status ketersediaan, keahlian, pengalaman, rate card, portofolio, dan unduh CV PDF aman. (`studio-mono`, `creative-grid`)
6. **Mini Product Launch / Promo (`promo_landing`):** Countdown promo, poin keunggulan, *before-after*, pilihan paket hemat, FAQ akordeon, dan formulir order cepat. (`conversion-bold`, `skincare-soft`)

---

## Instalasi & Pengembangan Lokal

### Prasyarat
* PHP 8.3 / 8.4+ dengan ekstensi `pdo_mysql`, `pdo_sqlite`, `gd` (dukungan WebP), `fileinfo`, `mbstring`, `intl`, `bcmath`, `xml`
* Composer terbaru
* Node.js LTS & npm (hanya untuk build Vite lokal)

### Langkah Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
# Untuk dev cepat tanpa MySQL lokal, ubah DB_CONNECTION=sqlite di .env lalu touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

### Akun Demo Hasil Seeder (Environment Lokal)
| Peran | Email | Kata Sandi |
|---|---|---|
| **Admin** | `admin@slira.id` | Sesuai `SEED_ADMIN_PASSWORD` di `.env` (default lokal: `SliraAdmin!2026`) |
| **User Demo** | `demo@slira.id` | `DemoSlira!2026` |
| **Reseller Demo** | `agency@slira.id` | `ResellerSlira!2026` (10 kredit awal) |

### Pengujian & Audit
```bash
php artisan test
php artisan sitemap:generate
npm run build
```

---

## Deployment ke Hostinger Business (Zero-Node)

1. Jalankan di lokal:
   ```bash
   chmod +x deploy/hostinger/build-release.sh
   ./deploy/hostinger/build-release.sh
   ```
2. Unggah isi `dist/hostinger/laravel-app/` ke `/home/uXXXXXXXXX/domains/slira.id/laravel-app/` (di luar `public_html`).
3. Unggah isi `dist/hostinger/public_html/` ke `/home/uXXXXXXXXX/domains/slira.id/public_html/`.
4. Buat file `/home/uXXXXXXXXX/domains/slira.id/laravel-app/.env` dari `.env.example`, isi kredensial MySQL, SMTP Hostinger (`smtp.hostinger.com:465`), Google OAuth, Midtrans, dan atur:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://slira.id
   APP_PUBLIC_PATH=/home/uXXXXXXXXX/domains/slira.id/public_html
   DB_CONNECTION=mysql
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   ```
5. Jalankan via SSH Hostinger di `laravel-app/`:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate --force
   php artisan migrate --force
   php artisan storage:link
   php artisan sitemap:generate
   php artisan optimize
   ```
6. Tambahkan **1 Cron Job** di hPanel Hostinger (*Advanced → Cron Jobs*):
   ```cron
   * * * * * /usr/bin/php /home/uXXXXXXXXX/domains/slira.id/laravel-app/artisan schedule:run >> /dev/null 2>&1
   ```
7. Verifikasi keamanan pasca-deploy: `https://slira.id/.env` dan `https://slira.id/storage/logs/laravel.log` wajib mengembalikan `403` atau `404`.
