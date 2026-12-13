@props([
    'title',
    'description' => '',
])

<div {{ $attributes->merge(['class' => 'bg-surface border border-dashed border-line rounded-[var(--radius-card)] px-6 py-12 text-center']) }}>
    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
        @isset($icon)
            {{ $icon }}
        @else
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
        @endisset
    </div>
    <h3 class="text-base font-semibold text-ink">{{ $title }}</h3>
    @if($description)
        <p class="mt-1.5 text-sm text-ink-muted max-w-md mx-auto">{{ $description }}</p>
    @endif
    @isset($action)
        <div class="mt-5 flex justify-center">
            {{ $action }}
        </div>
    @endisset
</div>
