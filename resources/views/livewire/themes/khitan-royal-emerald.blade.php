@php
    $styles = $invitation->custom_styles ?? [];
    $child = $invitation->eventData('child', []);
    $parents = $invitation->eventData('parents', []);
    $primaryEvent = $invitation->eventData('events.primary', []);
    $secondaryEnabled = (bool) $invitation->eventData('events.secondary_enabled', false);
    $secondaryEvent = $invitation->eventData('events.secondary', []);
    $closingNote = trim((string) $invitation->eventData('closing_note', ''))
        ?: 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu bagi putra kami.';

    $childFullName = trim((string) ($child['full_name'] ?? '')) ?: ($invitation->groom_name ?: 'Putra Tercinta');
    $childNickname = trim((string) ($child['nickname'] ?? '')) ?: $childFullName;
    $childOrder = trim((string) ($child['child_order'] ?? '')) ?: 'Putra Tercinta Dari';
    $childAge = trim((string) ($child['age'] ?? ''));
    $childPhoto = ! empty($child['photo']) ? img_url($child['photo']) : null;
    $coverPhoto = $invitation->cover_image ? img_url($invitation->cover_image) : $childPhoto;
    $quotePhoto = ! empty($styles['quote_image']) ? img_url($styles['quote_image']) : null;

    $coverSubtitle = trim((string) ($styles['cover_subtitle'] ?? '')) ?: 'Walimatul Khitan';
    $coverTitle = trim((string) ($styles['cover_title'] ?? '')) ?: $childNickname;
    $welcomeMessage = trim((string) ($styles['welcome_message'] ?? ''))
        ?: 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan tasyakuran walimatul khitan putra tercinta kami.';
    $quoteTitle = trim((string) ($styles['quote_title'] ?? '')) ?: 'DOA ANAK SHOLEH';
    $quranVerse = trim((string) ($styles['quran_verse'] ?? ''))
        ?: 'Ya Tuhan kami, anugerahkanlah kepada kami pasangan kami dan keturunan kami sebagai penyenang hati (kami), dan jadikanlah kami pemimpin bagi orang-orang yang bertakwa.';
    $quranRef = array_key_exists('quran_ref', $styles) ? trim((string) ($styles['quran_ref'] ?? '')) : 'Q.S. Al-Furqan : 74';

    $fatherName = trim((string) ($parents['father_name'] ?? ''));
    $motherName = trim((string) ($parents['mother_name'] ?? ''));
    $familyNote = trim((string) ($parents['family_note'] ?? ''));
    $parentsLine = collect([$fatherName, $motherName])->filter()->implode(' & ');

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

    $sessions = [$formatSession($primaryEvent, 'Walimatul Khitan', 'primary')];
    if ($secondaryEnabled && ! empty($secondaryEvent['date'])) {
        $sessions[] = $formatSession($secondaryEvent, 'Syukuran & Ramah Tamah', 'secondary');
    }
@endphp

