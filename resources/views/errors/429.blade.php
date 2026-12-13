<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>429 — Terlalu Banyak Permintaan | slira.id</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen flex items-center justify-center bg-canvas px-4 text-ink">
    <main class="max-w-md w-full rounded-[var(--radius-card)] border border-line bg-surface p-8 text-center shadow-[var(--shadow-card)]">
        <p class="font-mono text-sm font-bold text-warning-600">429</p>
        <h1 class="mt-2 text-2xl font-extrabold text-ink">Mohon tunggu sebentar</h1>
        <p class="mt-2 text-sm text-ink-muted">Terlalu banyak permintaan dari perangkat Anda dalam waktu singkat. Coba lagi dalam beberapa menit.</p>
        <div class="mt-6">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-[var(--radius-control)] bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Coba Kembali</a>
        </div>
    </main>
</body>
</html>
