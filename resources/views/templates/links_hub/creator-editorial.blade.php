@php
    $profile = (array) data_get($payload, 'profile', []);
    $links = (array) data_get($payload, 'links', []);
    $org = (array) data_get($payload, 'modules.organization', []);
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-[#F9FAFB] text-[#111827]">
    <main class="mx-auto max-w-lg px-4 py-10 sm:py-14 space-y-8">
        {{-- High-Contrast Monochrome Editorial Header --}}
        <header class="border-b-2 border-[#111827] pb-6">
            <div class="flex items-center gap-4">
                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-full border-2 border-[#111827]">
                    @include('templates.partials.media-img', [
                        'path' => $profile['logo_path'] ?? null,
                        'alt' => $profile['display_name'] ?? $page->title,
                        'fallbackText' => $profile['display_name'] ?? 'C',
                        'fallbackClass' => 'bg-[#111827] text-white text-xl',
                    ])
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $profile['display_name'] ?? $page->title }}</h1>
                    @if(!empty($profile['operating_hours']))
                        <p class="text-xs font-mono text-slate-600 mt-0.5">{{ $profile['operating_hours'] }}</p>
                    @endif
                </div>
            </div>
            @if(!empty($profile['bio']))
                <p class="mt-4 text-sm leading-relaxed text-slate-700">{{ $profile['bio'] }}</p>
            @endif
        </header>

        <section class="space-y-3" aria-label="Daftar Tautan">
            @foreach($links as $link)
                @if(!empty($link['url']))
                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
                       @if(!$isPreview && str_contains((string) $link['url'], 'wa.me')) onclick="window.sliraTrackWaClick(@json($page->slug))" @endif
                       class="flex min-h-[54px] items-center justify-between border-2 border-[#111827] px-5 py-3.5 text-sm font-bold transition {{ !empty($link['highlight']) ? 'bg-[#111827] text-white hover:opacity-90' : 'bg-white text-[#111827] hover:bg-[#111827] hover:text-white' }}">
                        <span>{{ $link['label'] ?? $link['url'] }}</span>
                        <span class="font-mono text-xs">BUKA</span>
                    </a>
                @endif
            @endforeach
        </section>

        @if(!empty($org['enabled']) && !empty($org['donation']['enabled']))
            <section class="border-2 border-[#111827] bg-white p-5" x-data="copyHelper()">
                <h2 class="text-sm font-extrabold">{{ $org['donation']['label'] ?? 'Dukungan & Donasi' }}</h2>
                @foreach((array) ($org['donation']['accounts'] ?? []) as $acc)
                    <div class="mt-3 flex items-center justify-between gap-2 border-t border-slate-200 pt-3">
                        <div>
                            <p class="text-xs font-bold">{{ $acc['bank_name'] ?? '' }}</p>
                            <p class="font-mono text-sm font-bold">{{ $acc['account_number'] ?? '' }}</p>
                            <p class="text-xs text-slate-500">{{ $acc['account_holder'] ?? '' }}</p>
                        </div>
                        <button type="button" @click="copy(@json((string) ($acc['account_number'] ?? '')))" class="min-h-[38px] bg-[#111827] px-3.5 text-xs font-bold text-white cursor-pointer">
                            <span x-text="copied ? 'Tersalin' : 'Salin'"></span>
                        </button>
                    </div>
                @endforeach
            </section>
        @endif

        <x-watermark-footer :page="$page" :isPreview="$isPreview" />
    </main>
</x-layouts.microsite>
