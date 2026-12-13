# Product Requirements Document (PRD) — slira.id

> **Produk:** slira.id — All-in-One Personal & Business Micro-Site Builder  
> **Versi Dokumen:** 1.0 (Pre-Execution Baseline)  
> **Target Waktu Rilis MVP:** 4 Minggu  
> **Stack Target:** Pure Laravel (Latest Stable, Laravel 13+ / PHP 8.3+) + Blade + Tailwind CSS v4+ + Alpine.js v3+ di Hostinger Business  

---

## 1. Ringkasan Eksekutif & Tujuan Produk

**slira.id** adalah platform *micro-site builder* instan berbasis template yang memungkinkan individu, pelaku UMKM, tenaga penjual, calon pengantin, kreator, pekerja lepas, hingga pengurus organisasi/rumah ibadah (seperti masjid) membuat halaman web publik siap pakai tanpa menulis kode.

Setiap halaman langsung diterbitkan pada URL berbasis path `https://slira.id/{slug}` (contoh: `slira.id/budi-toyota`, `slira.id/masjid-al-ikhlas`, `slira.id/romeo-juliet`), dirender sebagai HTML murni dari server (**Server-Side Rendered Pure Blade**) agar:
1. Memuat sangat cepat di jaringan seluler Indonesia (target LCP < 2,0 detik di 4G).
2. Ramah mesin pencari (SEO *out-of-the-box*) dengan HTML semantik dan JSON-LD dinamis.
3. Menghasilkan *rich preview* OpenGraph (judul, deskripsi, gambar thumbnail) secara akurat ketika dibagikan ke WhatsApp, Instagram Bio, Facebook, dan Telegram.

### Metrik Keberhasilan MVP (KPI)
| Metrik | Target 90 Hari Pasca-Rilis |
|---|---|
| Waktu dari daftar hingga halaman publik aktif (*Time to First Publish*) | < 5 menit |
| Skor Lighthouse Mobile pada halaman publik `/{slug}` | Performance ≥ 90, SEO ≥ 95 |
| Tingkat konversi *Free* ke paket berbayar (*Pay-Per-Event* / *Pro*) | ≥ 5% dari user aktif |
| Ketersediaan layanan (*uptime*) pada Hostinger Business | ≥ 99,5% |

---

## 2. Target Pengguna & Persona Utama

| Persona | Kebutuhan Utama | Tipe Halaman Utama |
|---|---|---|
| **Sales & Agen** (mobil, motor, properti, asuransi, distributor B2B) | Kartu nama digital profesional, katalog unit/produk, simulasi cicilan cepat, tombol WhatsApp otomatis, dan simpan kontak `.vcf`. | `sales_portfolio` |
| **Calon Pengantin & Event Organizer** | Undangan digital elegan dengan personalisasi nama tamu (`?to=`), peta lokasi, galeri, musik latar, RSVP/ucapan, dan amplop digital (rekening/QRIS). | `event_invitation` |
| **UMKM, Kreator & Pengurus Masjid/Komunitas** | Pengganti website sederhana berisi profil, jam operasional, kumpulan tautan, katalog mini, jadwal kajian/kegiatan, dan kotak infaq/donasi digital. | `links_hub` |
| **Pemilik Kafe, Resto & Warung** | QR Menu digital tanpa aplikasi POS rumit, dikelompokkan per kategori dengan keranjang belanja ringan yang mengirim pesanan terformat ke WhatsApp kasir. | `digital_menu` |
| **Pekerja Lepas (*Freelancer*)** | Portofolio & CV ringkas (keahlian, pengalaman, *rate card*, galeri karya, tautan unduh PDF) untuk melamar proyek/klien. | `freelancer_cv` |
| **Advertiser / Penjual Online (Meta & TikTok Ads)** | *Single-product landing page* fokus konversi dengan headline penawaran, *before-after*, timer promo, dan form order cepat. | `promo_landing` |
| **Reseller / Agency** (Wedding Organizer, percetakan undangan) | Pembelian kredit pembuatan halaman harga grosir untuk dikelola atas nama klien. | Semua tipe (prioritas `event_invitation`) |

---

## 3. Ruang Lingkup Produk (In-Scope vs Out-of-Scope)

