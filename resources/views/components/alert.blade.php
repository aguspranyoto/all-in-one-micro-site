@props([
    'variant' => 'info',
    'title' => null,
])

@php
    $styles = [
        'info' => 'bg-brand-50 border-brand-100 text-brand-900',
        'success' => 'bg-success-50 border-emerald-200 text-emerald-900',
        'warning' => 'bg-warning-50 border-amber-200 text-amber-900',
        'danger' => 'bg-danger-50 border-red-200 text-red-900',
    ];
@endphp

<div role="alert" {{ $attributes->merge(['class' => 'rounded-[var(--radius-control)] border px-4 py-3 text-sm ' . ($styles[$variant] ?? $styles['info'])]) }}>
    @if($title)
        <p class="font-semibold mb-1">{{ $title }}</p>
    @endif
    <div>{{ $slot }}</div>
</div>
