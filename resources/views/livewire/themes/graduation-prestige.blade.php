@php
    $styles = $invitation->custom_styles ?? [];
    $celebrant = $invitation->eventData('celebrant', []);
    $host = $invitation->eventData('host', []);
    $details = $invitation->eventData('details', []);
    $primaryEvent = $invitation->eventData('events.primary', []);
    $secondaryEnabled = (bool) $invitation->eventData('events.secondary_enabled', false);
    $secondaryEvent = $invitation->eventData('events.secondary', []);
    $closingNote = trim((string) $invitation->eventData('closing_note', ''))
        ?: 'Terima kasih atas doa restu, dukungan, dan kebersamaan selama menempuh pendidikan. Kehadiran Anda akan melengkapi kebahagiaan kami.';

    $palette = [
        'primary' => '#16263B',
        'primary_dark' => '#0D1928',
        'primary_soft' => 'rgba(22, 38, 59, 0.08)',
        'accent' => '#C59B43',
        'accent_soft' => 'rgba(197, 155, 67, 0.14)',
        'accent_light' => '#E9D29A',
        'bg' => '#FBF9F4',
        'outer_bg' => '#0B1420',
        'surface' => '#FFFFFF',
        'heading' => '#16263B',
        'text' => '#253142',
        'muted' => '#5C697A',
        'border' => 'rgba(197, 155, 67, 0.30)',
        'navy_border' => 'rgba(22, 38, 59, 0.12)',
    ];

    $fullName = trim((string) ($celebrant['full_name'] ?? '')) ?: ($invitation->groom_name ?: 'Nadia Azzahra, S.Kom');
    $nickname = trim((string) ($celebrant['nickname'] ?? '')) ?: $fullName;
    $degree = trim((string) ($celebrant['degree'] ?? ''));
    $institution = trim((string) ($celebrant['institution'] ?? ''));
    $faculty = trim((string) ($celebrant['faculty'] ?? ''));
    $major = trim((string) ($celebrant['major'] ?? ''));
    $classYear = trim((string) ($celebrant['class_year'] ?? ''));
    $honor = trim((string) ($celebrant['honor'] ?? ''));
    $bio = trim((string) ($celebrant['bio'] ?? ''));

    $celebrantPhoto = ! empty($celebrant['photo']) ? img_url($celebrant['photo']) : null;
    $coverPhoto = $invitation->cover_image ? img_url($invitation->cover_image) : $celebrantPhoto;
    $quotePhoto = ! empty($styles['quote_image']) ? img_url($styles['quote_image']) : null;

    $coverSubtitle = trim((string) ($styles['cover_subtitle'] ?? '')) ?: 'Graduation Celebration';
    $coverTitle = trim((string) ($styles['cover_title'] ?? '')) ?: $fullName;
    $welcomeMessage = trim((string) ($styles['welcome_message'] ?? ''))
        ?: 'Alhamdulillah, dengan rasa syukur atas tuntasnya perjalanan studi ini, kami mengundang Bapak/Ibu, keluarga, serta sahabat untuk hadir dan berbagi kebahagiaan di hari wisuda.';
    $quoteTitle = trim((string) ($styles['quote_title'] ?? '')) ?: 'UCAPAN SYUKUR';
    $quoteText = trim((string) ($styles['quran_verse'] ?? ''))
        ?: 'Allah akan meninggikan orang-orang yang beriman di antaramu dan orang-orang yang diberi ilmu pengetahuan beberapa derajat.';
    $quoteRef = array_key_exists('quran_ref', $styles) ? trim((string) ($styles['quran_ref'] ?? '')) : 'Q.S. Al-Mujadilah : 11';

    $hostName = trim((string) ($host['name'] ?? ''));
    $hostNote = trim((string) ($host['note'] ?? ''));
    $dressCode = trim((string) ($details['dress_code'] ?? ''));
    $giftNote = trim((string) ($details['gift_note'] ?? ''))
        ?: 'Doa dan kehadiran Anda adalah apresiasi terindah bagi kami. Bila berkenan berbagi tanda kasih, dapat melalui:';

    $countdownEnabled = (bool) ($styles['countdown_enabled'] ?? true);
    $galleryPhotos = $invitation->exists && $invitation->photos->isNotEmpty()
        ? $invitation->photos
        : collect($invitation->gallery_images ?? []);
    $hasGallery = ($invitation->enable_gallery ?? true) && $galleryPhotos->isNotEmpty();
    $hasGift = ($invitation->enable_gift ?? false) && ! empty($invitation->bank_accounts);
    $hasRsvp = ($invitation->enable_rsvp ?? true) || ($invitation->enable_wishes ?? true);

    $academicFacts = array_values(array_filter([
        $institution !== '' ? ['label' => 'Universitas / Institusi', 'value' => $institution] : null,
        $faculty !== '' ? ['label' => 'Fakultas', 'value' => $faculty] : null,
        $major !== '' ? ['label' => 'Program Studi', 'value' => $major] : null,
        $classYear !== '' ? ['label' => 'Angkatan', 'value' => $classYear] : null,
    ]));

    $formatSession = function (array $session, string $fallbackTitle, string $sessionKey) use ($invitation, $primaryEvent): array {
        $dateRaw = $session['date'] ?? ($primaryEvent['date'] ?? null);
        $dateFormatted = $dateRaw ? \Carbon\Carbon::parse($dateRaw)->locale('id')->translatedFormat('l, d F Y') : '-';
        $start = trim((string) ($session['time'] ?? '08:30')) ?: '08:30';
        $end = trim((string) ($session['end_time'] ?? 'Selesai'));
        $timeLabel = ($end === '' || strcasecmp($end, 'selesai') === 0)
            ? $invitation->formatCustomTime($start, '08:30', true)
            : $invitation->formatCustomTime($start, '08:30', false).' - '.$end;

        $venue = trim((string) ($session['venue'] ?? '')) ?: trim((string) ($primaryEvent['venue'] ?? ''));
        $address = trim((string) ($session['address'] ?? '')) ?: trim((string) ($primaryEvent['address'] ?? ''));
        $mapsLink = trim((string) ($session['maps_link'] ?? '')) ?: trim((string) ($primaryEvent['maps_link'] ?? ''));
        $title = trim((string) ($session['title'] ?? '')) ?: $fallbackTitle;

        $calUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
            .'&text='.rawurlencode($title.' - '.$invitation->title)
            .'&dates='.$invitation->googleCalendarDates($sessionKey)
            .'&location='.rawurlencode(trim($venue.' '.$address));

        return compact('title', 'dateFormatted', 'timeLabel', 'venue', 'address', 'mapsLink', 'calUrl');
    };

    $sessions = [$formatSession($primaryEvent, 'Prosesi Wisuda', 'primary')];
    if ($secondaryEnabled && ! empty($secondaryEvent['date'])) {
        $sessions[] = $formatSession($secondaryEvent, 'Syukuran & Ramah Tamah', 'secondary');
    }
