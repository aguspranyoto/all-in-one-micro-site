@props([
    'padding' => 'p-5 sm:p-6',
])

<div {{ $attributes->merge(['class' => 'bg-surface border border-line rounded-[var(--radius-card)] shadow-[var(--shadow-card)]']) }}>
    @isset($header)
        <div class="px-5 py-4 sm:px-6 border-b border-line flex items-center justify-between gap-4">
            {{ $header }}
        </div>
    @endisset

    <div class="{{ $padding }}">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="px-5 py-3.5 sm:px-6 border-t border-line bg-canvas/60 rounded-b-[var(--radius-card)]">
            {{ $footer }}
        </div>
    @endisset
</div>
