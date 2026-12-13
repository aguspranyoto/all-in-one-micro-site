<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>500 — Gangguan Server | slira.id</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen flex items-center justify-center bg-canvas px-4 text-ink">
    <main class="max-w-md w-full rounded-[var(--radius-card)] border border-line bg-surface p-8 text-center shadow-[var(--shadow-card)]">
        <p class="font-mono text-sm font-bold text-danger-600">500</p>
        <h1 class="mt-2 text-2xl font-extrabold text-ink">Terjadi kendala sementara</h1>
        <p class="mt-2 text-sm text-ink-muted">Sistem sedang mengalami gangguan singkat. Silakan muat ulang halaman beberapa saat lagi.</p>
        <div class="mt-6">
            <a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-[var(--radius-control)] bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Kembali ke Beranda</a>
        </div>
    </main>
</body>
</html>
