# Pre-Execution Documentation Generation Instructions

Baca file `docs/summary.md` dan `docs/MUST_USE_SKILLS.md` yang ada di repositori ini.
Sebelum menulis kode aplikasi apa pun, buat 6 file dokumentasi perencanaan proyek berikut secara lengkap, terstruktur, dan siap dijadikan acuan eksekusi:

1. `docs/PRD.md`
2. `docs/ARCHITECTURE.md`
3. `docs/DATABASE.md`
4. `docs/SECURITY_SEO.md`
5. `docs/TASKS.md`
6. `AGENTS.md` (simpan di root repositori sebagai file konteks utama untuk Antigravity IDE)

---

## Batasan Lingkungan Produksi & Standar Versi (Wajib Dipatuhi di Seluruh Dokumen)

* **Always Use Latest Stable Versions (Konteks Waktu: Desember 2026):**
  * Gunakan **latest stable version** dari **Laravel** (instalasi baru via Composer tanpa mengunci versi lama), **PHP** terbaru yang didukung Hostinger Business (PHP 8.3/8.4+), **Tailwind CSS** versi terbaru (v4+ CSS-first configuration), **Alpine.js** terbaru, serta versi stabil terbaru untuk seluruh package pendukung (`laravel/breeze`, `laravel/socialite`, `intervention/image`, `spatie/laravel-sitemap`).
  * Pastikan seluruh sintaks, struktur folder, dan konfigurasi mengikuti dokumentasi resmi versi terbaru masing-masing tool tersebut.
* **Tech Stack:** Pure Laravel (Blade + Tailwind CSS + Alpine.js) tanpa SPA atau Node.js SSR.
* **Hosting:** Hostinger Business (MySQL terbaru, LiteSpeed Cache, tanpa proses Node.js *standby* di server produksi).
* **Autentikasi:** Laravel Breeze (Blade) + Laravel Socialite (`Login with Google`) dengan `SESSION_DRIVER=database` dan `CACHE_STORE=database`.
* **Skill Compliance:** Ikuti seluruh aturan dari `docs/MUST_USE_SKILLS.md`, termasuk menjadwalkan pembuatan `docs/DESIGN_SYSTEM.md` menggunakan skill `ui-ux-pro-max` pada langkah pertama Fase Frontend di `docs/TASKS.md`.
* **Bahasa:** Tulis seluruh isi dokumen dalam bahasa Indonesia yang teknis, spesifik, dan langsung dapat dieksekusi tahap demi tahap.

---

## Struktur Folder Target

```text
root-project/
├── AGENTS.md                  # Instruksi utama & aturan skill untuk Antigravity IDE
└── docs/
    ├── summary.md             # Blueprint awal proyek
    ├── MUST_USE_SKILLS.md     # Daftar skill wajib & aturan pemicu
    ├── PRD.md                 # Product Requirements Document
    ├── ARCHITECTURE.md        # Arsitektur Pure Laravel & panduan deploy Hostinger
    ├── DATABASE.md            # Skema tabel MySQL & kontrak struktur JSON
    ├── SECURITY_SEO.md        # Guardrails keamanan, anti-spam, & technical SEO
    ├── TASKS.md               # Checklist eksekusi bertahap per fase
    └── DESIGN_SYSTEM.md       # Di-generate otomatis oleh skill `ui-ux-pro-max` saat fase UI
```

---

## Spesifikasi Detail 6 File yang Harus Dihasilkan

### 1. `docs/PRD.md` (Product Requirements Document)
* Tujuan produk, target pengguna, dan batasan ruang lingkup MVP (*in-scope* vs *out-of-scope*).
* Alur pengguna (*user flow*) untuk pengunjung publik, pengguna terautentikasi, dan admin/moderator.
* Spesifikasi lengkap setiap modul fitur sesuai `docs/summary.md` (termasuk struktur kategori halaman/konten dan aturan paket gratis vs berbayar/monetisasi).

