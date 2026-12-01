@php
    $styles = $invitation->custom_styles ?? [];
    $child = $invitation->eventData('child', []);
    $parents = $invitation->eventData('parents', []);
    $primaryEvent = $invitation->eventData('events.primary', []);
    $secondaryEnabled = (bool) $invitation->eventData('events.secondary_enabled', false);
    $secondaryEvent = $invitation->eventData('events.secondary', []);
    $closingNote = trim((string) $invitation->eventData('closing_note', ''))
        ?: 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.';

    $isGirl = ($child['gender'] ?? 'male') === 'female';
    $palette = $isGirl
        ? [
            'primary' => '#A65E6E',
            'primary_dark' => '#7C3E4C',
            'primary_soft' => 'rgba(166, 94, 110, 0.12)',
            'accent' => '#C9A25B',
            'bg' => '#FDF7F6',
            'outer_bg' => '#2E1A1F',
            'heading' => '#5C2C37',
            'text' => '#3D2B2F',
            'muted' => '#7D646A',
            'border' => 'rgba(166, 94, 110, 0.2)',
        ]
        : [
            'primary' => '#5C7C6B',
            'primary_dark' => '#3B5447',
            'primary_soft' => 'rgba(92, 124, 107, 0.12)',
            'accent' => '#C9A25B',
            'bg' => '#FAF7F0',
            'outer_bg' => '#1C2922',
            'heading' => '#2E4739',
            'text' => '#2F3A34',
            'muted' => '#66756C',
            'border' => 'rgba(92, 124, 107, 0.22)',
        ];

    $childFullName = trim((string) ($child['full_name'] ?? '')) ?: ($invitation->groom_name ?: 'Buah Hati Tercinta');
    $childNickname = trim((string) ($child['nickname'] ?? '')) ?: $childFullName;
    $childOrder = trim((string) ($child['child_order'] ?? '')) ?: ($isGirl ? 'Putri Tercinta Dari' : 'Putra Tercinta Dari');
    $childPhoto = ! empty($child['photo']) ? img_url($child['photo']) : null;
    $coverPhoto = $invitation->cover_image ? img_url($invitation->cover_image) : $childPhoto;
    $quotePhoto = ! empty($styles['quote_image']) ? img_url($styles['quote_image']) : null;

    $coverSubtitle = trim((string) ($styles['cover_subtitle'] ?? '')) ?: 'Tasyakuran Aqiqah';
    $coverTitle = trim((string) ($styles['cover_title'] ?? '')) ?: $childNickname;
    $welcomeMessage = trim((string) ($styles['welcome_message'] ?? ''))
        ?: 'Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri tasyakuran aqiqah buah hati tercinta kami.';
    $quoteTitle = trim((string) ($styles['quote_title'] ?? '')) ?: 'DOA AQIQAH';
    $quranVerse = trim((string) ($styles['quran_verse'] ?? ''))
        ?: 'Setiap anak tergadai dengan aqiqahnya, disembelihkan untuknya pada hari ketujuh, dicukur rambutnya, dan diberi nama.';
    $quranRef = array_key_exists('quran_ref', $styles) ? trim((string) ($styles['quran_ref'] ?? '')) : 'H.R. Abu Dawud & Tirmidzi';

    $fatherName = trim((string) ($parents['father_name'] ?? ''));
    $motherName = trim((string) ($parents['mother_name'] ?? ''));
    $familyNote = trim((string) ($parents['family_note'] ?? ''));
    $parentsLine = collect([$fatherName, $motherName])->filter()->implode(' & ');

    $birthDateFormatted = null;
    if (! empty($child['birth_date'])) {
        try {
            $birthDateFormatted = \Carbon\Carbon::parse($child['birth_date'])->locale('id')->translatedFormat('l, d F Y');
        } catch (\Throwable $e) {
            $birthDateFormatted = $child['birth_date'];
        }
    }
    $hasBirthDetails = $birthDateFormatted || ! empty($child['birth_place']) || ! empty($child['birth_weight']) || ! empty($child['birth_length']);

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
        $start = trim((string) ($session['time'] ?? '09:00')) ?: '09:00';
        $end = trim((string) ($session['end_time'] ?? 'Selesai'));
        $timeLabel = ($end === '' || strcasecmp($end, 'selesai') === 0)
            ? $invitation->formatCustomTime($start, '09:00', true)
            : $invitation->formatCustomTime($start, '09:00', false).' - '.$end;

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

    $sessions = [$formatSession($primaryEvent, 'Tasyakuran Aqiqah', 'primary')];
    if ($secondaryEnabled && ! empty($secondaryEvent['date'])) {
        $sessions[] = $formatSession($secondaryEvent, 'Pemotongan Rambut & Doa', 'secondary');
    }
