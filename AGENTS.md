# AGENTS.md — Master Instructions untuk Antigravity IDE (`slira.id`)

> **Wajib dibaca di setiap awal sesi.** Dokumen ini adalah sumber aturan arsitektur, batasan produksi, standar versi, konvensi kode, dan pemicu skill untuk pengembangan **slira.id — All-in-One Personal & Business Micro-Site Builder**.

---

## 1. Ringkasan Proyek & Peta Dokumen Acuan

**slira.id** adalah platform *micro-site builder* instan berbasis template dengan URL path-based `slira.id/{slug}` untuk 6 kategori halaman (`sales_portfolio`, `event_invitation`, `links_hub`, `digital_menu`, `freelancer_cv`, `promo_landing`).

Sebelum mengubah atau menulis kode apa pun, rujuk dokumen perencanaan resmi berikut:
* `docs/summary.md` — Blueprint konsep awal proyek.
* `docs/PRD.md` — Spesifikasi produk, user flow, 6 kategori halaman, dan model monetisasi.
* `docs/ARCHITECTURE.md` — Stack Pure Laravel, struktur direktori, routing wildcard, OAuth/SMTP, LiteSpeed Cache, dan deploy Hostinger Business.
* `docs/DATABASE.md` — Skema MySQL, composite index, kontrak baku JSON `pages.payload`, dan seeder awal.
* `docs/SECURITY_SEO.md` — Guardrails *reserved slugs*, kompresi WebP aman, anti-spam, OpenGraph, JSON-LD, dan cron `sitemap.xml`.
* `docs/TASKS.md` — Checklist eksekusi bertahap (Fase 1 – Fase 4).
* `docs/MUST_USE_SKILLS.md` — Daftar skill wajib dan repositorinya.
* `docs/DESIGN_SYSTEM.md` — *(Di-generate pada langkah pertama Fase 2 oleh skill `ui-ux-pro-max`)*.

---

## 2. Standar Versi Terbaru (Always Use Latest Stable — Konteks Desember 2026)

Seluruh instalasi dan penulisan kode **wajib** memakai **latest stable version** serta sintaks dokumentasi resmi terbarunya — **dilarang** mengunci versi lama atau menggunakan pola legacy:

* **PHP:** Versi stabil terbaru yang didukung Hostinger Business (**PHP 8.3 / 8.4+**). Gunakan strict typing, PHP Backed Enums, dan constructor property promotion.
* **Laravel:** **Latest stable (Laravel 13+)** diinstal baru via Composer tanpa pin versi lama.
  * Konfigurasi routing, middleware, exception, dan `APP_PUBLIC_PATH` dilakukan di **`bootstrap/app.php`** (bukan `Http/Kernel.php`).
  * Penjadwalan cron dilakukan di **`routes/console.php`** via `Schedule::...` (bukan `Console/Kernel.php`).
  * Casting atribut Model menggunakan method `protected function casts(): array`.
* **Frontend Stack:** **Pure Laravel (Blade + Tailwind CSS v4+ + Alpine.js v3+)**.
  * **Tailwind CSS v4+:** Wajib konfigurasi **CSS-first** (`@import "tailwindcss";` dan `@theme { ... }` di `resources/css/app.css`) dengan `@tailwindcss/vite` di `vite.config.js`. Jangan buat `tailwind.config.js` atau `postcss.config.js`.
  * **Alpine.js v3+:** Dibundel lewat Vite untuk interaktivitas lokal (kalkulator cicilan, keranjang WA, countdown, salin rekening, live preview dashboard). **Dilarang** memasang React/Vue/Inertia/Next.js/Nuxt atau arsitektur SPA.
* **Package Pendukung (Latest Stable):**
  * `laravel/breeze` (Blade stack) + `laravel/socialite` (`Login with Google`)
  * `intervention/image-laravel` (v3/v4 API modern: `Image::read()->scaleDown()->toWebp()`, bukan `Image::make()`)
  * `spatie/laravel-sitemap` (generasi berbasis model `Sitemapable` via Artisan scheduler, tanpa crawler headless browser)

---

## 3. Batasan Keras Infrastruktur Hostinger Business

Setiap keputusan desain dan implementasi wajib menghormati batasan shared hosting produksi berikut:

1. **Zero Node.js Standby di Server Produksi:**
   * Node.js/Vite **hanya** digunakan saat build lokal atau CI (`npm run build`) menghasilkan aset statis di `public/build/` (`public_html/build/`).
   * Dilarang merancang fitur yang membutuhkan Node.js server, SSR runtime, Puppeteer/Chrome headless, atau WebSocket daemon di server produksi.
