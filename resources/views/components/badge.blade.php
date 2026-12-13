@props([
    'variant' => 'neutral',
])

@php
    $styles = [
        'neutral' => 'bg-surface-muted text-ink-secondary border-line',
        'brand' => 'bg-brand-50 text-brand-700 border-brand-100',
        'success' => 'bg-success-50 text-success-600 border-emerald-200',
        'warning' => 'bg-warning-50 text-warning-600 border-amber-200',
        'danger' => 'bg-danger-50 text-danger-600 border-red-200',
        'cta' => 'bg-cta-50 text-cta-700 border-orange-200',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap ' . ($styles[$variant] ?? $styles['neutral'])]) }}>
    {{ $slot }}
</span>
