# Project 1: All-in-One Personal & Business Micro-Site Builder (slira.id)

## 1. Konsep & Value Proposition
Platform pembuatan halaman web instan berbasis template tanpa perlu kemampuan *coding*. Pengguna cukup memilih kategori halaman, memilih desain template, mengisi form konten, dan langsung mendapatkan tautan publik siap sebar dengan format *path-based URL* (`slira.id/{slug}`).

* **Domain Resmi:** `slira.id`
* **Target Pasar Utama:** Tenaga penjual (sales), calon pengantin, pelaku UMKM, pengurus komunitas/rumah ibadah (seperti masjid), dan pekerja lepas (*freelancer*).
* **Keunggulan Teknis:** Dirender sebagai HTML murni dari server (**Pure Laravel Blade**) sehingga sangat cepat di perangkat seluler, ramah SEO, dan langsung menghasilkan *preview* kartu gambar/judul (OpenGraph) saat tautan dibagikan ke WhatsApp, Instagram, atau Telegram.

---

## 2. Kategori Tipe UI (Page Types)

### A. Sales & Agent Digital Card (`type: sales_portfolio`)
Dirancang khusus untuk sales mobil/motor, agen properti, agen asuransi, hingga distributor B2B.
* **Komponen Utama:**
  * Foto profil profesional, nama lengkap, jabatan, nama perusahaan/dealer, dan lencana terverifikasi (*verified badge*) opsional.
  * Katalog produk/unit yang dijual (galeri foto, harga mulai dari, spesifikasi singkat, label promo/stok tersedia).
  * Kalkulator simulasi cicilan sederhana (berbasis Alpine.js) atau tombol *Request Penawaran*.
  * Tombol *Floating WhatsApp* dengan pesan otomatis (contoh: *"Halo Pak Budi, saya tertarik dengan unit..."*) dan tombol *Save Contact (.vcf)* agar nomor sales langsung tersimpan di kontak HP calon pembeli.

### B. Undangan Pernikahan & Acara Digital (`type: event_invitation`)
Fokus pada tampilan visual elegan, animasi halus, dan kemudahan tamu mengakses lokasi acara.
* **Komponen Utama:**
  * Layar pembuka (*Cover*) dengan nama tamu personalisasi melalui parameter URL (`?to=Nama+Tamu`).
  * Profil mempelai, hitung mundur (*countdown timer*), jadwal akad & resepsi, serta integrasi peta navigasi (Google Maps).
  * Galeri foto/video *pre-wedding* dan pemutar musik latar (*background audio*).
  * Fitur buku tamu/ucapan, konfirmasi kehadiran (RSVP), serta fitur *Amplop Digital* (salin nomor rekening / QRIS).

### C. Smart Links & Organization Hub (`type: links_hub`)
Halaman pengganti website utama untuk brand rintisan/UMKM yang belum punya website, kreator konten, komunitas, hingga organisasi sosial seperti **akun masjid**.
* **Komponen Utama:**
  * Header identitas (logo brand/masjid, deskripsi singkat, alamat, dan jam operasional).
  * Daftar tombol tautan kustom (Order via WhatsApp, Shopee/Tokopedia, Lokasi Maps, Media Sosial).
  * **Modul Khusus Organisasi/Masjid:** Jadwal kajian/kegiatan rutin, pengumuman singkat, dan kotak infaq/donasi digital (QRIS & nomor rekening yayasan).
  * **Modul Khusus UMKM:** Katalog mini produk unggulan dan testimoni pelanggan.

### D. Digital Menu & Katalog Kafe/Warung (`type: digital_menu`)
Solusi QR Menu instan untuk bisnis kuliner tanpa perlu aplikasi kasir rumit.
* **Komponen Utama:**
  * Daftar menu dikelompokkan per kategori (Makanan, Minuman, Paket Hemat) lengkap dengan foto dan harga.
  * Fitur keranjang belanja sederhana (*Add to Cart* via Alpine.js) yang otomatis menyusun daftar pesanan menjadi teks terstruktur dan mengirimkannya langsung ke WhatsApp kasir.

### E. Digital CV & Freelancer Showcase (`type: freelancer_cv`)
Portofolio ringkas bagi pekerja lepas (desainer, fotografer, programmer, MC) untuk dilampirkan saat melamar proyek.
* **Komponen Utama:**
  * Ringkasan keahlian (*skills*), pengalaman kerja, dan daftar layanan (*rate card* singkat).
  * Galeri hasil karya (*case study* atau tautan proyek) dan tombol unduh CV format PDF.

