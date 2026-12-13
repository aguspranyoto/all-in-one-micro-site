<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ config('app.name', 'slira.id') }} — Akun</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="{{ route('home') }}" class="mb-6">
            <x-brand-logo />
        </a>

        <div class="w-full max-w-md rounded-[var(--radius-card)] border border-line bg-surface p-6 sm:p-8 shadow-[var(--shadow-card)]">
            {{ $slot }}
        </div>

        <p class="mt-6 text-xs text-ink-muted">
            <a href="{{ route('home') }}" class="hover:text-brand-600 underline underline-offset-2">&larr; Kembali ke beranda slira.id</a>
        </p>
    </div>
</body>
</html>