### 2. `docs/ARCHITECTURE.md` (Technical & Deployment Blueprint)
* Konfigurasi stack **Pure Laravel (latest) + Blade + Tailwind CSS (latest) + Alpine.js (latest)** serta struktur direktori `app/`, `routes/`, dan `resources/views/`.
* Desain routing lengkap (termasuk posisi wildcard route agar tidak bentrok dengan rute sistem).
* Alur autentikasi **Google OAuth (`Laravel Socialite`)** beserta fallback email SMTP Hostinger.
* Strategi optimasi performa (*LiteSpeed Cache*, `SESSION_DRIVER=database`, `CACHE_STORE=database`) dan struktur folder deployment di Hostinger Business (`laravel-app` sejajar dengan `public_html` + `php artisan storage:link`).

### 3. `docs/DATABASE.md` (MySQL Schema & JSON Contracts)
* Daftar lengkap tabel MySQL, kolom, tipe data, *foreign key*, dan *composite index* untuk mencegah *slow query*.
* Kontrak struktur baku untuk setiap kolom bertipe `JSON` (termasuk skema `payload` dinamis jika relevan dengan `docs/summary.md`).
* Rancangan *database seeder* awal (kategori default, akun admin, dan data sampel).

### 4. `docs/SECURITY_SEO.md` (Guardrails, Anti-Spam & Search Optimization)
* Daftar *reserved slugs* yang dilarang digunakan oleh pengguna (`admin`, `login`, `register`, `dashboard`, `forum`, `mods`, `api`, `storage`, dll.).
* Keamanan unggahan media (validasi MIME type, batas ukuran file, dan konversi otomatis ke `.webp` via `intervention/image` versi terbaru).
* Pertahanan anti-spam pada form publik dan interaksi komunitas (middleware `throttle`, validasi kata terlarang di `FormRequest`, dan pembatasan tautan eksternal untuk akun baru).
* Standar meta tag SEO dinamis, OpenGraph (*preview* WhatsApp/Telegram), *JSON-LD Schema* (`Article`, `QAPage`), serta jadwal *cron job* generasi `sitemap.xml`.

### 5. `docs/TASKS.md` (Phased Execution Checklist)
* Pemecahan pengerjaan menjadi fase berurutan menggunakan format checkbox (`- [ ]`):
  * **Fase 1:** Inisialisasi proyek Laravel versi terbaru, konfigurasi database, Google Socialite Auth, dan migrasi tabel.
  * **Fase 2:** Jalankan skill `ui-ux-pro-max` untuk menghasilkan `docs/DESIGN_SYSTEM.md` serta komponen layout utama (menggunakan Tailwind CSS versi terbaru).
  * **Fase 3:** Implementasi fitur inti dan halaman publik (gunakan skill `frontend-design` jika proyek membutuhkan variasi template publik yang berbeda-beda).
  * **Fase 4:** Implementasi panel admin/moderasi, audit keamanan (`differential-review`), audit SEO (`seo-audit`), dan persiapan deployment ke Hostinger Business.

### 6. `AGENTS.md` (Master Agent Instructions di Root Repositori)
* Ringkasan arsitektur proyek dan standar penggunaan **latest stable version** (Laravel, PHP, Tailwind CSS, Alpine.js) yang wajib dibaca di setiap awal sesi Antigravity IDE.
* Batasan keras infrastruktur Hostinger Business (tanpa proses Node.js server *standby*, tanpa menyimpan file arsip berukuran besar secara langsung di server).
* Konvensi penulisan kode Laravel terbaru (wajib `FormRequest`, *eager loading* Eloquent untuk mencegah N+1 query, komponen Blade `<x-...>`, dan sanitasi output).
* Salinan lengkap aturan pemicu skill dari `docs/MUST_USE_SKILLS.md`.

---

## Instruksi Eksekusi Sekarang
Mulai buat keenam file tersebut secara berurutan sekarang berdasarkan konteks dari `docs/summary.md` dan `docs/MUST_USE_SKILLS.md`. Jangan membuat kode aplikasi (`app/`, `routes/`, `resources/`) sebelum seluruh file dokumentasi di atas selesai dibuat dan dikonfirmasi.