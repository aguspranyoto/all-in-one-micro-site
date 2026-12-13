<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-ink">Buat Akun slira.id</h1>
        <p class="mt-1 text-sm text-ink-muted">Terbitkan micro-site pertama Anda kurang dari 5 menit.</p>
    </div>

    <a href="{{ route('auth.google.redirect') }}"
       class="flex min-h-[44px] w-full items-center justify-center gap-3 rounded-[var(--radius-control)] border border-line bg-surface px-4 text-sm font-semibold text-ink hover:bg-surface-muted transition-colors">
        <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.745 12.27c0-.79-.07-1.54-.19-2.27h-11.3v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
            <path fill="#34A853" d="M12.255 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96h-3.98v3.09C3.515 21.3 7.565 24 12.255 24z"/>
            <path fill="#FBBC05" d="M5.525 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62h-3.98a11.86 11.86 0 000 10.76l3.98-3.09z"/>
            <path fill="#EA4335" d="M12.255 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C18.205 1.19 15.495 0 12.255 0c-4.69 0-8.74 2.7-10.71 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
        </svg>
        <span>Daftar Cepat dengan Google</span>
    </a>

    <div class="my-5 flex items-center gap-3 text-xs text-ink-muted">
        <span class="h-px flex-1 bg-line"></span>
        <span>atau daftar dengan email</span>
        <span class="h-px flex-1 bg-line"></span>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-ink-secondary mb-1.5">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="w-full min-h-[44px] rounded-[var(--radius-control)] border border-line bg-surface px-3.5 text-sm text-ink focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/20" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-ink-secondary mb-1.5">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                   class="w-full min-h-[44px] rounded-[var(--radius-control)] border border-line bg-surface px-3.5 text-sm text-ink focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/20" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-ink-secondary mb-1.5">Kata Sandi</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                   class="w-full min-h-[44px] rounded-[var(--radius-control)] border border-line bg-surface px-3.5 text-sm text-ink focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/20" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-ink-secondary mb-1.5">Ulangi Kata Sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                   class="w-full min-h-[44px] rounded-[var(--radius-control)] border border-line bg-surface px-3.5 text-sm text-ink focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/20" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <x-button type="submit" variant="cta" class="w-full">Buat Akun Gratis</x-button>
    </form>

    <p class="mt-5 text-center text-sm text-ink-muted">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:underline">Masuk di sini</a>
    </p>
</x-guest-layout>