@endphp

@once
    @push('fonts')
        <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endpush

    @push('styles')
        <style>
            @keyframes gradFloat { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-5px); } }
            .grad-float { animation: gradFloat 6s ease-in-out infinite; }
        </style>
    @endpush
@endonce

<div
    x-data="{
        opened: false,
        openInvitation() {
            this.opened = true;
            this.$dispatch('play-invitation-audio');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }"
    class="min-h-screen w-full flex justify-center selection:bg-amber-200/40"
    style="
        background: {{ $palette['outer_bg'] }};
        --theme-primary: {{ $palette['primary'] }};
        --theme-primary-dark: {{ $palette['primary_dark'] }};
        --theme-primary-soft: {{ $palette['primary_soft'] }};
        --theme-accent: {{ $palette['accent'] }};
        --theme-accent-soft: {{ $palette['accent_soft'] }};
        --theme-bg: {{ $palette['bg'] }};
        --theme-surface: {{ $palette['surface'] }};
        --theme-heading: {{ $palette['heading'] }};
        --theme-text: {{ $palette['text'] }};
        --theme-muted: {{ $palette['muted'] }};
        --theme-border: {{ $palette['border'] }};
        --theme-font-heading: 'Cinzel', Georgia, serif;
        --theme-font-serif: 'Cormorant Garamond', Georgia, serif;
        --theme-font-body: 'Plus Jakarta Sans', system-ui, sans-serif;
        font-family: var(--theme-font-body);
    "