@endphp

@once
    @push('fonts')
        <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endpush

    @push('styles')
        <style>
            @keyframes aqFloatSlow { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-6px); } }
            @keyframes aqTwinkle { 0%, 100% { opacity: 0.35; transform: scale(0.9); } 50% { opacity: 1; transform: scale(1.15); } }
            .aq-float { animation: aqFloatSlow 5.5s ease-in-out infinite; }
            .aq-twinkle { animation: aqTwinkle 3.8s ease-in-out infinite; }
        </style>
    @endpush
@endonce

<div
    x-data="{
        opened: false,
        openInvitation() {
            this.opened = true;
            window.dispatchEvent(new CustomEvent('invitation:opened'));
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }"
    class="min-h-screen w-full flex justify-center antialiased"
    style="
        --theme-primary: {{ $palette['primary'] }};
        --theme-primary-dark: {{ $palette['primary_dark'] }};
        --theme-primary-soft: {{ $palette['primary_soft'] }};
        --theme-accent: {{ $palette['accent'] }};
        --theme-bg: {{ $palette['bg'] }};
        --theme-surface: rgba(255, 255, 255, 0.88);
        --theme-heading: {{ $palette['heading'] }};
        --theme-text: {{ $palette['text'] }};
        --theme-muted: {{ $palette['muted'] }};
        --theme-border: {{ $palette['border'] }};
        --theme-font-heading: 'Cormorant Garamond', Georgia, serif;
        --theme-font-body: 'Plus Jakarta Sans', system-ui, sans-serif;
        --theme-font-arabic: 'Amiri', Georgia, serif;
        background: radial-gradient(circle at 50% 10%, {{ $palette['primary_dark'] }} 0%, {{ $palette['outer_bg'] }} 100%);
        font-family: var(--theme-font-body);
        color: var(--theme-text);
    "