### In-Scope (MVP — 4 Minggu)
1. **Landing Page Platform (`slira.id`)**: Penjelasan produk, katalog preview template publik (`/templates`), tabel harga (`/pricing`), dan CTA registrasi cepat.
2. **Autentikasi & Akun**:
   * Registrasi & login 1 klik via **Google OAuth (`Laravel Socialite`)**.
   * Fallback registrasi, login, reset password, dan verifikasi email standar via **Laravel Breeze (Blade)** + SMTP Hostinger.
   * Peran pengguna: `user`, `reseller`, `admin`.
3. **Engine Micro-Site & Multi-Template Blade**:
   * Routing path-based `slira.id/{slug}` dengan proteksi ketat *reserved slugs*.
   * Dukungan penuh untuk seluruh 6 kategori tipe halaman (`sales_portfolio`, `event_invitation`, `links_hub`, `digital_menu`, `freelancer_cv`, `promo_landing`), dengan prioritas peluncuran 3 kategori pertama pada Minggu 2 dan ekspansi 15–20 desain template pada Minggu 4.
4. **Dashboard & Form Builder Interaktif**:
   * CRUD halaman (buat, edit, ganti template, aktif/nonaktifkan, hapus).
   * Form builder dinamis per tipe halaman dengan *live preview* responsif berbasis **Alpine.js** (tanpa reload halaman).
   * Upload gambar dengan validasi ketat dan konversi otomatis ke `.webp` (maks. 250 KB/file via `intervention/image`).
   * Download kontak `.vcf` (untuk `sales_portfolio`) dan generator QR Code ringan untuk tautan halaman (terutama `digital_menu` & `links_hub`).
5. **Interaksi Pengunjung & Analitik Harian**:
   * Pencatatan agregat harian: `views_count` dan `wa_clicks_count` per halaman.
   * Buku tamu/ucapan & RSVP (`event_invitation`), form *Request Penawaran* (`sales_portfolio`), dan form order cepat (`promo_landing`) dengan moderasi pemilik halaman & anti-spam.
6. **Monetisasi & Payment Gateway Lokal**:
   * Integrasi 1 payment gateway lokal (Midtrans / Xendit / Mayar — arsitektur *driver-based* agar mudah diganti, default MVP: Midtrans Snap / Mayar Webhook).
   * Aktivasi otomatis paket *Pay-Per-Event*, langganan bulanan/tahunan, dan pembelian kredit reseller melalui webhook terverifikasi.
7. **Panel Admin & Moderasi**:
   * Ringkasan metrik (total user, halaman aktif, transaksi sukses).
   * Daftar & pencarian user/halaman, suspend halaman pelanggar aturan, moderasi laporan/spam, dan riwayat transaksi.

### Out-of-Scope (Pasca-MVP / Fase Berikutnya)
* Custom domain pengguna (`tokosaya.com`) dan wildcard subdomain (`budi.slira.id`) — sengaja dihindari di MVP untuk menjaga kompatibilitas SSL otomatis di Hostinger Business.
* Visual *drag-and-drop canvas editor* bebas ala Elementor/Wix (MVP menggunakan *structured form builder* agar hasil desain selalu rapi dan cepat).
* Upload & hosting file video atau audio berukuran besar secara langsung di server Hostinger (video menggunakan embed YouTube/TikTok/Vimeo; audio latar undangan memilih dari pustaka preset ringan atau URL eksternal yang tervalidasi).
* Sistem kasir/POS penuh, manajemen stok real-time, atau integrasi ongkir otomatis.
* Aplikasi mobile native (Android/iOS).

---

## 4. Alur Pengguna (*User Flow*)

### 4.1 Pengunjung Publik (`Guest`)
1. Membuka tautan micro-site `slira.id/{slug}` (opsional `?to=Nama+Tamu` untuk undangan) dari WhatsApp/Instagram/Google.
2. Server memvalidasi apakah halaman aktif dan belum kedaluwarsa (`is_active = true` dan `expires_at` null atau belum lewat):
   * Jika tidak ditemukan → HTTP `404` dengan halaman khusus *slira.id*.
   * Jika nonaktif atau masa aktif habis → Halaman informasi ramah ("Halaman sedang tidak aktif / masa aktif berakhir") tanpa membocorkan data pemilik.
