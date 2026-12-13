<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>404 — Halaman Tidak Ditemukan | slira.id</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen flex items-center justify-center bg-canvas px-4 text-ink">
    <main class="max-w-md w-full rounded-[var(--radius-card)] border border-line bg-surface p-8 text-center shadow-[var(--shadow-card)]">
        <p class="font-mono text-sm font-bold text-brand-600">404</p>
        <h1 class="mt-2 text-2xl font-extrabold text-ink">Halaman tidak ditemukan</h1>
        <p class="mt-2 text-sm text-ink-muted">Tautan yang Anda buka mungkin salah ketik, belum dibuat, atau sudah dipindahkan oleh pemiliknya.</p>
        <div class="mt-6 flex flex-col sm:flex-row justify-center gap-2.5">
            <a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-[var(--radius-control)] bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Ke Beranda slira.id</a>
            <a href="{{ url('/templates') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-[var(--radius-control)] border border-line bg-surface px-5 text-sm font-semibold text-ink hover:bg-surface-muted">Lihat Template</a>
        </div>
    </main>
</body>
</html>
