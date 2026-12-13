@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold rounded-[var(--radius-control)] transition-colors duration-150 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';

    $variants = [
        'primary' => 'bg-brand-600 text-white hover:bg-brand-700 shadow-xs',
        'cta' => 'bg-cta-600 text-white hover:bg-cta-700 shadow-xs',
        'secondary' => 'bg-surface text-ink border border-line hover:bg-surface-muted',
        'ghost' => 'text-ink-secondary hover:text-ink hover:bg-surface-muted',
        'danger' => 'bg-danger-600 text-white hover:bg-red-700 shadow-xs',
    ];

    $sizes = [
        'sm' => 'min-h-[38px] px-3.5 py-2 text-xs',
        'md' => 'min-h-[44px] px-5 py-2.5 text-sm',
        'lg' => 'min-h-[48px] px-6 py-3 text-base',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