3. Halaman dirender via Blade sesuai `templates/{type}/{theme}.blade.php` lengkap dengan meta OpenGraph & JSON-LD.
4. Kunjungan dicatat ke agregat harian (`views_count` — dibatasi 1x per sesi/fingerprint per halaman per hari agar tidak mudah dimanipulasi).
5. Pengunjung berinteraksi:
   * Klik tombol WhatsApp → memicu pelacakan klik (`POST /api/track/{slug}/wa-click` via `navigator.sendBeacon`) lalu membuka `https://wa.me/{phone}?text={encoded_message}`.
   * Unduh `.vcf` → `GET /{slug}/vcard` mengembalikan file `text/vcard`.
   * Mengisi RSVP/Ucapan, Request Penawaran, atau Order Cepat → `POST /{slug}/submit` dengan proteksi rate-limit & anti-spam.

### 4.2 Pengguna Terautentikasi (`User` & `Reseller`)
1. Daftar/Masuk di `/login` atau `/register` menggunakan **Login with Google** (1 klik) atau email + password.
2. Masuk ke `/dashboard`: melihat daftar micro-site milik sendiri, status paket/masa aktif, ringkasan total *views* & klik WA, serta sisa kredit (khusus `reseller`).
3. Klik **Buat Halaman Baru** (`/dashboard/pages/create`):
   * Langkah 1: Pilih kategori tipe halaman (dari 6 tipe) dan pilih desain template awal.
   * Langkah 2: Tentukan `slug` unik (cek ketersediaan real-time & validasi *reserved slugs*), judul, dan meta SEO.
   * Langkah 3: Isi konten terstruktur melalui Form Builder (dengan *live preview* Alpine.js) dan unggah foto (otomatis dikonversi ke WebP ≤ 250 KB).
   * Langkah 4: Simpan sebagai draf atau langsung publikasikan (jika paket gratis atau memiliki kredit/paket aktif).
4. Untuk membuka fitur berbayar (*Pay-Per-Event* / *Pro* / hapus watermark / tambah kuota item): klik **Upgrade**, pilih paket, selesaikan pembayaran di payment gateway → webhook mengaktifkan paket dan memperbarui `expires_at` otomatis.
5. Kelola interaksi masuk (daftar RSVP/ucapan, prospek penawaran, pesanan cepat) di `/dashboard/pages/{page}/submissions`, dengan opsi sembunyikan/hapus spam dan ekspor CSV sederhana.

### 4.3 Admin / Moderator (`Admin`)
1. Masuk ke `/admin` (dilindungi middleware `auth` + `role:admin`).
2. Memantau dashboard ringkasan: pertumbuhan user, halaman baru, pendapatan transaksi, dan antrean konten terlapor.
3. Mengelola user (`/admin/users`): ubah role (`user`/`reseller`/`admin`), tambah kredit reseller manual (jika transfer B2B), atau suspend akun pelanggar.
4. Mengelola halaman (`/admin/pages`): cari berdasarkan slug/user, nonaktifkan paksa (*takedown*) halaman yang melanggar hukum/phishing/judi online/SARA.
5. Memantau transaksi (`/admin/transactions`): verifikasi status pembayaran dan log webhook.

---

## 5. Spesifikasi Modul Fitur per Kategori Tipe Halaman

Setiap tipe halaman berbagi fondasi inti (`slug`, `type`, `theme`, `title`, `meta_description`, `og_image`, `is_active`, `expires_at`) dan menyimpan konten spesifiknya pada kolom JSON `pages.payload` (kontrak lengkap ada di `docs/DATABASE.md`).

### A. Sales & Agent Digital Card (`sales_portfolio`)
* **Identitas Sales:** Foto profil, nama lengkap, jabatan, perusahaan/dealer, lokasi layanan, bio singkat, dan *verified badge* (aktif otomatis untuk akun Pro terverifikasi atau diaktifkan admin).
* **Katalog Produk/Unit:** Daftar item berisi foto (WebP), nama unit/produk, harga mulai dari, spesifikasi ringkas (maks. 5 poin), label status (`Promo`, `Ready Stock`, `Terlaris`), dan tombol WA spesifik per unit (*"Halo Pak Budi, saya tertarik dengan unit Avanza G 2026..."*).
* **Kalkulator Simulasi Cicilan (Alpine.js):** Input harga OTR (bisa otomatis terisi dari unit terpilih), DP (%), tenor (12–60 bulan), dan suku bunga flat estimasi → menampilkan estimasi angsuran bulanan secara instan di browser tanpa request server.
* **Konversi & Kontak:**
  * Tombol *Floating WhatsApp* dengan pesan otomatis.
  * Tombol *Save Contact (`.vcf`)* yang men-generate file vCard standar RFC 6350 di server.
  * Form *Request Penawaran* (nama, nomor WA, unit diminati, catatan) tersimpan di `page_submissions`.

