@php
    $styles = $invitation->custom_styles ?? [];
    $celebrant = $invitation->eventData('celebrant', []);
    $host = $invitation->eventData('host', []);
    $details = $invitation->eventData('details', []);
    $primaryEvent = $invitation->eventData('events.primary', []);
    $secondaryEnabled = (bool) $invitation->eventData('events.secondary_enabled', false);
    $secondaryEvent = $invitation->eventData('events.secondary', []);
    $closingNote = trim((string) $invitation->eventData('closing_note', ''))
        ?: 'Kehadiran, doa, dan tawa kalian akan membuat hari spesial ini semakin tak terlupakan.';

    $isPlayful = ($celebrant['style_preset'] ?? 'elegant') === 'playful';
    $palette = $isPlayful
        ? [
            'primary' => '#E06349',
            'primary_dark' => '#B3422E',
            'primary_soft' => 'rgba(224, 99, 73, 0.12)',
            'accent' => '#3A8CA3',
            'bg' => '#FFFBF4',
            'outer_bg' => '#222C34',
            'surface' => '#FFFFFF',
            'heading' => '#243038',
            'text' => '#34414B',
            'muted' => '#6A7882',
            'border' => 'rgba(224, 99, 73, 0.22)',
            'quote_bg' => 'linear-gradient(135deg, #E06349 0%, #C94D38 100%)',
            'quote_accent' => '#FFE8B6',
        ]
        : [
            'primary' => '#B8863B',
            'primary_dark' => '#2B211E',
            'primary_soft' => 'rgba(184, 134, 59, 0.12)',
            'accent' => '#BE5A6A',
            'bg' => '#FBF8F3',
            'outer_bg' => '#181413',
            'surface' => '#FFFFFF',
            'heading' => '#261E1B',
            'text' => '#3C302B',
            'muted' => '#7A6A62',
            'border' => 'rgba(184, 134, 59, 0.24)',
            'quote_bg' => 'linear-gradient(135deg, #2B211E 0%, #44312B 100%)',
            'quote_accent' => '#F2D49B',
        ];

    $fullName = trim((string) ($celebrant['full_name'] ?? '')) ?: ($invitation->groom_name ?: 'Aurelia Putri Nabila');
    $nickname = trim((string) ($celebrant['nickname'] ?? '')) ?: $fullName;
    $age = trim((string) ($celebrant['age'] ?? ''));
    $ageLabel = trim((string) ($celebrant['age_label'] ?? '')) ?: ($age !== '' ? "Turning {$age}" : 'Birthday Celebration');
    $bio = trim((string) ($celebrant['bio'] ?? ''));
    $celebrantPhoto = ! empty($celebrant['photo']) ? img_url($celebrant['photo']) : null;
    $coverPhoto = $invitation->cover_image ? img_url($invitation->cover_image) : $celebrantPhoto;
    $quotePhoto = ! empty($styles['quote_image']) ? img_url($styles['quote_image']) : null;

    $coverSubtitle = trim((string) ($styles['cover_subtitle'] ?? '')) ?: $ageLabel;
    $coverTitle = trim((string) ($styles['cover_title'] ?? '')) ?: $nickname;
    $welcomeMessage = trim((string) ($styles['welcome_message'] ?? ''))
        ?: 'Dengan penuh rasa syukur dan kebahagiaan, kami mengundang sahabat dan keluarga tercinta untuk merayakan hari spesial ini bersama.';
    $quoteTitle = trim((string) ($styles['quote_title'] ?? '')) ?: 'A NEW CHAPTER';
    $quoteText = trim((string) ($styles['quran_verse'] ?? ''))
        ?: 'Semoga di usia yang baru ini selalu dilimpahkan kesehatan, kebahagiaan, keberkahan, dan setiap langkah didekatkan pada impian terbaik.';
    $quoteRef = array_key_exists('quran_ref', $styles) ? trim((string) ($styles['quran_ref'] ?? '')) : 'Doa & Harapan Ulang Tahun';

    $hostName = trim((string) ($host['name'] ?? ''));
    $hostNote = trim((string) ($host['note'] ?? ''));
    $dressCode = trim((string) ($details['dress_code'] ?? ''));
    $giftNote = trim((string) ($details['gift_note'] ?? ''))
        ?: 'Kehadiran dan doa terbaik kalian adalah kado terindah. Bila berkenan berbagi tanda kasih, dapat melalui:';

    $countdownEnabled = (bool) ($styles['countdown_enabled'] ?? true);
    $galleryPhotos = $invitation->exists && $invitation->photos->isNotEmpty()
        ? $invitation->photos
        : collect($invitation->gallery_images ?? []);
    $hasGallery = ($invitation->enable_gallery ?? true) && $galleryPhotos->isNotEmpty();
    $hasGift = ($invitation->enable_gift ?? false) && ! empty($invitation->bank_accounts);
    $hasRsvp = ($invitation->enable_rsvp ?? true) || ($invitation->enable_wishes ?? true);

    $formatSession = function (array $session, string $fallbackTitle, string $sessionKey) use ($invitation, $primaryEvent): array {
        $dateRaw = $session['date'] ?? ($primaryEvent['date'] ?? null);
        $dateFormatted = $dateRaw ? \Carbon\Carbon::parse($dateRaw)->locale('id')->translatedFormat('l, d F Y') : '-';
        $start = trim((string) ($session['time'] ?? '18:30')) ?: '18:30';
        $end = trim((string) ($session['end_time'] ?? 'Selesai'));
        $timeLabel = ($end === '' || strcasecmp($end, 'selesai') === 0)
            ? $invitation->formatCustomTime($start, '18:30', true)
            : $invitation->formatCustomTime($start, '18:30', false).' - '.$end;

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

    $sessions = [$formatSession($primaryEvent, 'Birthday Celebration', 'primary')];
    if ($secondaryEnabled && ! empty($secondaryEvent['date'])) {
        $sessions[] = $formatSession($secondaryEvent, 'After Party & Foto Bersama', 'secondary');
    }
@endphp

@once
    @push('fonts')
        <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endpush

    @push('styles')
        <style>
            @keyframes bdayFloat { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-6px); } }
            @keyframes bdaySparkle { 0%, 100% { opacity: 0.4; transform: scale(0.92); } 50% { opacity: 1; transform: scale(1.1); } }
            .bday-float { animation: bdayFloat 5s ease-in-out infinite; }
            .bday-sparkle { animation: bdaySparkle 3.5s ease-in-out infinite; }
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
        --theme-bg: {{ $palette['bg'] }};
        --theme-surface: {{ $palette['surface'] }};
        --theme-heading: {{ $palette['heading'] }};
        --theme-text: {{ $palette['text'] }};
        --theme-muted: {{ $palette['muted'] }};
        --theme-border: {{ $palette['border'] }};
        --theme-font-heading: 'Cormorant Garamond', Georgia, serif;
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
        <!-- Soft Ambient Glow -->
        <div class="pointer-events-none absolute -top-24 -right-24 w-64 h-64 rounded-full blur-3xl opacity-35"
             style="background: var(--theme-primary);"></div>
        <div class="pointer-events-none absolute top-1/3 -left-24 w-56 h-56 rounded-full blur-3xl opacity-20"
             style="background: var(--theme-accent);"></div>

        <!-- ═══════════════════════ COVER GATE ═══════════════════════ -->
        <div
            x-show="!opened"
            x-transition:leave="transition ease-in duration-500"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-105"
            class="fixed inset-0 z-[200] flex justify-center"
            style="background: {{ $palette['outer_bg'] }};"
        >
            <div class="w-full max-w-[460px] min-h-screen relative flex flex-col items-center justify-between px-7 py-11 text-center overflow-hidden"
                 style="background: var(--theme-bg);">

                <!-- Decorative Starburst Accent -->
                <svg class="pointer-events-none absolute top-7 right-7 w-10 h-10 bday-sparkle" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                    <path d="M20 2L22.6 17.4L38 20L22.6 22.6L20 38L17.4 22.6L2 20L17.4 17.4L20 2Z" fill="{{ $palette['primary'] }}" fill-opacity="0.45"/>
                </svg>
                <svg class="pointer-events-none absolute bottom-28 left-7 w-7 h-7 bday-sparkle" style="animation-delay: 1.2s;" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                    <path d="M20 2L22.6 17.4L38 20L22.6 22.6L20 38L17.4 22.6L2 20L17.4 17.4L20 2Z" fill="{{ $palette['accent'] }}" fill-opacity="0.45"/>
                </svg>

                <!-- Top Eyebrow -->
                <div class="relative z-10 pt-2">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-[0.2em] border"
                          style="background: var(--theme-primary-soft); border-color: var(--theme-border); color: var(--theme-primary);">
                        <span>{{ $isPlayful ? '🎈' : '✨' }}</span>
                        <span>{{ $coverSubtitle }}</span>
                    </span>
                </div>

                <!-- Center Arch Portrait + Editorial Name -->
                <div class="relative z-10 flex flex-col items-center my-auto py-4">
                    <div class="relative w-44 h-52 rounded-t-[90px] rounded-b-3xl p-1.5 border shadow-xl bday-float"
                         style="border-color: var(--theme-border); background: var(--theme-surface);">
                        <div class="w-full h-full rounded-t-[84px] rounded-b-[20px] overflow-hidden flex flex-col items-center justify-center relative"
                             style="background: linear-gradient(160deg, var(--theme-primary-soft), rgba(255,255,255,0.65));">
                            @if($coverPhoto)
                                <img src="{{ $coverPhoto }}" alt="{{ $fullName }}" class="w-full h-full object-cover">
                            @else
                                @if($age !== '')
                                    <span class="text-6xl font-bold leading-none" style="font-family: var(--theme-font-heading); color: var(--theme-primary);">{{ $age }}</span>
                                    <span class="mt-1 text-[10px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-muted);">Years Old</span>
                                @else
                                    <span class="text-6xl">🎂</span>
                                @endif
                            @endif
                        </div>

                        @if($age !== '' && $coverPhoto)
                            <div class="absolute -bottom-3 left-1/2 -translate-x-1/2 px-3.5 py-1 rounded-full text-xs font-bold text-white shadow-md whitespace-nowrap"
                                 style="background: var(--theme-primary);">
                                {{ $ageLabel }}
                            </div>
                        @endif
                    </div>

                    <h1 class="mt-7 text-4xl font-bold leading-tight tracking-tight"
                        style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                        {{ $coverTitle }}
                    </h1>

                    @if(! empty($sessions[0]['dateFormatted']) && $sessions[0]['dateFormatted'] !== '-')
                        <p class="mt-2 text-xs font-medium tracking-wider uppercase" style="color: var(--theme-muted);">
                            {{ $sessions[0]['dateFormatted'] }}
                        </p>
                    @endif
                </div>

                <!-- Bottom Guest Card + Open Button -->
                <div class="relative z-10 w-full space-y-4">
                    <div class="rounded-2xl px-5 py-3.5 border backdrop-blur-sm"
                         style="background: var(--theme-surface); border-color: var(--theme-border);">
                        <p class="text-[10px] uppercase tracking-[0.22em] font-semibold" style="color: var(--theme-muted);">
                            Kepada Yth. Sahabat &amp; Keluarga
                        </p>
                        <p class="mt-1 text-base font-bold truncate" style="color: var(--theme-heading);">
                            {{ $guestName }}
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="openInvitation()"
                        class="w-full py-3.5 px-6 rounded-full text-sm font-semibold text-white shadow-lg transition-transform active:scale-95 flex items-center justify-center gap-2 cursor-pointer"
                        style="background: linear-gradient(135deg, var(--theme-primary) 0%, var(--theme-primary-dark) 100%);"
                    >
                        <span>🎉</span>
                        <span>Buka Undangan</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════ MAIN STAGE ═══════════════════════ -->
        <main class="relative z-10 pb-28">
            <!-- 1. HERO & COUNTDOWN -->
            <section id="sec-home" class="px-6 pt-12 pb-10 text-center">
                <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-accent);">
                    You Are Cordially Invited
                </p>

                @if($age !== '')
                    <div class="mt-4 inline-flex items-baseline gap-2 px-5 py-1.5 rounded-full border"
                         style="background: var(--theme-primary-soft); border-color: var(--theme-border);">
                        <span class="text-xs font-semibold uppercase tracking-[0.18em]" style="color: var(--theme-primary);">
                            {{ $ageLabel }}
                        </span>
                    </div>
                @endif

                <h2 class="mt-4 text-4xl font-bold leading-tight"
                    style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                    {{ $coverTitle }}
                </h2>

                <p class="mt-3 text-sm leading-relaxed max-w-sm mx-auto" style="color: var(--theme-muted);">
                    {{ $welcomeMessage }}
                </p>

                @if($countdownEnabled)
                    <div class="mt-7">
                        <p class="text-[11px] uppercase tracking-[0.2em] font-semibold mb-3" style="color: var(--theme-primary);">
                            Hitung Mundur Perayaan
                        </p>
                        <x-themes.child.countdown :target-iso="$invitation->countdownIso()" />
                    </div>
                @endif
            </section>

            <!-- 2. PROFIL CELEBRANT -->
            <section id="sec-profile" class="px-6 py-6">
                <div class="rounded-3xl p-6 text-center border shadow-sm relative overflow-hidden"
                     style="background: var(--theme-surface); border-color: var(--theme-border);">
                    <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-accent);">
                        Celebrating
                    </p>

                    <div class="mt-5 mx-auto w-32 h-32 rounded-full p-1 border-2 shadow-md"
                         style="border-color: var(--theme-primary);">
                        <div class="w-full h-full rounded-full overflow-hidden flex items-center justify-center"
                             style="background: var(--theme-primary-soft);">
                            @if($celebrantPhoto)
                                <img src="{{ $celebrantPhoto }}" alt="{{ $fullName }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-5xl">{{ $isPlayful ? '🎈' : '🎂' }}</span>
                            @endif
                        </div>
                    </div>

                    <h3 class="mt-5 text-3xl font-bold leading-snug"
                        style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                        {{ $fullName }}
                    </h3>

                    @if($age !== '')
                        <p class="mt-1.5 text-xs font-semibold uppercase tracking-[0.18em]" style="color: var(--theme-primary);">
                            {{ $ageLabel }} • Usia {{ $age }} Tahun
                        </p>
                    @endif

                    @if($bio !== '')
                        <p class="mt-4 text-xs sm:text-sm leading-relaxed max-w-xs mx-auto" style="color: var(--theme-muted);">
                            {{ $bio }}
                        </p>
                    @endif

                    @if($hostName !== '')
                        <div class="mt-5 pt-4 border-t" style="border-color: var(--theme-border);">
                            <p class="text-[10px] uppercase tracking-[0.2em] font-semibold" style="color: var(--theme-muted);">
                                Diselenggarakan Oleh
                            </p>
                            <p class="mt-1 text-sm font-semibold" style="color: var(--theme-heading);">
                                {{ $hostName }}
                            </p>
                        </div>
                    @endif
                </div>
            </section>

            <!-- 3. KUTIPAN & HARAPAN -->
            <section class="px-6 py-4">
                <div class="rounded-3xl p-6 text-center border shadow-md"
                     style="background: {{ $palette['quote_bg'] }}; border-color: rgba(255,255,255,0.14); color: #FFFFFF;">
                    @if($quotePhoto)
                        <img src="{{ $quotePhoto }}" alt="Kutipan" class="w-24 h-24 rounded-2xl object-cover mx-auto mb-4 border-2 border-white/40 shadow-md">
                    @endif
                    <p class="text-[10px] uppercase tracking-[0.28em] font-semibold opacity-80">{{ $quoteTitle }}</p>
                    <p class="mt-3 text-sm italic leading-relaxed opacity-95">“{{ $quoteText }}”</p>
                    @if($quoteRef !== '')
                        <p class="mt-3 text-xs font-semibold tracking-wider" style="color: {{ $palette['quote_accent'] }};">
                            — {{ $quoteRef }} —
                        </p>
                    @endif
                </div>
            </section>

            <!-- 4. JADWAL ACARA & DRESS CODE -->
            <section id="sec-event" class="px-6 py-8 space-y-4">
                <div class="text-center mb-2">
                    <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-accent);">
                        Save The Date
                    </p>
                    <h3 class="text-3xl font-bold mt-1" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                        Detail Perayaan
                    </h3>
                </div>

                @foreach($sessions as $session)
                    <div class="rounded-3xl p-6 border shadow-sm text-center space-y-3"
                         style="background: var(--theme-surface); border-color: var(--theme-border);">
                        <span class="inline-block px-3.5 py-1 rounded-full text-xs font-semibold"
                              style="background: var(--theme-primary-soft); color: var(--theme-primary);">
                            {{ $session['title'] }}
                        </span>

                        <div class="space-y-1">
                            <p class="text-base font-bold" style="color: var(--theme-heading);">{{ $session['dateFormatted'] }}</p>
                            <p class="text-xs font-semibold" style="color: var(--theme-primary);">{{ $session['timeLabel'] }}</p>
                        </div>

                        @if($session['venue'] !== '' || $session['address'] !== '')
                            <div class="pt-3 border-t space-y-1" style="border-color: var(--theme-border);">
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
                         style="background: var(--theme-primary-soft); border-color: var(--theme-border);">
                        <p class="text-[10px] uppercase tracking-[0.22em] font-semibold" style="color: var(--theme-primary);">
                            Dress Code
                        </p>
                        <p class="mt-1.5 text-sm font-bold" style="color: var(--theme-heading);">
                            {{ $dressCode }}
                        </p>
                    </div>
                @endif
            </section>

            <!-- 5. GALERI -->
            @if($hasGallery)
                <section id="sec-gallery" class="px-6 py-8">
                    <div class="text-center mb-5">
                        <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-accent);">Moments</p>
                        <h3 class="text-3xl font-bold mt-1" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            Galeri Foto
                        </h3>
                    </div>
                    <x-themes.child.gallery-lightbox :photos="$galleryPhotos" />
                </section>
            @endif

            <!-- 6. KADO DIGITAL -->
            @if($hasGift)
                <section id="sec-gift" class="px-6 py-8">
                    <div class="text-center mb-5">
                        <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-accent);">Birthday Gift</p>
                        <h3 class="text-3xl font-bold mt-1" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            Kado Digital
                        </h3>
                        <p class="text-xs mt-1.5" style="color: var(--theme-muted);">
                            {{ $giftNote }}
                        </p>
                    </div>
                    <x-themes.child.gift-cards :accounts="$invitation->bank_accounts" />
                </section>
            @endif

            <!-- 7. RSVP & UCAPAN -->
            @if($hasRsvp)
                <section id="sec-rsvp" class="px-6 py-8">
                    <div class="text-center mb-5">
                        <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-accent);">Wishes &amp; RSVP</p>
                        <h3 class="text-3xl font-bold mt-1" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            Konfirmasi &amp; Ucapan
                        </h3>
                    </div>
                    <x-themes.child.rsvp-wishes
                        :wishes="$wishes"
                        :total-wishes-count="$totalWishesCount"
                        :enable-rsvp="$invitation->enable_rsvp ?? true"
                        :enable-wishes="$invitation->enable_wishes ?? true"
                        :rsvp-status="$rsvpStatus"
                        confirmed-label="Ya, Saya Hadir"
                        placeholder="Tulis ucapan & harapan terbaik untuk {{ $nickname }}..."
                    />
                </section>
            @endif

            <!-- 8. PENUTUP -->
            <footer class="px-6 pt-8 pb-6 text-center">
                <div class="rounded-3xl p-6 border" style="background: var(--theme-surface); border-color: var(--theme-border);">
                    <p class="text-xs leading-relaxed" style="color: var(--theme-muted);">{{ $closingNote }}</p>
                    <p class="mt-4 text-lg font-bold" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                        Sampai Jumpa di Hari Perayaan!
                    </p>
                    @if($hostName !== '')
                        <p class="mt-2 text-xs font-semibold" style="color: var(--theme-primary);">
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
             style="background: {{ $palette['primary_dark'] }}EB; border-color: rgba(255,255,255,0.18);">
            <a href="#sec-home" class="px-2.5 py-1 rounded-full hover:bg-white/15 transition-colors">Beranda</a>
            <a href="#sec-profile" class="px-2.5 py-1 rounded-full hover:bg-white/15 transition-colors">Profil</a>
            <a href="#sec-event" class="px-2.5 py-1 rounded-full hover:bg-white/15 transition-colors">Acara</a>
            @if($hasGallery)
                <a href="#sec-gallery" class="px-2.5 py-1 rounded-full hover:bg-white/15 transition-colors">Galeri</a>
            @endif
            @if($hasRsvp)
                <a href="#sec-rsvp" class="px-2.5 py-1 rounded-full hover:bg-white/15 transition-colors">Ucapan</a>
            @endif
        </nav>
    </div>
</div>
