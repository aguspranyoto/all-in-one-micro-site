<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Halaman Sedang Tidak Aktif | slira.id</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen flex items-center justify-center bg-canvas px-4 text-ink">
    <main class="max-w-md w-full rounded-[var(--radius-card)] border border-line bg-surface p-8 text-center shadow-[var(--shadow-card)]">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-warning-50 text-warning-600">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h1 class="text-xl font-extrabold text-ink">Halaman sedang tidak aktif</h1>
        <p class="mt-2 text-sm text-ink-muted">
            Micro-site ini sedang dinonaktifkan sementara atau masa aktif paketnya telah berakhir. Jika Anda pemilik halaman, silakan masuk ke dashboard untuk mengaktifkannya kembali.
        </p>
        <div class="mt-6 flex flex-col sm:flex-row justify-center gap-2.5">
            <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-[var(--radius-control)] bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Masuk Pemilik</a>
            <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-[var(--radius-control)] border border-line bg-surface px-5 text-sm font-semibold text-ink hover:bg-surface-muted">Tentang slira.id</a>
        </div>
    </main>
</body>
</html>