@once
    @push('fonts')
        <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cinzel:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endpush

    @push('styles')
        <style>
            @keyframes khGlowPulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.35); } 50% { box-shadow: 0 0 24px 4px rgba(212, 175, 55, 0.45); } }
            .kh-glow { animation: khGlowPulse 4s ease-in-out infinite; }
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
        --theme-primary: #0F5132;
        --theme-primary-dark: #093421;
        --theme-primary-soft: rgba(15, 81, 50, 0.10);
        --theme-accent: #D4AF37;
        --theme-bg: #F5F7F4;
        --theme-surface: rgba(255, 255, 255, 0.92);
        --theme-heading: #0D3B26;
        --theme-text: #1F2D27;
        --theme-muted: #5A6B62;
        --theme-border: rgba(15, 81, 50, 0.18);
        --theme-font-heading: 'Cinzel', Georgia, serif;
        --theme-font-body: 'DM Sans', system-ui, sans-serif;
        --theme-font-arabic: 'Amiri', Georgia, serif;
        background: radial-gradient(circle at 50% 10%, #10452C 0%, #051D12 100%);
        font-family: var(--theme-font-body);
        color: var(--theme-text);
    "
>
    <!-- Mobile-First 460px Stage -->
    <div class="relative w-full max-w-[460px] min-h-screen shadow-2xl overflow-x-hidden"
         style="background-color: var(--theme-bg);">

        <!-- Subtle Islamic Geometric Top Header Accent -->
        <div class="pointer-events-none absolute top-0 inset-x-0 h-56 opacity-90"
             style="background: linear-gradient(180deg, #0B3A24 0%, rgba(11, 58, 36, 0) 100%);"></div>

        <!-- ═══════════════════════ COVER OVERLAY ═══════════════════════ -->
        <div
            x-show="!opened"
            x-transition:leave="transition ease-in-out duration-700"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-8"
            class="fixed inset-0 z-[200] flex justify-center"
            style="background: #051D12;"
        >
            <div class="relative w-full max-w-[460px] min-h-screen flex flex-col items-center justify-between px-7 py-11 text-center text-white overflow-hidden"
                 style="background: radial-gradient(circle at 50% 22%, #135938 0%, #093421 55%, #051E13 100%);">

                <!-- Decorative Gold Arch Border -->
                <div class="pointer-events-none absolute inset-4 rounded-t-[200px] rounded-b-3xl border border-[#D4AF37]/35"></div>

                <!-- Top Emblem -->
                <div class="relative z-10 flex flex-col items-center pt-4">
                    <svg class="w-12 h-12 text-[#D4AF37] mb-2" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <polygon points="32,4 39,20 56,16 44,29 60,32 44,35 56,48 39,44 32,60 25,44 8,48 20,35 4,32 20,29 8,16 25,20" stroke="currentColor" stroke-width="1.5" fill="rgba(212,175,55,0.12)"/>
                        <circle cx="32" cy="32" r="7" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                    <p class="text-[11px] uppercase tracking-[0.3em] font-semibold text-[#E8CF7D]">
                        {{ $coverSubtitle }}
                    </p>
                </div>

                <!-- Center Portrait & Name -->
                <div class="relative z-10 my-5 flex flex-col items-center">
                    <div class="w-40 h-48 rounded-t-full rounded-b-2xl p-1.5 border-2 border-[#D4AF37] kh-glow bg-[#0A3521]">
                        <div class="w-full h-full rounded-t-full rounded-b-xl overflow-hidden flex items-center justify-center bg-[#0F4D30]">
                            @if($coverPhoto)
                                <img src="{{ $coverPhoto }}" alt="{{ $childFullName }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-center px-3">
                                    <div class="text-5xl mb-2">✨</div>
                                    <div class="text-[10px] uppercase tracking-[0.25em] text-[#E8CF7D]">Anak Sholeh</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <h1 class="mt-6 text-3xl font-bold tracking-wide text-white leading-snug"
                        style="font-family: var(--theme-font-heading);">
                        {{ $coverTitle }}
                    </h1>
                    @if($parentsLine)
                        <p class="text-xs text-emerald-100/80 mt-2">
                            {{ $childOrder }} {{ $parentsLine }}
                        </p>
                    @endif
                </div>

                <!-- Guest Card & Open CTA -->
                <div class="relative z-10 w-full space-y-4 pb-2">
                    <div class="rounded-2xl py-3.5 px-5 border border-[#D4AF37]/35 bg-white/10 backdrop-blur-md">
                        <p class="text-[10px] uppercase tracking-[0.22em] text-[#E8CF7D]">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                        <p class="text-base font-bold text-white mt-1 truncate">{{ $guestName }}</p>
                    </div>

                    <button
                        type="button"
                        @click="openInvitation()"
                        class="w-full py-3.5 px-6 rounded-full text-sm font-bold text-[#072617] shadow-xl transition-transform active:scale-95 flex items-center justify-center gap-2"
                        style="background: linear-gradient(135deg, #F0D989 0%, #D4AF37 60%, #B89122 100%);"
                    >
                        <span>✉️</span>
                        <span>Buka Undangan</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════ MAIN STAGE ═══════════════════════ -->
        <main class="relative z-10 pb-28">
            <!-- 1. HERO & COUNTDOWN -->
            <section id="sec-home" class="px-6 pt-12 pb-10 text-center">
                <div class="rounded-3xl p-6 text-white shadow-lg border border-[#D4AF37]/40"
                     style="background: linear-gradient(155deg, #135938 0%, #093421 100%);">
                    <p class="text-2xl text-[#F0D989]" style="font-family: var(--theme-font-arabic);">
                        بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ
                    </p>
                    <p class="text-[10px] uppercase tracking-[0.24em] text-emerald-100/85 mt-1.5">
                        Assalamu'alaikum Warahmatullahi Wabarakatuh
                    </p>
                    <div class="w-16 h-0.5 mx-auto my-4 bg-gradient-to-r from-transparent via-[#D4AF37] to-transparent"></div>
                    <h2 class="text-3xl font-bold tracking-wide leading-tight"
                        style="font-family: var(--theme-font-heading);">
                        {{ $coverTitle }}
                    </h2>
                    <p class="mt-3 text-xs leading-relaxed text-emerald-50/90">
                        {{ $welcomeMessage }}
                    </p>
                </div>

                @if($countdownEnabled)
                    <div class="mt-7">
                        <p class="text-[11px] uppercase tracking-[0.22em] font-semibold mb-3" style="color: var(--theme-primary);">
                            Menuju Hari Acara
                        </p>
                        <x-themes.child.countdown :target-iso="$invitation->countdownIso()" />
                    </div>
                @endif
            </section>

            <!-- 2. PROFIL ANAK KHITAN -->
            <section id="sec-profile" class="px-6 py-4">
                <div class="rounded-3xl p-6 text-center border shadow-sm"
                     style="background: var(--theme-surface); border-color: var(--theme-border);">
                    <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: #B48A1E;">
                        Yang Berbahagia
                    </p>

                    <div class="mt-5 mx-auto w-32 h-36 rounded-t-full rounded-b-2xl p-1 border-2 shadow-md"
                         style="border-color: var(--theme-accent); background: var(--theme-primary-soft);">
                        <div class="w-full h-full rounded-t-full rounded-b-xl overflow-hidden flex items-center justify-center"
                             style="background: var(--theme-primary-soft);">
                            @if($childPhoto)
                                <img src="{{ $childPhoto }}" alt="{{ $childFullName }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-5xl">✨</span>
                            @endif
                        </div>
                    </div>

                    <h3 class="mt-5 text-2xl font-bold tracking-wide leading-snug"
                        style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                        {{ $childFullName }}
                    </h3>

                    @if($childAge !== '')
                        <span class="inline-block mt-2 px-3 py-1 rounded-full text-[11px] font-semibold"
                              style="background: var(--theme-primary-soft); color: var(--theme-primary);">
                            Usia {{ $childAge }}
                        </span>
                    @endif

                    <p class="mt-3 text-xs font-medium uppercase tracking-wider" style="color: var(--theme-muted);">
                        {{ $childOrder }}
                    </p>

                    @if($parentsLine)
                        <p class="mt-1 text-base font-bold" style="color: var(--theme-heading);">
                            {{ $parentsLine }}
                        </p>
                    @endif
                </div>
            </section>

            <!-- 3. DOA ANAK SHOLEH -->
            <section class="px-6 py-5">
                <div class="rounded-3xl p-6 text-center border border-[#D4AF37]/40 text-white"
                     style="background: linear-gradient(135deg, #0F5132 0%, #072A1A 100%);">
                    @if($quotePhoto)
                        <img src="{{ $quotePhoto }}" alt="Kutipan" class="w-24 h-24 rounded-2xl object-cover mx-auto mb-4 border-2 border-[#D4AF37]/60 shadow-md">
                    @endif
                    <p class="text-[10px] uppercase tracking-[0.28em] font-semibold text-[#F0D989]">{{ $quoteTitle }}</p>
                    <p class="mt-3 text-sm italic leading-relaxed text-emerald-50/95">“{{ $quranVerse }}”</p>
                    @if($quranRef !== '')
                        <p class="mt-3 text-xs font-semibold tracking-wider text-[#F0D989]">— {{ $quranRef }} —</p>
                    @endif
                </div>
            </section>

            <!-- 4. RANGKAIAN ACARA -->
            <section id="sec-event" class="px-6 py-6 space-y-4">
                <div class="text-center mb-2">
                    <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: #B48A1E;">Waktu & Lokasi</p>
                    <h3 class="text-2xl font-bold mt-1" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                        Jadwal Acara
                    </h3>
                </div>

                @foreach($sessions as $session)
                    <div class="rounded-3xl p-6 border shadow-sm text-center space-y-3"
                         style="background: var(--theme-surface); border-color: var(--theme-border);">
                        <span class="inline-block px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider"
                              style="background: var(--theme-primary-soft); color: var(--theme-primary);">
                            {{ $session['title'] }}
                        </span>

                        <div class="text-base font-bold" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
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
                <section id="sec-gallery" class="px-6 py-6">
                    <div class="text-center mb-5">
                        <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: #B48A1E;">Dokumentasi</p>
                        <h3 class="text-2xl font-bold mt-1" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            Galeri Foto
                        </h3>
                    </div>
                    <x-themes.child.gallery-lightbox :photos="$galleryPhotos" />
                </section>
            @endif

            <!-- 6. AMPLOP DIGITAL -->
            @if($hasGift)
                <section id="sec-gift" class="px-6 py-6">
                    <div class="text-center mb-5">
                        <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: #B48A1E;">Tanda Kasih</p>
                        <h3 class="text-2xl font-bold mt-1" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            Amplop Digital
                        </h3>
                        <p class="text-xs mt-1.5" style="color: var(--theme-muted);">
                            Kehadiran dan doa restu Anda adalah hadiah terindah. Namun bila berkenan mengirimkan tanda kasih, dapat melalui:
                        </p>
                    </div>
                    <x-themes.child.gift-cards :accounts="$invitation->bank_accounts" />
                </section>
            @endif

            <!-- 7. RSVP & DOA RESTU -->
            @if($hasRsvp)
                <section id="sec-rsvp" class="px-6 py-6">
                    <div class="text-center mb-5">
                        <p class="text-[11px] uppercase tracking-[0.25em] font-semibold" style="color: #B48A1E;">Konfirmasi & Doa</p>
                        <h3 class="text-2xl font-bold mt-1" style="font-family: var(--theme-font-heading); color: var(--theme-heading);">
                            RSVP & Ucapan Doa
                        </h3>
                    </div>
                    <x-themes.child.rsvp-wishes
                        :wishes="$wishes"
                        :total-wishes-count="$totalWishesCount"
                        :enable-rsvp="$invitation->enable_rsvp ?? true"
                        :enable-wishes="$invitation->enable_wishes ?? true"
                        :rsvp-status="$rsvpStatus"
                        placeholder="Tulis doa terbaik untuk jagoan sholeh {{ $childNickname }}..."
                    />
                </section>
            @endif

            <!-- 8. PENUTUP -->
            <footer class="px-6 pt-6 pb-6 text-center">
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
             class="fixed bottom-3 left-1/2 -translate-x-1/2 z-[170] w-[calc(100%-2rem)] max-w-[428px] rounded-full px-3 py-2 shadow-xl border border-[#D4AF37]/40 backdrop-blur-md flex items-center justify-around text-white text-[11px] font-medium"
             style="background: rgba(9, 52, 33, 0.94);">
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
