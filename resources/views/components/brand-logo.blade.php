@props(['dark' => false])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 font-extrabold tracking-tight select-none']) }}>
    <svg class="h-7 w-7 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
        <rect width="32" height="32" rx="9" fill="#2563EB"/>
        <path d="M9.5 12.2C9.5 9.9 11.4 8.5 14.3 8.5H21.5V12.2H14.6C13.7 12.2 13.2 12.6 13.2 13.3C13.2 14 13.7 14.4 14.8 14.6L18.4 15.2C21.1 15.7 22.5 17.2 22.5 19.6C22.5 22.1 20.5 23.7 17.4 23.7H10V19.9H17.1C18.1 19.9 18.6 19.5 18.6 18.8C18.6 18.1 18.1 17.7 16.9 17.5L13.4 16.9C10.9 16.4 9.5 14.8 9.5 12.2Z" fill="#FFFFFF"/>
        <circle cx="22.5" cy="10.4" r="2.2" fill="#F59E0B"/>
    </svg>
    <span class="text-lg {{ $dark ? 'text-white' : 'text-ink' }}">slira<span class="text-brand-600">.id</span></span>
</span>
