@props([
    'path' => null,
    'alt' => '',
    'class' => 'h-full w-full object-cover',
    'fallbackText' => '',
    'fallbackClass' => 'bg-slate-200 text-slate-600',
])
@php
    $src = null;
    if (is_string($path) && $path !== '') {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            $src = $path;
        } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            $src = asset('storage/' . ltrim($path, '/'));
        }
    }
    $initials = strtoupper(mb_substr(trim($fallbackText ?: $alt ?: 'S'), 0, 2));
@endphp

@if($src)
    <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" decoding="async" class="{{ $class }}">
@else
    <div class="flex items-center justify-center font-bold select-none {{ $class }} {{ $fallbackClass }}" aria-hidden="true">
        <span>{{ $initials }}</span>
    </div>
@endif