>
    <!-- Mobile-First 460px Stage -->
    <div class="relative w-full max-w-[460px] min-h-screen shadow-2xl overflow-x-hidden"
         style="background-color: var(--theme-bg);">

        <!-- Subtle Pattern Backdrop -->
        <div class="pointer-events-none fixed inset-y-0 left-1/2 -translate-x-1/2 w-full max-w-[460px] opacity-[0.06]"
             style="background-image: radial-gradient(var(--theme-primary) 1px, transparent 1px); background-size: 22px 22px;"></div>

        <!-- ═══════════════════════ COVER OVERLAY ═══════════════════════ -->
        <div
            x-show="!opened"
            x-transition:leave="transition ease-in-out duration-700"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-8"
            class="fixed inset-0 z-[200] flex justify-center"
            style="background: radial-gradient(circle at 50% 10%, {{ $palette['primary_dark'] }} 0%, {{ $palette['outer_bg'] }} 100%);"
        >
            <div class="relative w-full max-w-[460px] min-h-screen flex flex-col items-center justify-between px-7 py-12 text-center overflow-hidden"
                 style="background: linear-gradient(180deg, var(--theme-bg) 0%, #FFFFFF 52%, var(--theme-bg) 100%);">

                <!-- Top Crescent & Stars SVG -->
                <div class="relative z-10 w-full flex flex-col items-center">
                    <svg class="w-28 h-16 aq-float" viewBox="0 0 140 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M70 10C58 10 49 20 49 32C49 44 58 54 70 54C75 54 79.5 52.3 83 49.4C74.2 49.9 66.5 42.7 66.5 32C66.5 21.3 74.2 14.1 83 14.6C79.5 11.7 75 10 70 10Z" fill="var(--theme-accent)" opacity="0.9"/>
                        <circle cx="94" cy="24" r="2.2" fill="var(--theme-accent)" class="aq-twinkle"/>
                        <circle cx="38" cy="30" r="1.8" fill="var(--theme-primary)" class="aq-twinkle"/>
                        <circle cx="105" cy="40" r="1.6" fill="var(--theme-primary)" class="aq-twinkle"/>
                        <path d="M22 66 Q70 54 118 66" stroke="var(--theme-accent)" stroke-width="1" stroke-linecap="round" opacity="0.55"/>
                    </svg>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.28em] mt-1" style="color: var(--theme-primary);">
                        {{ $coverSubtitle }}
                    </p>
                </div>

                <!-- Center Arch Portrait / Emblem -->
                <div class="relative z-10 my-6 flex flex-col items-center">
                    <div class="w-44 h-52 rounded-t-full rounded-b-[28px] p-1.5 shadow-xl border-2"
                         style="border-color: var(--theme-accent); background: linear-gradient(180deg, rgba(201,162,91,0.18), rgba(255,255,255,0.9));">
                        <div class="w-full h-full rounded-t-full rounded-b-[22px] overflow-hidden flex items-center justify-center"
                             style="background: var(--theme-primary-soft);">
                            @if($coverPhoto)
                                <img src="{{ $coverPhoto }}" alt="{{ $childFullName }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-center px-4">
                                    <div class="text-5xl mb-2">👶</div>
                                    <div class="text-xs font-medium tracking-widest uppercase" style="color: var(--theme-primary);">Alhamdulillah</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <h1 class="mt-6 text-4xl font-bold leading-tight"
                        style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                        {{ $coverTitle }}
                    </h1>
                    @if($parentsLine)
                        <p class="text-xs mt-1.5" style="color: var(--theme-muted);">
                            {{ $childOrder }} {{ $parentsLine }}
                        </p>
                    @endif
                </div>

                <!-- Guest Box & Open Button -->
                <div class="relative z-10 w-full space-y-4">
                    <div class="rounded-2xl py-3.5 px-5 border backdrop-blur-sm"
                         style="background: rgba(255,255,255,0.85); border-color: var(--theme-border);">
                        <p class="text-[11px] uppercase tracking-widest" style="color: var(--theme-muted);">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                        <p class="text-base font-bold mt-1 truncate" style="color: var(--theme-heading);">{{ $guestName }}</p>
                    </div>

                    <button
                        type="button"
                        @click="openInvitation()"
                        class="w-full py-3.5 px-6 rounded-full text-sm font-semibold text-white shadow-lg transition-transform active:scale-95 flex items-center justify-center gap-2"
                        style="background: linear-gradient(135deg, var(--theme-primary) 0%, var(--theme-primary-dark) 100%);"
                    >
                        <span>✉️</span>
                        <span>Buka Undangan</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════ MAIN STAGE ═══════════════════════ -->
        <main class="relative z-10 pb-28">
            <!-- 1. HERO & SALAM -->
            <section id="sec-home" class="px-6 pt-12 pb-10 text-center">
                <p class="text-2xl mb-2" style="font-family: var(--theme-font-arabic); color: var(--theme-primary);">
                    بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ
                </p>
                <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-accent);">
                    Assalamu'alaikum Warahmatullahi Wabarakatuh
                </p>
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
                            Menuju Hari Bahagia
                        </p>
                        <x-themes.child.countdown :target-iso="$invitation->countdownIso()" />
                    </div>
                @endif
            </section>

            <!-- 2. PROFIL BUAH HATI -->
            <section id="sec-profile" class="px-6 py-8">
                <div class="rounded-3xl p-6 text-center border shadow-sm relative overflow-hidden"
                     style="background: var(--theme-surface); border-color: var(--theme-border);">
                    <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-accent);">
                        Buah Hati Tercinta
                    </p>

                    <div class="mt-5 mx-auto w-32 h-32 rounded-full p-1 border-2 shadow-md"
                         style="border-color: var(--theme-accent);">
                        <div class="w-full h-full rounded-full overflow-hidden flex items-center justify-center"
                             style="background: var(--theme-primary-soft);">
                            @if($childPhoto)
                                <img src="{{ $childPhoto }}" alt="{{ $childFullName }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-5xl">{{ $isGirl ? '👧' : '👶' }}</span>
                            @endif
                        </div>
                    </div>

                    <h3 class="mt-5 text-3xl font-bold leading-snug"
                        style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                        {{ $childFullName }}
                    </h3>

                    <p class="mt-2 text-xs font-medium uppercase tracking-wider" style="color: var(--theme-primary);">
                        {{ $childOrder }}
                    </p>

                    @if($parentsLine)
                        <p class="mt-1 text-base font-semibold" style="color: var(--theme-heading);">
                            {{ $parentsLine }}
                        </p>
                    @endif

                    @if($hasBirthDetails)
                        <div class="mt-5 pt-4 border-t grid grid-cols-2 gap-2.5 text-left"
                             style="border-color: var(--theme-border);">
                            @if($birthDateFormatted)
                                <div class="col-span-2 rounded-xl px-3.5 py-2.5" style="background: var(--theme-primary-soft);">
                                    <div class="text-[10px] uppercase tracking-wider" style="color: var(--theme-muted);">Lahir Pada</div>
                                    <div class="text-xs font-semibold mt-0.5" style="color: var(--theme-heading);">
                                        {{ $birthDateFormatted }}
                                        @if(! empty($child['birth_time']))
                                            • Pukul {{ $child['birth_time'] }} {{ $invitation->timezone }}
                                        @endif
                                    </div>
                                </div>
                            @endif
                            @if(! empty($child['birth_place']))
                                <div class="rounded-xl px-3.5 py-2.5 border" style="border-color: var(--theme-border);">
                                    <div class="text-[10px] uppercase tracking-wider" style="color: var(--theme-muted);">Tempat Lahir</div>
                                    <div class="text-xs font-semibold mt-0.5" style="color: var(--theme-heading);">{{ $child['birth_place'] }}</div>
                                </div>
                            @endif
                            @if(! empty($child['birth_weight']) || ! empty($child['birth_length']))
                                <div class="rounded-xl px-3.5 py-2.5 border" style="border-color: var(--theme-border);">
                                    <div class="text-[10px] uppercase tracking-wider" style="color: var(--theme-muted);">Berat / Panjang</div>
                                    <div class="text-xs font-semibold mt-0.5" style="color: var(--theme-heading);">
                                        {{ collect([$child['birth_weight'] ?? null, $child['birth_length'] ?? null])->filter()->implode(' • ') }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </section>

            <!-- 3. DOA & HADIS -->
            <section class="px-6 py-4">
                <div class="rounded-3xl p-6 text-center border"
                     style="background: linear-gradient(135deg, var(--theme-primary) 0%, var(--theme-primary-dark) 100%); border-color: rgba(255,255,255,0.15); color: #FFFFFF;">
                    @if($quotePhoto)
                        <img src="{{ $quotePhoto }}" alt="Kutipan" class="w-24 h-24 rounded-2xl object-cover mx-auto mb-4 border-2 border-white/40 shadow-md">
                    @endif
                    <p class="text-[10px] uppercase tracking-[0.28em] font-semibold opacity-80">{{ $quoteTitle }}</p>
                    <p class="mt-3 text-sm italic leading-relaxed opacity-95">“{{ $quranVerse }}”</p>
                    @if($quranRef !== '')
                        <p class="mt-3 text-xs font-semibold tracking-wider" style="color: #F4DFA8;">— {{ $quranRef }} —</p>
                    @endif
                </div>
            </section>

            <!-- 4. JADWAL ACARA -->
            <section id="sec-event" class="px-6 py-8 space-y-4">
                <div class="text-center mb-2">
                    <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-accent);">Waktu & Tempat</p>
                    <h3 class="text-3xl font-bold mt-1" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                        Rangkaian Acara
                    </h3>
                </div>

                @foreach($sessions as $session)
                    <div class="rounded-3xl p-6 border shadow-sm text-center space-y-3"
                         style="background: var(--theme-surface); border-color: var(--theme-border);">
                        <span class="inline-block px-3.5 py-1 rounded-full text-xs font-semibold"
                              style="background: var(--theme-primary-soft); color: var(--theme-primary);">
                            {{ $session['title'] }}
                        </span>

                        <div class="text-lg font-bold" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            {{ $session['dateFormatted'] }}
                        </div>

                        <div class="text-xs font-semibold" style="color: var(--theme-primary);">
                            🕒 {{ $session['timeLabel'] }}
                        </div>

                        @if($session['venue'] || $session['address'])
                            <div class="pt-3 border-t text-xs leading-relaxed" style="border-color: var(--theme-border); color: var(--theme-muted);">
                                @if($session['venue'])
                                    <div class="font-bold text-sm mb-0.5" style="color: var(--theme-heading);">{{ $session['venue'] }}</div>
                                @endif
                                @if($session['address'])
                                    <div>{{ $session['address'] }}</div>
                                @endif
                            </div>
                        @endif

                        <div class="pt-2 flex flex-wrap justify-center gap-2">
                            @if($session['mapsLink'])
                                <a href="{{ $session['mapsLink'] }}" target="_blank" rel="noopener noreferrer"
                                   class="px-4 py-2 rounded-full text-xs font-semibold text-white shadow-sm transition-transform active:scale-95"
                                   style="background: var(--theme-primary);">
                                    📍 Buka Google Maps
                                </a>
                            @endif
                            <a href="{{ $session['calUrl'] }}" target="_blank" rel="noopener noreferrer"
                               class="px-4 py-2 rounded-full text-xs font-semibold border transition-transform active:scale-95"
                               style="border-color: var(--theme-primary); color: var(--theme-primary);">
                                📅 Simpan Kalender
                            </a>
                        </div>
                    </div>
                @endforeach
            </section>

            <!-- 5. GALERI -->
            @if($hasGallery)
                <section id="sec-gallery" class="px-6 py-8">
                    <div class="text-center mb-5">
                        <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-accent);">Momen Hangat</p>
                        <h3 class="text-3xl font-bold mt-1" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            Galeri Foto
                        </h3>
                    </div>
                    <x-themes.child.gallery-lightbox :photos="$galleryPhotos" />
                </section>
            @endif

            <!-- 6. TANDA KASIH / KADO DIGITAL -->
            @if($hasGift)
                <section id="sec-gift" class="px-6 py-8">
                    <div class="text-center mb-5">
                        <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-accent);">Tanda Kasih</p>
                        <h3 class="text-3xl font-bold mt-1" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            Kado Digital
                        </h3>
                        <p class="text-xs mt-1.5" style="color: var(--theme-muted);">
                            Doa restu Bapak/Ibu/Saudara/i merupakan karunia terindah bagi kami. Namun bila berkenan memberi tanda kasih, dapat melalui:
                        </p>
                    </div>
                    <x-themes.child.gift-cards :accounts="$invitation->bank_accounts" />
                </section>
            @endif

            <!-- 7. RSVP & UCAPAN DOA -->
            @if($hasRsvp)
                <section id="sec-rsvp" class="px-6 py-8">
                    <div class="text-center mb-5">
                        <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: var(--theme-accent);">Kehadiran & Doa</p>
                        <h3 class="text-3xl font-bold mt-1" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            RSVP & Ucapan Doa
                        </h3>
                    </div>
                    <x-themes.child.rsvp-wishes
                        :wishes="$wishes"
                        :total-wishes-count="$totalWishesCount"
                        :enable-rsvp="$invitation->enable_rsvp ?? true"
                        :enable-wishes="$invitation->enable_wishes ?? true"
                        :rsvp-status="$rsvpStatus"
                        placeholder="Tulis doa terbaik untuk ananda {{ $childNickname }}..."
                    />
                </section>
            @endif

            <!-- 8. PENUTUP -->
            <footer class="px-6 pt-8 pb-6 text-center">
                <div class="rounded-3xl p-6 border" style="background: var(--theme-surface); border-color: var(--theme-border);">
                    <p class="text-xs leading-relaxed" style="color: var(--theme-muted);">{{ $closingNote }}</p>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-widest" style="color: var(--theme-primary);">
                        Wassalamu'alaikum Warahmatullahi Wabarakatuh
                    </p>
                    @if($parentsLine)
                        <p class="mt-3 text-sm font-bold" style="color: var(--theme-heading);">
                            Keluarga {{ $parentsLine }}
                        </p>
                    @endif
                    @if($familyNote !== '')
                        <p class="mt-1 text-xs" style="color: var(--theme-muted);">{{ $familyNote }}</p>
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
                <a href="#sec-rsvp" class="px-2.5 py-1 rounded-full hover:bg-white/15 transition-colors">Doa</a>
            @endif
        </nav>
    </div>
</div>
