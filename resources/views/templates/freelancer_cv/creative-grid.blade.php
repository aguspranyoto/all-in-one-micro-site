@php
    $profile = (array) data_get($payload, 'profile', []);
    $skills = (array) data_get($payload, 'skills', []);
    $experiences = (array) data_get($payload, 'experiences', []);
    $services = (array) data_get($payload, 'services', []);
    $portfolio = (array) data_get($payload, 'portfolio', []);
    $waPhone = preg_replace('/\D+/', '', (string) ($profile['whatsapp'] ?? ''));
    $hasUploadedCv = !empty($profile['cv_pdf_path']) && !$isPreview;
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" bodyClass="bg-[#F8FAFC] text-slate-900">
    {{-- Deep Indigo Studio Banner --}}
    <header class="bg-[#1E1B4B] text-white">
        <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="h-20 w-20 shrink-0 overflow-hidden rounded-full ring-4 ring-white/20">
                        @include('templates.partials.media-img', ['path' => $profile['avatar_path'] ?? null, 'alt' => $profile['full_name'] ?? $page->title, 'fallbackText' => $profile['full_name'] ?? 'C', 'fallbackClass' => 'bg-indigo-600 text-white text-2xl'])
                    </div>
                    <div>
                        <span class="rounded-full bg-indigo-500/30 px-3 py-1 text-xs font-semibold text-indigo-100">{{ $profile['availability_status'] ?? 'Tersedia' }}</span>
                        <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold">{{ $profile['full_name'] ?? $page->title }}</h1>
                        <p class="text-sm text-indigo-200">{{ $profile['headline'] ?? '' }} @if(!empty($profile['location'])) &bull; {{ $profile['location'] }} @endif</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if($waPhone !== '')
                        <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode('Halo ' . ($profile['full_name'] ?? '') . ', saya ingin mengajak kolaborasi proyek.') }}" target="_blank" rel="noopener noreferrer"
                           @if(!$isPreview) onclick="window.sliraTrackWaClick(@json($page->slug))" @endif
                           class="inline-flex min-h-[44px] items-center rounded-xl bg-white px-5 text-sm font-bold text-[#1E1B4B] hover:bg-indigo-50">
                            Ajak Kolaborasi
                        </a>
                    @endif
                    @if($hasUploadedCv)
                        <a href="{{ route('public.cv', $page->slug) }}" class="inline-flex min-h-[44px] items-center rounded-xl border border-white/25 px-4 text-sm font-semibold text-white hover:bg-white/10">Unduh CV</a>
                    @endif
                </div>
            </div>
            @if(!empty($profile['bio']))
                <p class="mt-5 max-w-2xl text-sm text-indigo-100/90 leading-relaxed">{{ $profile['bio'] }}</p>
            @endif
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-10 sm:px-6 space-y-10">
        {{-- Visual Portfolio First --}}
        @if(count($portfolio) > 0)
            <section>
                <h2 class="text-xl font-extrabold text-slate-900 mb-4">Portofolio Karya</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach($portfolio as $work)
                        <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xs">
                            <div class="aspect-[16/10] bg-indigo-50">
                                @include('templates.partials.media-img', ['path' => $work['image_path'] ?? null, 'alt' => $work['title'] ?? '', 'fallbackText' => $work['title'] ?? 'P', 'fallbackClass' => 'bg-indigo-700 text-white text-2xl'])
                            </div>
                            <div class="p-5">
                                <h3 class="text-base font-bold text-slate-900">{{ $work['title'] ?? '' }}</h3>
                                <p class="mt-1 text-sm text-slate-600">{{ $work['summary'] ?? '' }}</p>
                                @if(!empty($work['project_url']))
                                    <a href="{{ $work['project_url'] }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block text-xs font-bold" style="color: var(--accent);">Buka Proyek &rsaquo;</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="grid gap-6 md:grid-cols-2">
            @if(count($services) > 0)
                <section class="rounded-3xl border border-slate-200 bg-white p-6">
                    <h2 class="text-lg font-extrabold text-slate-900 mb-4">Paket Layanan</h2>
                    <div class="space-y-3">
                        @foreach($services as $svc)
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <h3 class="text-sm font-bold text-slate-900">{{ $svc['name'] ?? '' }}</h3>
                                <p class="mt-1 text-base font-extrabold" style="color: var(--accent);">{{ $svc['rate_label'] ?? '' }}</p>
                                @if(!empty($svc['turnaround']))<p class="text-xs text-slate-500 mt-0.5">{{ $svc['turnaround'] }}</p>@endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="rounded-3xl border border-slate-200 bg-white p-6 space-y-6">
                @if(count($skills) > 0)
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900 mb-3">Keahlian</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($skills as $skill)
                                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-800">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
                @if(count($experiences) > 0)
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900 mb-3">Pengalaman</h2>
                        <div class="space-y-3">
                            @foreach($experiences as $exp)
                                <div>
                                    <p class="text-xs font-semibold text-slate-500">{{ $exp['period'] ?? '' }}</p>
                                    <h3 class="text-sm font-bold text-slate-900">{{ $exp['role'] ?? '' }} &middot; {{ $exp['company'] ?? '' }}</h3>
                                    <p class="text-xs text-slate-600 mt-0.5">{{ $exp['summary'] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>
        </div>

        <x-watermark-footer :page="$page" :isPreview="$isPreview" />
    </main>
</x-layouts.microsite>
