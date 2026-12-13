@php
    $profile = (array) data_get($payload, 'profile', []);
    $links = (array) data_get($payload, 'links', []);
    $org = (array) data_get($payload, 'modules.organization', []);
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-[#F8FAFC] text-[#0F172A]">
    <main class="mx-auto max-w-xl px-4 py-8 sm:py-12 space-y-6">
        <header class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-start gap-4">
                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl border border-slate-200">
                    @include('templates.partials.media-img', [
                        'path' => $profile['logo_path'] ?? null,
                        'alt' => $profile['display_name'] ?? $page->title,
                        'fallbackText' => $profile['display_name'] ?? 'K',
                        'fallbackClass' => 'bg-sky-700 text-white text-xl',
                    ])
                </div>
                <div class="min-w-0">
                    <h1 class="text-2xl font-extrabold text-slate-900">{{ $profile['display_name'] ?? $page->title }}</h1>
                    @if(!empty($profile['address']))
                        <p class="mt-1 text-xs text-slate-500">{{ $profile['address'] }}</p>
                    @endif
                    @if(!empty($profile['operating_hours']))
                        <p class="text-xs font-medium mt-0.5" style="color: var(--accent);">{{ $profile['operating_hours'] }}</p>
                    @endif
                </div>
            </div>
            @if(!empty($profile['bio']))
                <p class="mt-4 text-sm text-slate-600 leading-relaxed">{{ $profile['bio'] }}</p>
            @endif
        </header>

        @if(!empty($org['enabled']) && !empty($org['announcement']))
            <section class="rounded-2xl border-l-4 bg-white p-4 shadow-xs border border-slate-200" style="border-left-color: var(--accent);">
                <h2 class="text-xs font-bold text-slate-900">Pengumuman Komunitas</h2>
                <p class="mt-1 text-sm text-slate-600">{{ $org['announcement'] }}</p>
            </section>
        @endif

        <section class="grid gap-2.5 sm:grid-cols-2">
            @foreach($links as $link)
                @if(!empty($link['url']))
                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
                       @if(!$isPreview && str_contains((string) $link['url'], 'wa.me')) onclick="window.sliraTrackWaClick(@json($page->slug))" @endif
                       class="flex min-h-[48px] items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition {{ !empty($link['highlight']) ? 'sm:col-span-2 text-white' : 'bg-white border border-slate-200 text-slate-800 hover:border-sky-400' }}"
                       @if(!empty($link['highlight'])) style="background-color: var(--accent);" @endif>
                        <span>{{ $link['label'] ?? $link['url'] }}</span>
                        <span aria-hidden="true">&rsaquo;</span>
                    </a>
                @endif
            @endforeach
        </section>

        @if(!empty($org['enabled']) && !empty($org['schedules']))
            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="text-base font-bold text-slate-900 mb-3">Agenda &amp; Jadwal Rutin</h2>
                <div class="space-y-3">
                    @foreach($org['schedules'] as $sched)
                        <div class="rounded-xl bg-slate-50 p-3.5 border border-slate-100">
                            <p class="text-xs font-bold" style="color: var(--accent);">{{ $sched['day'] ?? '' }}</p>
                            <h3 class="text-sm font-bold text-slate-900 mt-0.5">{{ $sched['title'] ?? '' }}</h3>
                            <p class="text-xs text-slate-500">{{ $sched['speaker'] ?? '' }} {{ !empty($sched['location']) ? '— '.$sched['location'] : '' }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <x-watermark-footer :page="$page" :isPreview="$isPreview" />
    </main>
</x-layouts.microsite>
