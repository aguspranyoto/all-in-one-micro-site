@props([
    'page',
    'payload',
    'wishes',
    'isPreview' => false,
    'themeStyle' => 'ivory',
])
@php
    $cover = (array) data_get($payload, 'cover', []);
    $couple = (array) data_get($payload, 'couple', []);
    $events = (array) data_get($payload, 'events', []);
    $gallery = (array) data_get($payload, 'gallery', []);
    $audio = (array) data_get($payload, 'audio', []);
    $gift = (array) data_get($payload, 'digital_gift', []);
    $rsvp = (array) data_get($payload, 'rsvp', []);
    $presetTrack = (string) ($audio['preset_track'] ?? 'romantic-piano-01');
    $notes = config("moderation.audio_presets.{$presetTrack}.notes", [261.63, 329.63, 392.0, 523.25]);

    $skins = [
        'ivory' => [
            'body' => 'bg-[#FBF8F1] text-[#1F2937]',
            'coverBg' => 'bg-[#FBF8F1] text-[#1F2937]',
            'card' => 'bg-white border border-[#E7DEC8] rounded-2xl shadow-xs',
            'muted' => 'text-[#5C665B]',
            'input' => 'w-full min-h-[44px] rounded-xl border border-[#D8CEB8] bg-[#FDFBF7] px-3.5 text-sm text-[#1F2937]',
            'dark' => false,
            'frame' => 'rounded-t-[140px] rounded-b-2xl border-2 border-[#C7B796]',
            'fonts' => 'Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700',
        ],
        'emerald' => [
            'body' => 'bg-[#0B2B26] text-[#F7F3E9]',
            'coverBg' => 'bg-[#071E1A] text-[#F7F3E9]',
            'card' => 'bg-[#103831] border border-[#C6A15B]/35 rounded-2xl',
            'muted' => 'text-[#C9D6D0]',
            'input' => 'w-full min-h-[44px] rounded-xl border border-[#C6A15B]/40 bg-[#0B2B26] px-3.5 text-sm text-[#F7F3E9] placeholder:text-[#98AEA6]',
            'dark' => true,
            'frame' => 'rounded-2xl border border-[#C6A15B]/60 ring-4 ring-[#C6A15B]/15',
            'fonts' => 'Playfair+Display:ital,wght@0,500;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700',
        ],
        'arch' => [
            'body' => 'bg-[#FAF9F6] text-[#292524]',
            'coverBg' => 'bg-[#F3F1EC] text-[#292524]',
            'card' => 'bg-white border border-[#E7E5E4] rounded-3xl',
            'muted' => 'text-[#78716C]',
            'input' => 'w-full min-h-[44px] rounded-xl border border-[#D6D3D1] bg-white px-3.5 text-sm text-[#292524]',
            'dark' => false,
            'frame' => 'rounded-t-full rounded-b-xl border border-[#D6D3D1]',
            'fonts' => 'Fraunces:opsz,wght@9..144,500;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700',
        ],
        'javanese' => [
            'body' => 'bg-[#231710] text-[#F5EAD6]',
            'coverBg' => 'bg-[#1A100B] text-[#F5EAD6]',
            'card' => 'bg-[#2E1F16] border border-[#B78436]/40 rounded-2xl',
            'muted' => 'text-[#D6C1A3]',
            'input' => 'w-full min-h-[44px] rounded-xl border border-[#B78436]/45 bg-[#231710] px-3.5 text-sm text-[#F5EAD6]',
            'dark' => true,
            'frame' => 'rounded-t-[100px] rounded-b-xl border-2 border-[#B78436]/70',
            'fonts' => 'Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700',
        ],
    ];

    $s = $skins[$themeStyle] ?? $skins['ivory'];
@endphp