>
    <!-- Mobile Frame -->
    <div
        class="w-full max-w-[460px] min-h-screen relative overflow-hidden shadow-2xl"
        style="background: var(--theme-bg); color: var(--theme-text);"
        :class="opened ? '' : 'max-h-screen overflow-hidden'"
    >
        <!-- Subtle Parchment Glow -->
        <div class="pointer-events-none absolute -top-20 -right-20 w-56 h-56 rounded-full blur-3xl opacity-25"
             style="background: var(--theme-accent);"></div>
        <div class="pointer-events-none absolute top-1/3 -left-24 w-56 h-56 rounded-full blur-3xl opacity-15"
             style="background: var(--theme-primary);"></div>

        <!-- ═══════════════════════ COVER GATE AKADEMIK ═══════════════════════ -->
        <div
            x-show="!opened"
            x-transition:leave="transition ease-in duration-500"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-105"
            class="fixed inset-0 z-[200] flex justify-center"
            style="background: {{ $palette['outer_bg'] }};"
        >
            <div class="w-full max-w-[460px] min-h-screen relative flex flex-col items-center justify-between px-7 py-10 text-center overflow-hidden text-white"
                 style="background: linear-gradient(165deg, #1A2D46 0%, #16263B 52%, #0D1928 100%);">

                <!-- Diploma Double Hairline Border -->
                <div class="pointer-events-none absolute inset-4 rounded-[26px] border" style="border-color: rgba(197, 155, 67, 0.34);"></div>
                <div class="pointer-events-none absolute inset-6 rounded-[20px] border" style="border-color: rgba(197, 155, 67, 0.16);"></div>

                <!-- Ambient Gold Glow -->
                <div class="pointer-events-none absolute -top-16 left-1/2 -translate-x-1/2 w-72 h-72 rounded-full blur-3xl opacity-25"
                     style="background: {{ $palette['accent'] }};"></div>

                <!-- Top Academic Crest & Eyebrow -->
                <div class="relative z-10 flex flex-col items-center pt-3">
                    <svg class="w-11 h-11 mb-2.5" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <path d="M32 10L6 22L32 34L58 22L32 10Z" stroke="#E9D29A" stroke-width="2.2" stroke-linejoin="round" fill="rgba(197,155,67,0.18)"/>
                        <path d="M16 27V41C16 45.5 23.2 49 32 49C40.8 49 48 45.5 48 41V27" stroke="#C59B43" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M54 24V40" stroke="#E9D29A" stroke-width="2.2" stroke-linecap="round"/>
                        <circle cx="54" cy="43" r="3" fill="#C59B43"/>
                    </svg>
                    <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full text-[10px] font-semibold uppercase tracking-[0.26em] border"
                          style="background: rgba(197, 155, 67, 0.12); border-color: rgba(197, 155, 67, 0.4); color: {{ $palette['accent_light'] }};">
                        {{ $coverSubtitle }}
                    </span>
                </div>

                <!-- Center Toga Medallion + Graduate Name -->
                <div class="relative z-10 flex flex-col items-center my-auto py-4 px-2">
                    <div class="relative w-40 h-44 rounded-t-[84px] rounded-b-2xl p-1.5 border shadow-2xl grad-float"
                         style="border-color: rgba(233, 210, 154, 0.55); background: rgba(255, 255, 255, 0.06);">
                        <div class="w-full h-full rounded-t-[78px] rounded-b-xl overflow-hidden flex flex-col items-center justify-center relative"
                             style="background: radial-gradient(circle at 50% 35%, rgba(197,155,67,0.22), rgba(13,25,40,0.85));">
                            @if($coverPhoto)
                                <img src="{{ $coverPhoto }}" alt="{{ $fullName }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-5xl">🎓</span>
                                @if($classYear !== '')
                                    <span class="mt-2 px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-[0.18em]"
                                          style="background: rgba(197,155,67,0.22); color: {{ $palette['accent_light'] }};">
                                        {{ $classYear }}
                                    </span>
                                @endif
                            @endif
                        </div>

                        @if($honor !== '')
                            <div class="absolute -bottom-3 left-1/2 -translate-x-1/2 px-3.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-[0.16em] shadow-md whitespace-nowrap"
                                 style="background: linear-gradient(135deg, #D9B35C 0%, #B38632 100%); color: #0D1928;">
                                ✦ {{ $honor }}
                            </div>
                        @endif
                    </div>

                    <h1 class="mt-7 text-2xl sm:text-3xl font-bold leading-snug tracking-wide text-white"
                        style="font-family: var(--theme-font-heading);">
                        {{ $coverTitle }}
                    </h1>

                    @if($degree !== '')
                        <p class="mt-1.5 text-sm italic font-medium"
                           style="font-family: var(--theme-font-serif); color: {{ $palette['accent_light'] }};">
                            {{ $degree }}
                        </p>
                    @endif

                    @if($institution !== '')
                        <p class="mt-2 text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-300">
                            {{ $institution }}
                        </p>
                    @endif

                    @if(! empty($sessions[0]['dateFormatted']) && $sessions[0]['dateFormatted'] !== '-')
                        <p class="mt-2 text-[11px] tracking-wider text-slate-400">
                            {{ $sessions[0]['dateFormatted'] }}
                        </p>
                    @endif
                </div>

                <!-- Bottom Guest Card + Open CTA -->
                <div class="relative z-10 w-full space-y-3.5 px-2 pb-1">
                    <div class="rounded-2xl px-5 py-3 border backdrop-blur-sm"
                         style="background: rgba(255, 255, 255, 0.06); border-color: rgba(197, 155, 67, 0.34);">
                        <p class="text-[10px] uppercase tracking-[0.22em] font-semibold" style="color: {{ $palette['accent_light'] }};">
                            Kepada Yth. Bapak/Ibu/Sahabat
                        </p>
                        <p class="mt-1 text-base font-bold text-white truncate">
                            {{ $guestName }}
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="openInvitation()"
                        class="w-full py-3.5 px-6 rounded-full text-sm font-bold shadow-lg transition-transform active:scale-95 flex items-center justify-center gap-2 cursor-pointer"
                        style="background: linear-gradient(135deg, #DFBE6F 0%, #C59B43 60%, #A97E2A 100%); color: #0D1928;"
                    >
                        <span>🎓</span>
                        <span>Buka Undangan</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════ MAIN STAGE ═══════════════════════ -->
        <main class="relative z-10 pb-28">
            <!-- 1. HERO & COUNTDOWN -->
            <section id="sec-home" class="px-6 pt-12 pb-10 text-center">
                <!-- Laurel Divider -->
                <div class="inline-flex items-center gap-2 text-[11px] uppercase tracking-[0.26em] font-semibold"
                     style="color: var(--theme-accent);">
                    <span>✦</span>
                    <span>{{ $coverSubtitle }}</span>
                    <span>✦</span>
                </div>

                @if($honor !== '')
                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-4 py-1 rounded-full text-[11px] font-bold uppercase tracking-[0.18em] border"
                              style="background: var(--theme-accent-soft); border-color: var(--theme-border); color: var(--theme-primary);">
                            🏅 {{ $honor }}
                        </span>
                    </div>
                @endif

                <h2 class="mt-4 text-3xl sm:text-[34px] font-bold leading-snug tracking-wide"
                    style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                    {{ $coverTitle }}
                </h2>

                @if($institution !== '')
                    <p class="mt-1.5 text-base italic font-semibold"
                       style="font-family: var(--theme-font-serif); color: var(--theme-accent);">
                        {{ $institution }}
                    </p>
                @endif

                <p class="mt-4 text-sm leading-relaxed max-w-sm mx-auto" style="color: var(--theme-muted);">
                    {{ $welcomeMessage }}
                </p>

                @if($countdownEnabled)
                    <div class="mt-7">
                        <p class="text-[11px] uppercase tracking-[0.22em] font-semibold mb-3" style="color: var(--theme-primary);">
                            Hitung Mundur Prosesi
                        </p>
                        <x-themes.child.countdown :target-iso="$invitation->countdownIso()" />
                    </div>
                @endif
            </section>

            <!-- 2. PROFIL WISUDAWAN -->
            <section id="sec-profile" class="px-6 py-6">
                <div class="rounded-3xl p-6 text-center border shadow-sm relative overflow-hidden"
                     style="background: var(--theme-surface); border-color: var(--theme-border);">
                    <div class="pointer-events-none absolute inset-2.5 rounded-[20px] border"
                         style="border-color: {{ $palette['navy_border'] }};"></div>

                    <div class="relative z-10">
                        <p class="text-[11px] uppercase tracking-[0.26em] font-semibold" style="color: var(--theme-accent);">
                            The Graduate
                        </p>

                        <div class="mt-5 mx-auto w-32 h-32 rounded-full p-1 border-2 shadow-md"
                             style="border-color: var(--theme-accent);">
                            <div class="w-full h-full rounded-full overflow-hidden flex items-center justify-center"
                                 style="background: linear-gradient(145deg, #16263B, #253C5C);">
                                @if($celebrantPhoto)
                                    <img src="{{ $celebrantPhoto }}" alt="{{ $fullName }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-5xl">🎓</span>
                                @endif
                            </div>
                        </div>

                        <h3 class="mt-5 text-2xl font-bold leading-snug tracking-wide"
                            style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            {{ $fullName }}
                        </h3>

                        @if($degree !== '')
                            <p class="mt-1 text-base italic font-semibold"
                               style="font-family: var(--theme-font-serif); color: var(--theme-accent);">
                                {{ $degree }}
                            </p>
                        @endif

                        @if($academicFacts !== [])
                            <div class="mt-5 grid grid-cols-1 gap-2 text-left">
                                @foreach($academicFacts as $fact)
                                    <div class="rounded-2xl px-4 py-2.5 border flex items-center justify-between gap-3"
                                         style="background: var(--theme-bg); border-color: {{ $palette['navy_border'] }};">
                                        <span class="text-[10px] uppercase tracking-[0.16em] font-semibold shrink-0" style="color: var(--theme-muted);">
                                            {{ $fact['label'] }}
                                        </span>
                                        <span class="text-xs font-bold text-right" style="color: var(--theme-heading);">
                                            {{ $fact['value'] }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if($bio !== '')
                            <p class="mt-5 text-xs sm:text-sm leading-relaxed max-w-xs mx-auto" style="color: var(--theme-muted);">
                                {{ $bio }}
                            </p>
                        @endif

                        @if($hostName !== '')
                            <div class="mt-5 pt-4 border-t" style="border-color: var(--theme-border);">
                                <p class="text-[10px] uppercase tracking-[0.22em] font-semibold" style="color: var(--theme-muted);">
                                    Keluarga Wisudawan
                                </p>
                                <p class="mt-1 text-sm font-bold" style="color: var(--theme-heading);">
                                    {{ $hostName }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            <!-- 3. KUTIPAN SYUKUR -->
            <section class="px-6 py-4">
                <div class="rounded-3xl p-6 text-center border shadow-md relative overflow-hidden text-white"
                     style="background: linear-gradient(140deg, #16263B 0%, #0D1928 100%); border-color: rgba(197, 155, 67, 0.36);">
                    <div class="pointer-events-none absolute inset-2.5 rounded-[20px] border"
                         style="border-color: rgba(197, 155, 67, 0.18);"></div>

                    <div class="relative z-10">
                        @if($quotePhoto)
                            <img src="{{ $quotePhoto }}" alt="Kutipan Wisuda" class="w-24 h-24 rounded-2xl object-cover mx-auto mb-4 border-2 shadow-md" style="border-color: rgba(233,210,154,0.5);">
                        @endif
                        <p class="text-[10px] uppercase tracking-[0.28em] font-semibold" style="color: {{ $palette['accent_light'] }};">
                            {{ $quoteTitle }}
                        </p>
                        <p class="mt-3 text-base italic leading-relaxed text-slate-100" style="font-family: var(--theme-font-serif);">
                            “{{ $quoteText }}”
                        </p>
                        @if($quoteRef !== '')
                            <p class="mt-3 text-xs font-semibold tracking-wider" style="color: {{ $palette['accent_light'] }};">
                                — {{ $quoteRef }} —
                            </p>
                        @endif
                    </div>
                </div>
            </section>

            <!-- 4. JADWAL PROSESI & DRESS CODE -->
            <section id="sec-event" class="px-6 py-8 space-y-4">
                <div class="text-center mb-2">
                    <p class="text-[11px] uppercase tracking-[0.26em] font-semibold" style="color: var(--theme-accent);">
                        Save The Date
                    </p>
                    <h3 class="text-2xl sm:text-3xl font-bold mt-1 tracking-wide" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                        Jadwal Acara
                    </h3>
                </div>

                @foreach($sessions as $session)
                    <div class="rounded-3xl p-6 border shadow-sm text-center space-y-3"
                         style="background: var(--theme-surface); border-color: var(--theme-border);">
                        <span class="inline-block px-3.5 py-1 rounded-full text-xs font-semibold border"
                              style="background: var(--theme-accent-soft); border-color: var(--theme-border); color: var(--theme-primary);">
                            {{ $session['title'] }}
                        </span>

                        <div class="space-y-1">
                            <p class="text-base font-bold" style="color: var(--theme-heading);">{{ $session['dateFormatted'] }}</p>
                            <p class="text-xs font-semibold" style="color: var(--theme-accent);">{{ $session['timeLabel'] }}</p>
                        </div>

                        @if($session['venue'] !== '' || $session['address'] !== '')
                            <div class="pt-3 border-t space-y-1" style="border-color: {{ $palette['navy_border'] }};">
                                @if($session['venue'] !== '')
                                    <p class="text-sm font-bold" style="color: var(--theme-heading);">{{ $session['venue'] }}</p>
                                @endif
                                @if($session['address'] !== '')
                                    <p class="text-xs leading-relaxed" style="color: var(--theme-muted);">{{ $session['address'] }}</p>
                                @endif
                            </div>
                        @endif

                        <div class="pt-2 flex flex-wrap items-center justify-center gap-2">
                            @if($session['mapsLink'] !== '')
                                <a href="{{ $session['mapsLink'] }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="px-4 py-2 rounded-full text-xs font-semibold text-white shadow-sm transition-transform active:scale-95"
                                   style="background: var(--theme-primary);">
                                    📍 Buka Google Maps
                                </a>
                            @endif
                            <a href="{{ $session['calUrl'] }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="px-4 py-2 rounded-full text-xs font-semibold border transition-transform active:scale-95"
                               style="border-color: var(--theme-primary); color: var(--theme-primary);">
                                📅 Simpan Kalender
                            </a>
                        </div>
                    </div>
                @endforeach

                @if($dressCode !== '')
                    <div class="rounded-2xl p-5 border text-center"
                         style="background: var(--theme-accent-soft); border-color: var(--theme-border);">
                        <p class="text-[10px] uppercase tracking-[0.24em] font-semibold" style="color: var(--theme-primary);">
                            Dress Code
                        </p>
                        <p class="mt-1.5 text-sm font-bold" style="color: var(--theme-heading);">
                            {{ $dressCode }}
                        </p>
                    </div>
                @endif
            </section>

            <!-- 5. GALERI TOGA -->
            @if($hasGallery)
                <section id="sec-gallery" class="px-6 py-8">
                    <div class="text-center mb-5">
                        <p class="text-[11px] uppercase tracking-[0.26em] font-semibold" style="color: var(--theme-accent);">Academic Memories</p>
                        <h3 class="text-2xl sm:text-3xl font-bold mt-1 tracking-wide" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            Galeri Wisuda
                        </h3>
                    </div>
                    <x-themes.child.gallery-lightbox :photos="$galleryPhotos" />
                </section>
            @endif

            <!-- 6. TANDA KASIH DIGITAL -->
            @if($hasGift)
                <section id="sec-gift" class="px-6 py-8">
                    <div class="text-center mb-5">
                        <p class="text-[11px] uppercase tracking-[0.26em] font-semibold" style="color: var(--theme-accent);">Graduation Gift</p>
                        <h3 class="text-2xl sm:text-3xl font-bold mt-1 tracking-wide" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            Tanda Kasih Digital
                        </h3>
                        <p class="text-xs mt-1.5" style="color: var(--theme-muted);">
                            {{ $giftNote }}
                        </p>
                    </div>
                    <x-themes.child.gift-cards :accounts="$invitation->bank_accounts" />
                </section>
            @endif

            <!-- 7. RSVP & UCAPAN SELAMAT -->
            @if($hasRsvp)
                <section id="sec-rsvp" class="px-6 py-8">
                    <div class="text-center mb-5">
                        <p class="text-[11px] uppercase tracking-[0.26em] font-semibold" style="color: var(--theme-accent);">Congratulations &amp; RSVP</p>
                        <h3 class="text-2xl sm:text-3xl font-bold mt-1 tracking-wide" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            Ucapan &amp; Kehadiran
                        </h3>
                    </div>
                    <x-themes.child.rsvp-wishes
                        :wishes="$wishes"
                        :total-wishes-count="$totalWishesCount"
                        :enable-rsvp="$invitation->enable_rsvp ?? true"
                        :enable-wishes="$invitation->enable_wishes ?? true"
                        :rsvp-status="$rsvpStatus"
                        confirmed-label="Ya, Saya Hadir"
                        placeholder="Tulis ucapan selamat wisuda & doa terbaik untuk {{ $nickname }}..."
                    />
                </section>
            @endif

            <!-- 8. PENUTUP -->
            <footer class="px-6 pt-8 pb-6 text-center">
                <div class="rounded-3xl p-6 border" style="background: var(--theme-surface); border-color: var(--theme-border);">
                    <p class="text-xs leading-relaxed" style="color: var(--theme-muted);">{{ $closingNote }}</p>
                    <p class="mt-4 text-lg font-bold tracking-wide" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                        Terima Kasih Atas Doa &amp; Kehadiran
                    </p>
                    @if($hostName !== '')
                        <p class="mt-2 text-xs font-bold" style="color: var(--theme-accent);">
                            {{ $hostName }}
                        </p>
                    @endif
                    @if($hostNote !== '')
                        <p class="mt-1 text-xs" style="color: var(--theme-muted);">{{ $hostNote }}</p>
                    @endif
                </div>
            </footer>
        </main>

        <!-- Audio Player -->
        <x-themes.child.audio-player :music-url="$invitation->background_music" />

        <!-- Floating Bottom Navigation -->
        <nav x-show="opened" x-cloak
             class="fixed bottom-3 left-1/2 -translate-x-1/2 z-[170] w-[calc(100%-2rem)] max-w-[428px] rounded-full px-3 py-2 shadow-xl border backdrop-blur-md flex items-center justify-around text-white text-[11px] font-medium"
             style="background: {{ $palette['primary_dark'] }}EB; border-color: rgba(197, 155, 67, 0.32);">
            <a href="#sec-home" class="px-2.5 py-1 rounded-full hover:bg-white/15 transition-colors">Beranda</a>
            <a href="#sec-profile" class="px-2.5 py-1 rounded-full hover:bg-white/15 transition-colors">Wisudawan</a>
            <a href="#sec-event" class="px-2.5 py-1 rounded-full hover:bg-white/15 transition-colors">Jadwal</a>
            @if($hasGallery)
                <a href="#sec-gallery" class="px-2.5 py-1 rounded-full hover:bg-white/15 transition-colors">Galeri</a>
            @endif
            @if($hasRsvp)
                <a href="#sec-rsvp" class="px-2.5 py-1 rounded-full hover:bg-white/15 transition-colors">Ucapan</a>
            @endif
        </nav>
    </div>
</div>
