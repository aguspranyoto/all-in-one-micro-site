# Must-Use Skills Before Executing Projects

Daftar skill wajib yang perlu dipasang dan diaktifkan pada AI coding agent sebelum memulai proses pembangunan **Project 1 (All-in-One Micro-Site Builder)** maupun **Project 2 (PusatGTA6.id)** menggunakan stack **Pure Laravel (Blade + Tailwind CSS + Alpine.js)** di Hostinger Business.

---

## 1. Workflow, Planning & Eksekusi Terstruktur
* **`ponytail`**
  * **Sumber:** Direktori / repositori lokal skill Anda
  * **Fungsi:** Mengatur alur kerja dan eksekusi task secara terstruktur sesuai standar personal Anda.
* **`superpowers`**
  * **Repositori:** `https://github.com/obra/superpowers`
  * **Fungsi:** Workflow lengkap mulai dari brainstorming spesifikasi, penyusunan rencana implementasi, eksekusi bertahap, hingga *code review* otomatis.

---

## 2. UI/UX Design System & Variasi Template
* **`ui-ux-pro-max`**
  * **Repositori:** `https://github.com/nextlevelbuilder/ui-ux-pro-max-skill`
  * **Fungsi:** Membuat *design system* utama (palet warna, tipografi, komponen UI konsisten) untuk dashboard editor Project 1 serta keseluruhan tema *dark mode* portal **PusatGTA6.id**.
* **`frontend-design`**
  * **Repositori:** `https://github.com/anthropics/skills`
  * **Fungsi:** Merancang variasi estetika unik untuk setiap file template publik di Project 1 (Undangan Pernikahan, Sales Portfolio, Links Hub UMKM/Masjid, Digital Menu) agar tiap desain memiliki identitas visual tersendiri.

---

## 3. Ekosistem & Konvensi Laravel Modern
* **`laravel/boost`**
  * **Repositori:** `https://github.com/laravel/boost`
  * **Fungsi:** Paket resmi Laravel yang menyediakan panduan arsitektur dan konvensi kode modern langsung untuk AI coding agent.
* **`laravel-specialist` / `laravel-best-practices`**
  * **Repositori:** `https://github.com/Jeffallan/claude-skills`
  * **Fungsi:** Memastikan penggunaan standar Laravel 11/12 (validasi via `FormRequest`, komponen Blade `<x-...>`, *eager loading* untuk mencegah N+1 query di MySQL, dan konfigurasi `SESSION_DRIVER=database`).

---

## 4. Keamanan Input & File Upload User
* **`security-review` / `owasp-security`**
  * **Repositori:** `https://github.com/trailofbits/skills`
  * **Fungsi:** Mengaudit sanitasi output Blade (pencegahan XSS pada isi *thread* forum dan profil microsite), validasi keamanan unggahan gambar (konversi WebP & batasan ukuran), *rate limiting*, serta proteksi *reserved slugs*.

---

## 5. Technical SEO & Rich Snippets
* **`seo-audit` & `schema-markup`**
  * **Repositori:** `https://github.com/coreyhaines31/marketingskills`
  * **Fungsi:** Mengoptimalkan struktur heading HTML, meta tag OpenGraph dinamis untuk *preview* WhatsApp/Telegram, generasi `sitemap.xml`, serta *JSON-LD Schema* (`QAPage` untuk forum dan `Article` untuk *lore*/panduan GTA 6).

---

## Aturan Pemicu Singkat (Salin ke `CLAUDE.md` / `AGENTS.md`)
```markdown
## Skill Usage Rules
- Always follow `ponytail` and `superpowers` workflows before writing production code.
- Run `ui-ux-pro-max` first to generate `DESIGN_SYSTEM.md` for main app layouts; use `frontend-design` when creating distinct public microsite templates in `resources/views/templates/`.
- Apply `laravel/boost` and `laravel-best-practices` for all migrations, controllers, FormRequests, and Blade components.
- Run `security-review` on all user-generated content (forum threads, replies, JSON payloads) and image upload handlers.
- Apply `seo-audit` and `schema-markup` on all public-facing Blade layouts.
```