<x-layouts.microsite :page="$page" :isPreview="$isPreview" :bodyClass="$s['body']" :fonts="$s['fonts']">
    <div x-data="invitationExperience({ skipCover: {{ $isPreview ? 'true' : 'false' }}, audioEnabled: {{ !empty($audio['enabled']) ? 'true' : 'false' }}, notes: {{ json_encode($notes) }} })">

        {{-- Fullscreen Cover Gate with ?to= Guest Name via x-text (NEVER x-html) --}}
        <div x-show="!opened" class="fixed inset-0 z-50 flex items-center justify-center p-6 {{ $s['coverBg'] }}">
            <div class="w-full max-w-md text-center {{ $s['card'] }} p-8 sm:p-10">
                @if($themeStyle === 'javanese')
                    <svg class="mx-auto mb-4 h-8 w-24 opacity-80" viewBox="0 0 120 32" fill="none" aria-hidden="true">
                        <path d="M10 16 L30 6 L60 16 L90 6 L110 16 L90 26 L60 16 L30 26 Z" stroke="var(--accent)" stroke-width="1.5"/>
                    </svg>
                @elseif($themeStyle === 'ivory')
                    <svg class="mx-auto mb-4 h-8 w-20 opacity-80" viewBox="0 0 80 32" fill="none" aria-hidden="true">
                        <path d="M10 24C22 10 34 8 40 16C46 8 58 10 70 24" stroke="var(--accent)" stroke-width="1.5" stroke-linecap="round"/>
                        <circle cx="40" cy="10" r="2.5" fill="var(--accent)"/>
                    </svg>
                @endif

                <p class="text-xs font-medium tracking-[0.22em] uppercase {{ $s['muted'] }}">{{ $cover['title'] ?? 'The Wedding of' }}</p>
                <p class="mt-3 text-4xl sm:text-5xl font-serif font-bold leading-tight" style="color: var(--accent);">
                    {{ $cover['couple_short_name'] ?? $page->title }}
                </p>

                <div class="mt-7 pt-6 border-t {{ $s['dark'] ? 'border-white/15' : 'border-black/10' }}">
                    <p class="text-xs {{ $s['muted'] }}">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                    <p class="mt-1.5 text-lg font-bold" x-text="guestName"></p>
                </div>

                <button type="button" @click="openInvitation()"
                        class="mt-7 inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-full px-6 text-sm font-bold text-white shadow-md transition hover:opacity-95 cursor-pointer"
                        style="background-color: var(--accent);">
                    <span>Buka Undangan</span>
                </button>
            </div>
        </div>

        {{-- Floating Music Control --}}
        @if(!empty($audio['enabled']))
            <button type="button" x-show="opened" x-cloak @click="toggleMusic()"
                    class="fixed bottom-5 right-5 z-40 flex h-12 w-12 items-center justify-center rounded-full text-white shadow-lg cursor-pointer"
                    style="background-color: var(--accent);"
                    :aria-label="playing ? 'Jeda musik latar' : 'Putar musik latar'">
                <svg x-show="playing" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25v13.5m-7.5-13.5v13.5"/></svg>
                <svg x-show="!playing" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-.99-3.467l2.31-.66a2.25 2.25 0 001.632-2.163zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 01-.99-3.467l2.31-.66A2.25 2.25 0 009 15.553z"/></svg>
            </button>
        @endif

        <main class="mx-auto max-w-xl px-4 py-10 sm:py-14 space-y-8">
            {{-- Hero Section (Single H1) --}}
            <header class="text-center {{ $s['card'] }} p-7 sm:p-10">
                <p class="text-xs font-medium tracking-[0.2em] uppercase {{ $s['muted'] }}">{{ $cover['title'] ?? 'The Wedding of' }}</p>
                <h1 class="mt-3 text-4xl sm:text-5xl font-serif font-bold leading-tight" style="color: var(--accent);">
                    {{ $cover['couple_short_name'] ?? $page->title }}
                </h1>

                @if(!empty($cover['cover_image_path']))
                    <div class="mx-auto mt-6 aspect-[4/3] max-w-sm overflow-hidden {{ $s['frame'] }}">
                        @include('templates.partials.media-img', ['path' => $cover['cover_image_path'], 'alt' => $cover['couple_short_name'] ?? $page->title])
                    </div>
                @endif

                <p class="mt-6 text-xs {{ $s['muted'] }}">Tamu Undangan: <strong class="font-semibold" x-text="guestName"></strong></p>

                @if(!empty($cover['opening_quote']))
                    <blockquote class="mt-5 text-sm italic leading-relaxed {{ $s['muted'] }}">
                        &ldquo;{{ $cover['opening_quote'] }}&rdquo;
                    </blockquote>
                @endif

                {{-- Countdown --}}
                @if(!empty($cover['event_date_iso']))
                    <div class="mt-7 grid grid-cols-4 gap-2" x-data="eventCountdown({ mode: 'date', targetIso: @json($cover['event_date_iso']) })">
                        @foreach([['days', 'Hari'], ['hours', 'Jam'], ['minutes', 'Menit'], ['seconds', 'Detik']] as [$unit, $label])
                            <div class="rounded-xl py-3 px-2 {{ $s['dark'] ? 'bg-white/5 border border-white/10' : 'bg-black/[0.03] border border-black/5' }}">
                                <p class="text-2xl font-bold tabular-nums" style="color: var(--accent);" x-text="{{ $unit }}">00</p>
                                <p class="text-[11px] {{ $s['muted'] }}">{{ $label }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </header>

            {{-- Couple Profiles --}}
            @if(count($couple) > 0)
                <section class="{{ $s['card'] }} p-6 sm:p-8 text-center">
                    <h2 class="text-2xl font-serif font-bold" style="color: var(--accent);">Mempelai</h2>
                    <div class="mt-6 grid gap-6 sm:grid-cols-2">
                        @foreach($couple as $person)
                            <div class="space-y-2.5">
                                <div class="mx-auto h-28 w-28 overflow-hidden rounded-full border-2" style="border-color: var(--accent);">
                                    @include('templates.partials.media-img', [
                                        'path' => $person['photo_path'] ?? null,
                                        'alt' => $person['full_name'] ?? '',
                                        'fallbackText' => $person['full_name'] ?? 'M',
                                        'fallbackClass' => $s['dark'] ? 'bg-white/10 text-white text-2xl font-serif' : 'bg-slate-100 text-slate-700 text-2xl font-serif',
                                    ])
                                </div>
                                <p class="text-xs font-medium {{ $s['muted'] }}">{{ $person['role'] ?? '' }}</p>
                                <h3 class="text-xl font-serif font-bold">{{ $person['full_name'] ?? '' }}</h3>
                                @if(!empty($person['parents_info']))
                                    <p class="text-xs leading-relaxed {{ $s['muted'] }}">{{ $person['parents_info'] }}</p>
                                @endif
                                @if(!empty($person['instagram']))
                                    <p class="text-xs font-medium" style="color: var(--accent);">{{ $person['instagram'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Event Schedule --}}
            @if(count($events) > 0)
                <section class="space-y-4">
                    <h2 class="text-center text-2xl font-serif font-bold" style="color: var(--accent);">Rangkaian Acara</h2>
                    <div class="grid gap-4">
                        @foreach($events as $event)
                            <article class="{{ $s['card'] }} p-6 text-center">
                                <h3 class="text-xl font-serif font-bold">{{ $event['name'] ?? '' }}</h3>
                                <p class="mt-2 text-sm font-semibold" style="color: var(--accent);">{{ $event['date_label'] ?? '' }}</p>
                                <p class="text-xs {{ $s['muted'] }}">{{ $event['time_label'] ?? '' }}</p>
                                <p class="mt-3 text-sm font-semibold">{{ $event['venue_name'] ?? '' }}</p>
                                <p class="mt-1 text-xs leading-relaxed {{ $s['muted'] }}">{{ $event['address'] ?? '' }}</p>
                                @if(!empty($event['maps_url']))
                                    <a href="{{ $event['maps_url'] }}" target="_blank" rel="noopener noreferrer"
                                       class="mt-4 inline-flex min-h-[42px] items-center justify-center rounded-full px-5 text-xs font-bold text-white transition hover:opacity-90"
                                       style="background-color: var(--accent);">
                                        Buka Petunjuk Google Maps
                                    </a>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Gallery & Optional YouTube --}}
            @if(!empty($gallery['photos']) || !empty($gallery['youtube_video_id']))
                <section class="{{ $s['card'] }} p-6">
                    <h2 class="text-center text-2xl font-serif font-bold mb-5" style="color: var(--accent);">Galeri Momen</h2>
                    @if(!empty($gallery['photos']))
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($gallery['photos'] as $idx => $photoPath)
                                <div class="aspect-square overflow-hidden rounded-xl">
                                    @include('templates.partials.media-img', ['path' => $photoPath, 'alt' => 'Galeri ' . ($idx + 1)])
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if(!empty($gallery['youtube_video_id']) && preg_match('/^[a-zA-Z0-9_-]{11}$/', (string) $gallery['youtube_video_id']))
                        <div class="mt-4 aspect-video overflow-hidden rounded-xl">
                            <iframe src="https://www.youtube-nocookie.com/embed/{{ $gallery['youtube_video_id'] }}" title="Video Pre-wedding" class="h-full w-full" loading="lazy" allowfullscreen></iframe>
                        </div>
                    @endif
                </section>
            @endif

            {{-- Digital Gift / Amplop Digital --}}
            @if(!empty($gift['enabled']))
                <section class="{{ $s['card'] }} p-6 sm:p-7 text-center">
                    <h2 class="text-2xl font-serif font-bold" style="color: var(--accent);">Tanda Kasih &amp; Amplop Digital</h2>
                    @if(!empty($gift['note']))
                        <p class="mt-2 text-xs leading-relaxed {{ $s['muted'] }}">{{ $gift['note'] }}</p>
                    @endif

                    <div class="mt-5 space-y-3">
                        @foreach((array) ($gift['accounts'] ?? []) as $idx => $acc)
                            <div class="rounded-xl p-4 flex items-center justify-between gap-3 text-left {{ $s['dark'] ? 'bg-white/5 border border-white/10' : 'bg-black/[0.025] border border-black/10' }}">
                                <div>
                                    <p class="text-xs font-bold" style="color: var(--accent);">{{ $acc['bank_name'] ?? '' }}</p>
                                    <p class="font-mono text-base font-bold">{{ $acc['account_number'] ?? '' }}</p>
                                    <p class="text-xs {{ $s['muted'] }}">a.n. {{ $acc['account_holder'] ?? '' }}</p>
                                </div>
                                <button type="button" @click="copyAccount('acc_{{ $idx }}', @json((string) ($acc['account_number'] ?? '')))"
                                        class="min-h-[40px] rounded-lg px-3.5 text-xs font-bold text-white cursor-pointer shrink-0"
                                        style="background-color: var(--accent);">
                                    <span x-text="copiedKey === 'acc_{{ $idx }}' ? 'Tersalin!' : 'Salin Nomor'"></span>
                                </button>
                            </div>
                        @endforeach
                    </div>

                    @if(!empty($gift['qris_image_path']))
                        <div class="mt-5 mx-auto max-w-[220px] rounded-2xl bg-white p-3">
                            @include('templates.partials.media-img', ['path' => $gift['qris_image_path'], 'alt' => 'QRIS Amplop Digital', 'class' => 'w-full h-auto rounded-lg'])
                        </div>
                    @endif
                </section>
            @endif

            {{-- RSVP & Public Wishes --}}
            @if(!empty($rsvp['enabled']))
                <section id="rsvp" class="{{ $s['card'] }} p-6 sm:p-7">
                    <h2 class="text-center text-2xl font-serif font-bold" style="color: var(--accent);">Konfirmasi Kehadiran &amp; Ucapan</h2>

                    @if($isPreview)
                        <p class="mt-4 text-center text-xs {{ $s['muted'] }}">Formulir RSVP &amp; buku tamu aktif setelah undangan diterbitkan.</p>
                    @else
                        <form method="POST" action="{{ route('public.submit', $page->slug) }}"
                              x-data="csrfGuard('{{ csrf_token() }}')" @focusin="ensureFreshToken()"
                              class="mt-5 space-y-3.5">
                            <input type="hidden" name="_token" :value="token">
                            <input type="hidden" name="submission_type" value="rsvp_wish">
                            <input type="hidden" name="form_rendered_at" value="{{ encrypt((string) now()->timestamp) }}">
                            <div class="hidden" aria-hidden="true"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>

                            <div>
                                <label for="rsvp_name" class="block text-xs font-semibold mb-1">Nama Anda</label>
                                <input id="rsvp_name" name="sender_name" type="text" value="{{ old('sender_name') }}" required maxlength="100" class="{{ $s['input'] }}">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="rsvp_status" class="block text-xs font-semibold mb-1">Kehadiran</label>
                                    <select id="rsvp_status" name="attendance_status" required class="{{ $s['input'] }}">
                                        <option value="hadir">InsyaAllah Hadir</option>
                                        <option value="ragu">Masih Ragu</option>
                                        <option value="tidak_hadir">Berhalangan Hadir</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="rsvp_guests" class="block text-xs font-semibold mb-1">Jumlah Tamu</label>
                                    <input id="rsvp_guests" name="guest_count" type="number" min="0" max="10" value="{{ old('guest_count', 1) }}" class="{{ $s['input'] }}">
                                </div>
                            </div>

                            <div>
                                <label for="rsvp_msg" class="block text-xs font-semibold mb-1">Ucapan &amp; Doa</label>
                                <textarea id="rsvp_msg" name="message" rows="3" required maxlength="500" placeholder="Tuliskan doa terbaik untuk kedua mempelai..." class="{{ $s['input'] }} py-2.5">{{ old('message') }}</textarea>
                            </div>

                            <button type="submit" class="min-h-[46px] w-full rounded-xl text-sm font-bold text-white cursor-pointer transition hover:opacity-95" style="background-color: var(--accent);">
                                Kirim Ucapan &amp; RSVP
                            </button>
                        </form>
                    @endif

                    @if(!empty($rsvp['show_public_wishes']) && $wishes->count() > 0)
                        <div class="mt-7 pt-6 border-t {{ $s['dark'] ? 'border-white/15' : 'border-black/10' }} space-y-3">
                            <h3 class="text-sm font-bold">Ucapan Tamu ({{ $wishes->count() }})</h3>
                            @foreach($wishes as $wish)
                                <div class="rounded-xl p-3.5 {{ $s['dark'] ? 'bg-white/5' : 'bg-black/[0.025]' }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-bold">{{ $wish->sender_name }}</p>
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $s['dark'] ? 'bg-white/10' : 'bg-black/5' }}">
                                            {{ match($wish->attendance_status) { 'hadir' => 'Hadir', 'tidak_hadir' => 'Berhalangan', default => 'Ragu' } }}
                                        </span>
                                    </div>
                                    <p class="mt-1.5 text-xs leading-relaxed {{ $s['muted'] }}">{{ $wish->message }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif

            <x-watermark-footer :page="$page" :isPreview="$isPreview" :dark="$s['dark']" />
        </main>
    </div>
</x-layouts.microsite>