### B. Undangan Pernikahan & Acara Digital (`event_invitation`)
* **Layar Pembuka (*Cover*):** Judul acara, foto sampul, nama mempelai/acara, personalisasi nama tamu dari query string `?to=Nama+Tamu` (disanitasi teks murni di Alpine.js agar kompatibel dengan LiteSpeed Cache), dan tombol "Buka Undangan" yang sekaligus memicu pemutaran musik latar (patuh kebijakan autoplay browser).
* **Profil & Jadwal:** Profil mempelai (nama, orang tua, Instagram), *countdown timer* (Alpine.js), daftar sesi acara (Akad/Pemberkatan, Resepsi) lengkap dengan tanggal, jam, alamat, dan tautan/embed Google Maps.
* **Galeri & Audio:** Galeri foto pre-wedding (WebP, maks. 6 foto di paket standar / 15 foto di paket premium), opsional embed video YouTube, dan pemilih musik latar dari pustaka audio preset platform (file MP3 ringan terkompresi di server/CDN tanpa upload bebas dari user).
* **RSVP, Buku Tamu & Amplop Digital:**
  * Form konfirmasi kehadiran (`hadir`, `tidak_hadir`, `ragu`), jumlah tamu, dan ucapan doa → tersimpan di `page_submissions` dan tampil real-time/paginated di halaman.
  * Seksi *Amplop Digital*: daftar nomor rekening bank / e-wallet dengan tombol "Salin Nomor" (Alpine.js Clipboard API) serta gambar QRIS (WebP).

### C. Smart Links & Organization Hub (`links_hub`)
* **Header Identitas:** Logo brand/masjid/komunitas, nama, deskripsi singkat, alamat, tautan Maps, dan jam operasional.
* **Daftar Tautan Kustom:** Tombol tautan berurut (label, URL tervalidasi `http/https`, ikon, highlight opsional) untuk WhatsApp, Shopee, Tokopedia, TikTok Shop, Instagram, YouTube, dll.
* **Sub-Modul Opsional (Toggle di Form Builder):**
  * **Mode Organisasi/Masjid:** Daftar jadwal kajian/kegiatan rutin (hari, jam, pemateri/topik, lokasi), banner pengumuman singkat, dan kotak infaq/donasi digital (rekening yayasan + QRIS dengan tombol salin).
  * **Mode UMKM:** Katalog mini produk unggulan (foto, nama, harga, link order WA) dan daftar testimoni pelanggan.

### D. Digital Menu & Katalog Kafe/Warung (`digital_menu`)
* **Identitas Usaha:** Logo, nama kafe/warung, alamat, jam buka, nomor WhatsApp kasir, dan catatan layanan (dine-in / takeaway / delivery).
* **Daftar Menu Terkategori:** Tab/filter kategori (Makanan, Minuman, Paket Hemat, dll.) via Alpine.js, lengkap dengan foto WebP, deskripsi singkat, harga, tag (`Best Seller`, `Baru`, `Pedas`), dan status ketersediaan (`tersedia` / `habis`).
* **Keranjang Belanja ke WhatsApp (Alpine.js):**
  * Tambah/kurang jumlah item, catatan per item, nomor meja atau nama pemesan.
  * Menghitung subtotal otomatis di klien.
  * Tombol "Pesan via WhatsApp" menyusun pesan terstruktur (daftar item, qty, subtotal, catatan, nomor meja) dan mengarahkan ke `wa.me` kasir sekaligus mencatat event `wa_clicks_count`.

### E. Digital CV & Freelancer Showcase (`freelancer_cv`)
* **Profil & Ringkasan:** Foto profesional, nama, *headline* keahlian, ketersediaan kerja (`Open for Projects` / `Booked`), lokasi, dan bio singkat.
* **Keahlian & Pengalaman:** Daftar *skills* (tag), linimasa pengalaman kerja/klien, dan daftar layanan dengan *rate card* singkat ("Mulai dari Rp ...").
* **Portofolio & Unduh CV:** Galeri studi kasus/hasil karya (thumbnail WebP, judul, ringkasan, tautan eksternal) serta tombol unduh CV PDF (file PDF tervalidasi maks. 2 MB yang diunggah oleh pemilik halaman atau tautan Google Drive/eksternal).

