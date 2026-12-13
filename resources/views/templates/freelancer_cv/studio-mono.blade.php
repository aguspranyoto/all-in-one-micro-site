@php
    $profile = (array) data_get($payload, 'profile', []);
    $skills = (array) data_get($payload, 'skills', []);
    $experiences = (array) data_get($payload, 'experiences', []);
    $services = (array) data_get($payload, 'services', []);
    $portfolio = (array) data_get($payload, 'portfolio', []);
    $waPhone = preg_replace('/\D+/', '', (string) ($profile['whatsapp'] ?? ''));
    $hasUploadedCv = !empty($profile['cv_pdf_path']) && !$isPreview;
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-white text-slate-900" fonts="JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800">
    <main class="mx-auto max-w-3xl px-4 py-10 sm:px-6 sm:py-14 space-y-10">
        {{-- Swiss Studio Header --}}
        <header class="border-b border-slate-200 pb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="h-20 w-20 shrink-0 overflow-hidden rounded-2xl border border-slate-200">
                        @include('templates.partials.media-img', [
                            'path' => $profile['avatar_path'] ?? null,
                            'alt' => $profile['full_name'] ?? $page->title,
                            'fallbackText' => $profile['full_name'] ?? 'R',
                            'fallbackClass' => 'bg-slate-900 text-white text-2xl',
                        ])
                    </div>
                    <div>
                        @if(!empty($profile['availability_status']))
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                {{ $profile['availability_status'] }}
                            </span>
                        @endif
                        <h1 class="mt-1.5 text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">{{ $profile['full_name'] ?? $page->title }}</h1>
                        <p class="text-sm font-semibold text-slate-600">{{ $profile['headline'] ?? '' }}</p>
                        @if(!empty($profile['location']))
                            <p class="text-xs font-mono text-slate-500 mt-0.5">{{ $profile['location'] }}</p>
                        @endif
                    </div>
                </div>
            </div>

            @if(!empty($profile['bio']))
                <p class="mt-5 text-sm leading-relaxed text-slate-600 max-w-2xl">{{ $profile['bio'] }}</p>
            @endif

            <div class="mt-6 flex flex-wrap gap-2.5">
                @if($waPhone !== '')
                    <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode('Halo ' . ($profile['full_name'] ?? '') . ', saya tertarik berdiskusi mengenai proyek.') }}" target="_blank" rel="noopener noreferrer"
                       @if(!$isPreview) onclick="window.sliraTrackWaClick(@json($page->slug))" @endif
                       class="inline-flex min-h-[44px] items-center justify-center rounded-xl px-5 text-sm font-bold text-white" style="background-color: var(--accent);">
                        Hubungi via WhatsApp
                    </a>
                @endif
                @if($hasUploadedCv)
                    <a href="{{ route('public.cv', $page->slug) }}"
                       class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 bg-white px-5 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                        Unduh CV (PDF)
                    </a>
                @elseif(!empty($profile['cv_external_url']))
                    <a href="{{ $profile['cv_external_url'] }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-300 bg-white px-5 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                        Lihat Dokumen CV
                    </a>
                @endif
                @if(!empty($profile['email']))
                    <a href="mailto:{{ $profile['email'] }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-200 px-4 text-sm font-medium text-slate-600 hover:bg-slate-50">
                        {{ $profile['email'] }}
                    </a>
                @endif
            </div>
        </header>

        {{-- Skills --}}
        @if(count($skills) > 0)
            <section>
                <h2 class="text-sm font-mono font-bold text-slate-500">KEAHLIAN UTAMA</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($skills as $skill)
                        <span class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-800">{{ $skill }}</span>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Rate Card / Services --}}
        @if(count($services) > 0)
            <section>
                <h2 class="text-sm font-mono font-bold text-slate-500">LAYANAN &amp; RATE CARD</h2>
                <div class="mt-3 divide-y divide-slate-200 rounded-2xl border border-slate-200">
                    @foreach($services as $svc)
                        <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">{{ $svc['name'] ?? '' }}</h3>
                                @if(!empty($svc['turnaround']))
                                    <p class="text-xs text-slate-500">Estimasi: {{ $svc['turnaround'] }}</p>
                                @endif
                            </div>
                            <p class="text-sm font-extrabold tabular-nums" style="color: var(--accent);">{{ $svc['rate_label'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Portfolio Case Studies --}}
        @if(count($portfolio) > 0)
            <section>
                <h2 class="text-sm font-mono font-bold text-slate-500">KARYA PILIHAN</h2>
                <div class="mt-3 grid gap-4 sm:grid-cols-2">
                    @foreach($portfolio as $work)
                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white flex flex-col justify-between">
                            <div>
                                <div class="aspect-[16/10] bg-slate-100">
                                    @include('templates.partials.media-img', ['path' => $work['image_path'] ?? null, 'alt' => $work['title'] ?? '', 'fallbackText' => $work['title'] ?? 'W', 'fallbackClass' => 'bg-slate-900 text-white text-xl'])
                                </div>
                                <div class="p-4">
                                    <h3 class="text-sm font-bold text-slate-900">{{ $work['title'] ?? '' }}</h3>
                                    @if(!empty($work['summary']))
                                        <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $work['summary'] }}</p>
                                    @endif
                                </div>
                            </div>
                            @if(!empty($work['project_url']))
                                <div class="px-4 pb-4">
                                    <a href="{{ $work['project_url'] }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold underline underline-offset-4" style="color: var(--accent);">Lihat Studi Kasus</a>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Work Experience Timeline --}}
        @if(count($experiences) > 0)
            <section>
                <h2 class="text-sm font-mono font-bold text-slate-500">PENGALAMAN</h2>
                <div class="mt-4 space-y-5 border-l-2 border-slate-200 pl-5">
                    @foreach($experiences as $exp)
                        <div class="relative">
                            <span class="absolute -left-[25px] top-1.5 h-2.5 w-2.5 rounded-full" style="background-color: var(--accent);"></span>
                            <p class="text-xs font-mono text-slate-500">{{ $exp['period'] ?? '' }}</p>
                            <h3 class="mt-0.5 text-sm font-bold text-slate-900">{{ $exp['role'] ?? '' }} — {{ $exp['company'] ?? '' }}</h3>
                            @if(!empty($exp['summary']))
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $exp['summary'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <x-watermark-footer :page="$page" :isPreview="$isPreview" />
    </main>
</x-layouts.microsite>