2. **Dilarang Menyimpan File Media/Arsip Berukuran Besar di Server:**
   * Seluruh gambar unggahan user **wajib** divalidasi MIME-nya, ditolak jika SVG, di-re-encode ke `.webp` via `intervention/image-laravel`, dan dibatasi **maksimal 250 KB/file**.
   * File CV PDF (`freelancer_cv`) dibatasi maksimal **2 MB** dengan verifikasi magic bytes `%PDF`.
   * **Dilarang** mengizinkan upload video, audio bebas berukuran besar, atau file arsip `.zip`/`.rar` dari user ke disk Hostinger (video menggunakan embed YouTube; audio undangan memakai pustaka preset ringan).
3. **Driver MySQL Penuh (Tanpa Ketergantungan Redis/Supervisor):**
   * Wajib `SESSION_DRIVER=database`, `CACHE_STORE=database`, dan `QUEUE_CONNECTION=database`.
   * Seluruh tugas periodik dan antrean dijalankan melalui 1 Cron Job Hostinger `* * * * * php artisan schedule:run`.
4. **Struktur Folder Produksi & LiteSpeed Cache:**
   * Core Laravel berada di `laravel-app/` sejajar dengan `public_html/` (bukan di dalam `public_html/`), dengan `APP_PUBLIC_PATH` dan `php artisan storage:link`.
   * Rute wildcard `GET /{slug}` selalu berada di posisi **paling bawah** `routes/web.php` dan wajib mematuhi `config/reserved_slugs.php`.
   * Gunakan header LiteSpeed Cache secara aman (jangan pernah men-cache rute terautentikasi/CSRF privat; `?to=Nama+Tamu` dirender di klien dengan Alpine `x-text`).

---

## 4. Konvensi Penulisan Kode Laravel Terbaru

1. **Validasi Wajib di `FormRequest`:** Controller tetap tipis; seluruh aturan validasi, normalisasi slug/nomor WA, `NotReservedSlug`, `SafeExternalUrl`, dan `NoBannedWords` diletakkan di `app/Http/Requests/*`.
2. **Pencegahan N+1 Query (Eager Loading Wajib):**
   * Gunakan `with(...)`, `withCount(...)`, dan `withSum(...)` pada seluruh query daftar.
   * `Model::preventLazyLoading(! app()->isProduction())` wajib aktif agar N+1 langsung gagal saat development & testing.
   * Gunakan composite index yang terdokumentasi di `docs/DATABASE.md` dan hindari query di dalam loop Blade.
3. **Komponen Blade & Isolasi Multi-Template:**
   * Gunakan komponen Blade `<x-...>` (`resources/views/components/`) untuk elemen UI reusable dan SEO (`<x-seo-head>`, `<x-json-ld>`).
   * Seluruh template publik micro-site diisolasi di `resources/views/templates/{type}/{theme}.blade.php` dan didaftarkan di `config/templates.php`.
4. **Sanitasi Output & Keamanan Ketat:**
   * **Wajib** `{{ $var }}` untuk seluruh data user (`pages.payload`, `page_submissions`, `title`, `meta_description`). **Dilarang** `{!! !!}` pada UGC dan **dilarang** `x-html` di Alpine.js.
   * Seluruh operasi akses/ubah/hapus resource user wajib dilindungi Laravel `Policy` (`PagePolicy`, `PageSubmissionPolicy`) untuk mencegah IDOR.
   * Webhook pembayaran wajib diverifikasi signature-nya (`hash_equals`) dan bersifat *idempotent* dalam `DB::transaction()`.
5. **Pengujian & Prinsip Kesederhanaan (`ponytail`):**
   * Tulis solusi paling ringkas yang tuntas menangani edge case keamanan dan data tanpa abstraksi/boilerplate berlebih.
   * Setiap fitur non-trivial (routing slug, upload WebP, anti-spam submission, webhook payment, policy otorisasi) wajib disertai Feature Test yang lulus via `php artisan test`.

---

## Skill Usage Rules
- Always follow `ponytail` and `superpowers` workflows before writing production code.
- Run `ui-ux-pro-max` first to generate `DESIGN_SYSTEM.md` for main app layouts; use `frontend-design` when creating distinct public microsite templates in `resources/views/templates/`.
- Apply `laravel/boost` and `laravel-best-practices` for all migrations, controllers, FormRequests, and Blade components.
- Run `differential-review` on all user-generated content (forum threads, replies, JSON payloads) and image upload handlers.
- Apply `seo-audit` and `schema-markup` on all public-facing Blade layouts.

> **Catatan Konteks `slira.id`:** Pada aturan `differential-review`, fokus audit UGC mencakup seluruh `pages.payload` (JSON 6 kategori halaman), `page_submissions` (RSVP/ucapan undangan, request penawaran, order cepat), query personalisasi `?to=`, serta handler upload gambar WebP & CV PDF.