### F. Mini Product Launch / Campaign Page (`promo_landing`)
* **Hero & Penawaran Utama:** Headline utama, sub-headline, gambar/galeri produk, badge diskon, dan *countdown timer* promo terbatas (mode tanggal pasti atau evergreen per sesi via Alpine.js).
* **Argumen Penjualan:** Poin keunggulan/manfaat produk, blok perbandingan *Before–After* (gambar atau poin teks), paket harga/bundling, FAQ akordeon (Alpine.js), dan testimoni pembeli.
* **Konversi Cepat:** Sticky CTA bar di bagian bawah layar mobile + formulir pemesanan cepat (nama, nomor WA, pilihan varian/paket, alamat singkat) yang menyimpan lead ke `page_submissions` dan/atau meneruskan ringkasan order langsung ke WhatsApp penjual.

---

## 6. Model Monetisasi, Paket & Pembatasan Kuota

| Fitur / Batasan | Freemium (`free`) | Pay-Per-Event (`pay_per_event`) | Pro Langganan (`pro_monthly` / `pro_yearly`) | Reseller / Agency (`reseller`) |
|---|---|---|---|---|
| **Harga** | Rp 0 (Selamanya) | Rp 49.000 – Rp 99.000 / halaman (sekali bayar) | Rp 39.000 / bulan atau Rp 299.000 / tahun | Paket kredit grosir (mis. 10 kredit Rp 290.000; 25 kredit Rp 625.000) |
| **Tipe Halaman Didukung** | `links_hub` (dasar) & `freelancer_cv` (dasar) | `event_invitation`, `promo_landing` | Semua 6 tipe (prioritas `sales_portfolio`, `digital_menu`, `links_hub` UMKM Pro) | Semua tipe (1 kredit = 1 halaman Pay-Per-Event 12 bulan) |
| **Masa Aktif Halaman** | Selamanya (selama akun aktif) | 6 bulan (Rp 49k) atau 12 bulan (Rp 99k) | Selama langganan aktif (grace period 7 hari) | 12 bulan per halaman yang diaktifkan via kredit |
| **Jumlah Halaman Aktif** | Maks. 1 halaman | Per halaman dibeli | Hingga 5 halaman aktif | Sesuai kredit yang digunakan |
| **Watermark `slira.id`** | Wajib tampil di footer | Dihapus (bebas watermark) | Dihapus (bebas watermark) | Dihapus (opsional *white-label* footer agensi) |
| **Kuota Item & Galeri** | Maks. 8 tautan, 4 produk mini, 3 foto | Maks. 15 foto galeri, RSVP & ucapan tak terbatas | Maks. 50 produk/menu, 20 foto, ekspor leads CSV | Sama dengan paket premium tiap tipe |
| **Statistik Analitik** | Total *views* 7 hari terakhir | *Views* & RSVP lengkap | *Views* & klik WA 90 hari + grafik harian | Akses statistik seluruh halaman klien |
| **Template Tersedia** | Template standar (Free) | Semua template premium tipe terkait | Semua template premium | Semua template premium |

### Aturan Masa Berlaku & Downgrade
* Saat `expires_at` terlewati pada halaman berbayar, halaman tidak dihapus dari database (data aman selama minimal 90 hari), melainkan menampilkan status kedaluwarsa dengan tombol perpanjangan di dashboard pemilik.
* Halaman `free` tetap aktif selamanya selama tidak melanggar Syarat & Ketentuan.

---

## 7. Kebutuhan Non-Fungsional

1. **Performa:** Halaman publik `/{slug}` maksimal menjalankan ≤ 3 query SQL (di-cache di database/LiteSpeed Cache). Ukuran total payload gambar per halaman dijaga rendah melalui konversi WebP wajib (≤ 250 KB/gambar).
2. **Responsivitas (*Mobile-First*):** ≥ 85% lalu lintas `slira.id` berasal dari smartphone (tautan WhatsApp & Instagram); seluruh template publik dan dashboard editor wajib optimal pada viewport 360px–430px terlebih dahulu.
3. **Keamanan:** Proteksi XSS penuh pada output Blade (`{{ }}`), validasi MIME + re-encoding gambar WebP, proteksi CSRF & *rate limiting* pada seluruh form publik, dan *reserved slugs* ketat.
4. **Aksesibilitas Dasar:** Kontras warna memenuhi WCAG 2.1 AA, navigasi tombol sentuh minimal 44×44 px pada mobile, dan atribut `alt` pada gambar produk/profil.
5. **Kepatuhan Infrastruktur:** 100% berjalan di PHP + MySQL + LiteSpeed pada Hostinger Business tanpa proses Node.js *standby*.
