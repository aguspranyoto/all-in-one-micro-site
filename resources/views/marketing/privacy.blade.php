<x-layouts.marketing title="Kebijakan Privasi — slira.id" description="Kebijakan perlindungan data pribadi pengguna dan pengunjung pada platform slira.id.">
    <article class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-ink">Kebijakan Privasi</h1>
        <p class="mt-2 text-sm text-ink-muted">Terakhir diperbarui: {{ now()->translatedFormat('d F Y') }}</p>

        <div class="mt-8 space-y-6 rounded-[var(--radius-card)] border border-line bg-surface p-6 sm:p-8 text-sm leading-relaxed text-ink-secondary">
            <section>
                <h2 class="text-base font-bold text-ink">1. Data yang Kami Kumpulkan</h2>
                <p class="mt-2">Kami menyimpan nama, alamat email, foto profil (bila masuk melalui Google OAuth), konten halaman micro-site yang Anda buat, riwayat transaksi pembayaran (tanpa menyimpan nomor kartu/CVV), serta data interaksi pengunjung (RSVP, permintaan penawaran, dan agregasi kunjungan harian).</p>
            </section>
            <section>
                <h2 class="text-base font-bold text-ink">2. Penghapusan Metadata Foto &amp; Perlindungan IP</h2>
                <p class="mt-2">Seluruh gambar unggahan dikonversi ulang ke format WebP sambil menghapus metadata EXIF/GPS otomatis. Untuk perlindungan anti-spam formulir publik, alamat IP pengunjung hanya disimpan sebagai hash SHA-256 terenkripsi dan tidak pernah ditampilkan ke publik.</p>
            </section>
            <section>
                <h2 class="text-base font-bold text-ink">3. Kontrol Pengguna</h2>
                <p class="mt-2">Anda dapat mengubah status indeksasi Google (noindex), menyembunyikan ucapan RSVP, mengunduh data leads, atau menghapus halaman maupun akun Anda kapan saja melalui halaman Dashboard &amp; Pengaturan Akun.</p>
            </section>
        </div>
    </article>
</x-layouts.marketing>
