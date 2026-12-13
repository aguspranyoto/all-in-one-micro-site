# Design System — slira.id

> Dihasilkan melalui skill `ui-ux-pro-max` (verified palette, typography, dan UX guidelines) serta disesuaikan untuk arsitektur **Pure Laravel Blade + Tailwind CSS v4 (CSS-first `@theme`) + Alpine.js v3** dengan standar aksesibilitas **WCAG 2.1 AA** dan pendekatan **Mobile-First**.

---

## 1. Prinsip Identitas Visual

* **Karakter Platform:** Modern, profesional, ramah UMKM & kreator Indonesia, cepat dipahami dalam satu pandangan, dan *light-mode first* untuk keterbacaan optimal di layar ponsel luar ruangan.
* **Pemisahan Tegas Platform vs Template Publik:**
  * **Antarmuka Platform (`layouts/marketing.blade.php`, `layouts/app.blade.php`, `layouts/admin.blade.php`, Auth):** Menggunakan sistem desain terpadu di bawah ini (Trust Blue + Warm Slate + High-Contrast Burnt Orange CTA).
  * **Template Micro-Site Publik (`resources/views/templates/{type}/{theme}.blade.php`):** Menggunakan layout ringan `layouts/microsite.blade.php` dengan estetika khas per tema (18 desain unik yang dirancang memakai skill `frontend-design`) agar setiap micro-site terasa seperti situs khusus, bukan cetakan dashboard.

---

## 2. Palet Warna & Token Semantik (WCAG 2.1 AA Verified)

| Token CSS (`@theme`) | Hex | Peran & Kontras |
|---|---|---|
| `--color-brand-600` (Primary) | `#2563EB` | Aksi utama, tautan aktif, ring fokus (rasio 5.17:1 terhadap `#FFFFFF`) |
| `--color-brand-700` (Primary Hover) | `#1D4ED8` | Hover/active tombol utama (rasio 6.70:1 terhadap `#FFFFFF`) |
| `--color-brand-50` (Primary Soft) | `#EFF6FF` | Latar badge aktif, item navigasi terpilih |
| `--color-cta-600` (Accent CTA) | `#C2410C` | Tombol konversi unggulan / upgrade paket (rasio 5.18:1 terhadap `#FFFFFF`) |
| `--color-cta-500` (Accent Highlight) | `#EA580C` | Ikon aksen & sorotan grafis |
| `--color-canvas` (Background) | `#F8FAFC` | Latar belakang utama halaman & workspace dashboard |
| `--color-surface` (Card) | `#FFFFFF` | Kartu, panel formulir, modal, tabel |
| `--color-surface-muted` | `#F1F5F9` | Latar input sekunder, baris header tabel, chip nonaktif |
| `--color-ink` (Foreground) | `#0F172A` | Judul utama & teks primer (rasio > 15:1 di atas `#FFFFFF`) |
| `--color-ink-secondary` | `#334155` | Teks isi paragraf & label formulir |
| `--color-ink-muted` | `#475569` | Teks pembantu, keterangan waktu, metadata (rasio > 7:1 di atas `#FFFFFF`) |
| `--color-line` (Border) | `#E2E8F0` | Garis pemisah kartu, input, dan tabel |
| `--color-success-600` | `#059669` | Status aktif, transaksi lunas, validasi slug tersedia |
| `--color-warning-600` | `#B45309` | Peringatan masa berlaku, status menunggu pembayaran |
| `--color-danger-600` | `#DC2626` | Error validasi, suspend/takedown, hapus permanen |

---

## 3. Tipografi & Skala Teks

* **Font Utama (Heading & Body):** `Plus Jakarta Sans` (beban `400`, `500`, `600`, `700`, `800`) — keterbacaan tinggi untuk teks Bahasa Indonesia pada layar mobile maupun dashboard padat data.
* **Font Monospace (Slug URL & Kode Transaksi):** `JetBrains Mono` / `ui-monospace` — memperjelas pratinjau alamat `slira.id/{slug}` dan referensi invoice.