### F. Mini Product Launch / Campaign Page (`type: promo_landing`)
Satu halaman penjualan terfokus (*single-product landing page*) untuk penjual online yang beriklan di Meta Ads atau TikTok Ads.
* **Komponen Utama:**
  * Headline penawaran utama, poin keunggulan produk, perbandingan sebelum-sesudah, timer diskon terbatas, dan formulir pemesanan cepat.

---

## 3. Arsitektur Teknis (Pure Laravel di Hostinger Business)

* **Tech Stack:** **Pure Laravel (Blade + Tailwind CSS + Alpine.js)** — tanpa SPA/Node SSR, kompatibel penuh dengan **LiteSpeed Cache** bawaan Hostinger Business.
* **Sistem Autentikasi (`Laravel Breeze` + `Socialite`):**
  * Registrasi dan login satu klik menggunakan **Google OAuth (`Login with Google`)** maupun email standar (SMTP gratis Hostinger).
  * Konfigurasi `SESSION_DRIVER=database` dan `CACHE_STORE=database` di MySQL.
* **Strategi Routing (Path-Based):**
  * Menggunakan satu domain utama dengan struktur path: `slira.id/{slug}` (contoh: `slira.id/budi-toyota`, `slira.id/masjid-al-ikhlas`, `slira.id/romeo-juliet`).
  * Menghindari *wildcard subdomain* agar tidak terkendala sertifikat SSL manual.
  * Validasi ketat terhadap *reserved slugs* (`admin`, `login`, `register`, `dashboard`, `pricing`, `api`, `templates`, `storage`).
* **Arsitektur Multi-Template Blade:**
  * Setiap template disimpan sebagai file terpisah di `resources/views/templates/{type}/{theme}.blade.php` sehingga puluhan desain berbeda dapat ditambahkan tanpa mengganggu logika inti.

---

## 4. Skema Database Inti (MySQL)

1. **`users`**: `id`, `name`, `email`, `google_id`, `avatar`, `password`, `role` (`user`, `reseller`, `admin`), `timestamps`.
2. **`pages`**:
   * `id`, `user_id`, `slug` (Unique Index), `type` (`sales_portfolio`, `event_invitation`, `links_hub`, `digital_menu`, `freelancer_cv`, `promo_landing`).
   * `theme` (nama file template Blade).
   * `title`, `meta_description`, `og_image` (untuk SEO & *preview* WhatsApp).
   * `payload` (tipe `JSON` — menyimpan seluruh teks, daftar produk, link, warna tema, dan pengaturan modul).
   * `is_active` (boolean), `expires_at` (nullable, untuk paket *pay-per-event* seperti undangan), `timestamps`.
3. **`page_analytics`**: `id`, `page_id`, `date`, `views_count`, `wa_clicks_count` (agregasi harian agar tabel tetap ringan).
4. **`transactions`**: `id`, `user_id`, `page_id`, `plan_type`, `amount`, `payment_status`, `payment_gateway_ref`, `timestamps`.

---

## 5. Optimasi Media, Monetisasi, & Roadmap MVP

* **Optimasi Penyimpanan Media:** Semua unggahan foto profil, produk sales, dan galeri undangan otomatis dikompresi dan dikonversi ke format **WebP** menggunakan `intervention/image` (batas maksimal 250 KB per file).
* **Model Monetisasi Hybrid:**
  * **Freemium (Gratis Selamanya):** Untuk *Links Hub* dasar dengan *watermark* platform dan batas item.
  * **Pay-Per-Event (Sekali Bayar Rp 49.000 – Rp 99.000):** Untuk *Undangan Pernikahan* dan *Promo Landing Page* (masa aktif 6–12 bulan).
  * **Langganan Bulanan/Tahunan (Rp 39.000/bulan atau Rp 299.000/tahun):** Untuk *Sales Portfolio*, *Digital Menu*, dan *UMKM Pro* (bebas watermark, statistik klik WA, katalog lebih banyak).
  * **Paket Reseller / Agency:** Kredit pembuatan halaman harga grosir untuk *Wedding Organizer* atau percetakan undangan.
* **Roadmap Eksekusi MVP (4 Minggu):**
  * **Minggu 1:** Setup Pure Laravel, Google Socialite Auth, *path router* `/{slug}`, dan skema database JSON.
  * **Minggu 2:** Bangun mesin renderer template dan 3 template pertama untuk kategori prioritas (*Sales Portfolio*, *Undangan Nikah*, *Links Hub*).
  * **Minggu 3:** Bangun *Form Builder* interaktif di dashboard user (dengan *live preview* Alpine.js) + kompresi gambar otomatis.
  * **Minggu 4:** Integrasi payment gateway lokal (Midtrans/Xendit/Mayar) dan ekspansi hingga 15–20 desain template.