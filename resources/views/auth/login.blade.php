<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-ink">Masuk ke slira.id</h1>
        <p class="mt-1 text-sm text-ink-muted">Kelola micro-site, pantau pengunjung, dan terima interaksi pelanggan.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <a href="{{ route('auth.google.redirect') }}"
       class="flex min-h-[44px] w-full items-center justify-center gap-3 rounded-[var(--radius-control)] border border-line bg-surface px-4 text-sm font-semibold text-ink hover:bg-surface-muted transition-colors">
        <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.745 12.27c0-.79-.07-1.54-.19-2.27h-11.3v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
            <path fill="#34A853" d="M12.255 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96h-3.98v3.09C3.515 21.3 7.565 24 12.255 24z"/>
            <path fill="#FBBC05" d="M5.525 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62h-3.98a11.86 11.86 0 000 10.76l3.98-3.09z"/>
            <path fill="#EA4335" d="M12.255 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C18.205 1.19 15.495 0 12.255 0c-4.69 0-8.74 2.7-10.71 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
        </svg>
        <span>Masuk dengan Google</span>
    </a>

    <div class="my-5 flex items-center gap-3 text-xs text-ink-muted">
        <span class="h-px flex-1 bg-line"></span>
        <span>atau gunakan email</span>
        <span class="h-px flex-1 bg-line"></span>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-ink-secondary mb-1.5">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full min-h-[44px] rounded-[var(--radius-control)] border border-line bg-surface px-3.5 text-sm text-ink focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/20" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-medium text-ink-secondary">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-brand-600 hover:underline" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                @endif
            </div>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   class="w-full min-h-[44px] rounded-[var(--radius-control)] border border-line bg-surface px-3.5 text-sm text-ink focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/20" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-ink-secondary cursor-pointer">
            <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <x-button type="submit" variant="primary" class="w-full">Masuk</x-button>
    </form>

    <p class="mt-5 text-center text-sm text-ink-muted">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:underline">Daftar gratis</a>
    </p>
</x-guest-layout>