| Tingkat | Ukuran Mobile / Desktop | Line-Height | Weight | Penggunaan |
|---|---|---|---|---|
| Display Hero (`h1` Marketing) | `2rem` (32px) / `3.25rem` (52px) | `1.12` | `800` | Headline utama landing page (tepat 1 `<h1>` per halaman) |
| Page Title (`h1` Dashboard) | `1.5rem` (24px) / `1.875rem` (30px) | `1.25` | `700` | Judul utama halaman dashboard/admin |
| Section Title (`h2`) | `1.25rem` (20px) / `1.5rem` (24px) | `1.3` | `700` | Judul seksi fitur, pricing, grup form |
| Card Title (`h3`) | `1.0625rem` (17px) | `1.4` | `600` | Nama kartu micro-site, paket harga, item |
| Body | `0.9375rem` – `1rem` (15–16px) | `1.6` | `400` | Paragraf utama (panjang baris ideal ≤ 75 karakter) |
| Label & UI Control | `0.875rem` (14px) | `1.4` | `500–600` | Label form, item navigasi, teks tombol |
| Helper / Caption | `0.75rem` – `0.8125rem` (12–13px) | `1.4` | `400–500` | Teks pembantu di bawah input, badge status |

---

## 4. Spasi, Radius, Elevasi & Target Sentuh

* **Grid & Container:** Maksimal `max-w-7xl` (`80rem`) untuk marketing, `max-w-6xl` untuk area kerja dashboard, dan `max-w-xl` (480–560px) untuk mayoritas template micro-site mobile-first.
* **Border Radius:**
  * `--radius-card`: `1rem` (`16px`) untuk kartu utama dan panel editor.
  * `--radius-control`: `0.625rem` (`10px`) untuk tombol, input, dan dropdown.
  * `--radius-badge`: `9999px` untuk status pill.
* **Elevasi:** Border tipis `1px solid #E2E8F0` dipadu bayangan halus (`0 1px 2px rgba(15, 23, 42, 0.05)`) untuk kartu datar; bayangan melayang lembut (`0 12px 28px -8px rgba(15, 23, 42, 0.12)`) khusus untuk modal dan sticky bar.
* **Standar Sentuh & Navigasi:**
  * Seluruh tombol dan tautan interaktif di mobile wajib memiliki tinggi minimal **`44px`** (`min-h-[44px]`).
  * Jarak antar tombol sentuh bersebelahan minimal **`8px`** (`gap-2`).
  * Fokus keyboard selalu terlihat (`focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2`).
  * Patuh `@media (prefers-reduced-motion: reduce)` dengan mematikan transisi dan animasi dekoratif.

---

## 5. Pola Komponen Blade Inti (`resources/views/components/`)

1. **`<x-seo-head>`:** Meta title, description, canonical tanpa query string, dynamic robots (`index, follow` / `noindex, nofollow`), OpenGraph lengkap (WhatsApp/Telegram preview), dan Twitter Card.
2. **`<x-json-ld>`:** Structured data JSON-LD dinamis ter-escape aman (`JSON_HEX_TAG`).
3. **`<x-button>`:** Varian `primary`, `cta`, `secondary`, `ghost`, `danger`; ukuran `sm`, `md`, `lg`; mendukung `href` (tag `<a>`) atau `<button>`.
4. **`<x-card>`:** Kontainer putih dengan border halus, padding responsif, dan slot opsional `header` / `footer`.
5. **`<x-badge>`:** Varian status semantik (`neutral`, `brand`, `success`, `warning`, `danger`) dengan warna dan teks jelas (tidak bergantung pada warna saja).
6. **`<x-alert>`:** Notifikasi umpan balik & ringkasan error validasi dengan `role="alert"` dan ikon SVG.
7. **`<x-modal>`:** Dialog interaktif Alpine.js dengan `aria-modal="true"`, tutup via `Escape`, dan backdrop klik.
8. **`<x-empty-state>`:** Ilustrasi ikon SVG, judul jelas, penjelasan ringkas, dan tombol CTA langsung.
9. **`<x-watermark-footer>`:** Footer resmi `Dibuat dengan slira.id` untuk halaman `plan_tier = free` serta tautan kecil "Laporkan halaman ini" yang membuka modal pelaporan publik.

---

## 6. Aturan Formulir & Umpan Balik

* **Label Terlihat:** Jangan pernah memakai `placeholder` sebagai pengganti `<label>`.
* **Preservasi Input:** Selalu gunakan `old(...)` atau Alpine state yang dipertahankan agar input pengguna tidak hilang saat validasi gagal.
* **Ringkasan + Error Inline:** Tampilkan ringkasan error yang fokus di atas form (jika ada) sekaligus pesan error spesifik tepat di bawah field terkait.
* **Ikonografi:** Gunakan ikon SVG garis tipis yang bersih (gaya Lucide/Heroicons, `stroke-width="1.75"`, `aria-hidden="true"` pada ikon dekoratif); dilarang memakai emoji sebagai ikon UI platform.
