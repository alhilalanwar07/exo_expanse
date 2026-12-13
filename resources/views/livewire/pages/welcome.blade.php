<div
    x-data="{ scrolled: false, mobileMenu: false }"
    x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 40)"
    class="min-h-screen bg-[#FAF8F5] dark:bg-[#0E0D10] text-stone-900 dark:text-stone-100 selection:bg-rose-500/20 selection:text-rose-900 dark:selection:text-rose-200 transition-colors duration-300"
>
    {{-- Sticky Editorial Navigation --}}
    <header
        id="welcome-nav"
        class="fixed top-0 inset-x-0 z-50 transition-all duration-300"
        :class="scrolled ? 'bg-[#121114]/92 backdrop-blur-md border-b border-white/10 py-3 shadow-xl shadow-black/20' : 'py-5'"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <x-logo variant="full" :white="true" class="shrink-0" />

            {{-- Desktop Nav --}}
            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-7">
                <a href="#event-types" class="text-sm font-medium text-white/75 hover:text-white transition-colors">Jenis Acara</a>
                <a href="#themes" class="text-sm font-medium text-white/75 hover:text-white transition-colors">Tema</a>
                <a href="{{ route('invitation.demo') }}" class="text-sm font-medium text-white/75 hover:text-white transition-colors">Live Demo</a>
                <a href="#features" class="text-sm font-medium text-white/75 hover:text-white transition-colors">Fitur</a>
                <a href="#faq" class="text-sm font-medium text-white/75 hover:text-white transition-colors">FAQ</a>
                <a href="{{ route('articles.index') }}" class="text-sm font-medium text-white/75 hover:text-white transition-colors">Blog</a>
            </nav>

            {{-- Desktop Auth Actions --}}
            <div class="hidden md:flex items-center gap-3 shrink-0">
                <x-public.theme-toggle variant="dark-nav" id="welcome-theme-toggle" />
                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        id="welcome-nav-dashboard"
                        class="px-4 py-2 text-sm font-medium text-white/90 hover:text-white rounded-xl hover:bg-white/10 transition-colors"
                    >
                        Dashboard
                    </a>
                    <a
                        href="{{ route('invitations.new') }}"
                        id="welcome-nav-create"
                        class="px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 rounded-xl hover:brightness-110 transition-all shadow-lg shadow-rose-500/20"
                    >
                        Buat Undangan
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        id="welcome-nav-login"
                        class="px-4 py-2 text-sm font-medium text-white/85 hover:text-white transition-colors"
                    >
                        Masuk
                    </a>
                    <a
                        href="{{ route('register') }}"
                        id="welcome-nav-register"
                        class="px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 rounded-xl hover:brightness-110 transition-all shadow-lg shadow-rose-500/20"
                    >
                        Daftar Gratis
                    </a>
                @endauth
            </div>

            {{-- Mobile Theme Toggle & Hamburger --}}
            <div class="md:hidden flex items-center gap-2">
                <x-public.theme-toggle variant="dark-nav" id="welcome-theme-toggle-mobile" />
                <button
                    type="button"
                    @click="mobileMenu = !mobileMenu"
                    aria-label="Buka menu navigasi"
                    class="p-2 rounded-xl text-white/85 hover:text-white hover:bg-white/10 transition-colors"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileMenu" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div
            x-show="mobileMenu"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden mt-3 mx-4 rounded-2xl bg-[#1A181D]/98 backdrop-blur-xl border border-white/10 p-4 space-y-1 shadow-2xl"
        >
            <a href="#event-types" @click="mobileMenu = false" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-white/80 hover:text-white hover:bg-white/10">Jenis Acara</a>
            <a href="#themes" @click="mobileMenu = false" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-white/80 hover:text-white hover:bg-white/10">Koleksi Tema</a>
            <a href="{{ route('invitation.demo') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-white/80 hover:text-white hover:bg-white/10">Live Demo</a>
            <a href="#features" @click="mobileMenu = false" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-white/80 hover:text-white hover:bg-white/10">Fitur</a>
            <a href="#faq" @click="mobileMenu = false" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-white/80 hover:text-white hover:bg-white/10">FAQ</a>
            <a href="{{ route('articles.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-white/80 hover:text-white hover:bg-white/10">Blog</a>

            <div class="pt-3 mt-2 border-t border-white/10 flex gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex-1 text-center py-2.5 text-sm font-medium text-white/90 border border-white/20 rounded-xl">Dashboard</a>
                    <a href="{{ route('invitations.new') }}" class="flex-1 text-center py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 rounded-xl">Buat Undangan</a>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 text-sm font-medium text-white/90 border border-white/20 rounded-xl">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 rounded-xl">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        {{-- Editorial Charcoal Hero Section with Interactive 5-Event Preview Stage --}}
        <section
            id="welcome-hero"
            class="relative overflow-hidden bg-[#121114] text-white pt-28 pb-16 sm:pt-32 sm:pb-24 lg:pt-36 lg:pb-24 dark:border-b dark:border-white/10"
        >
            {{-- Subtle Warm Ambient Lighting --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0"
                style="background: radial-gradient(ellipse 65% 50% at 85% 12%, rgba(244, 63, 94, 0.14), transparent 65%), radial-gradient(ellipse 55% 45% at 15% 88%, rgba(217, 119, 6, 0.13), transparent 65%);"
            ></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    {{-- Left Editorial Copy & Actions --}}
                    <div class="lg:col-span-7 text-center lg:text-left">
                        <p class="text-xs sm:text-sm font-semibold uppercase tracking-[0.22em] text-amber-200/85 mb-5">
                            Undangan Digital Multi-Acara · 5 Jenis Acara Aktif
                        </p>

                        <h1
                            class="text-4xl sm:text-5xl xl:text-6xl font-semibold text-white leading-[1.1] tracking-tight mb-5"
                            style="font-family: 'Playfair Display', Georgia, serif;"
                        >
                            Undangan Digital Berkelas untuk Setiap
                            <span class="italic font-normal text-amber-200">Momen Keluarga</span>
                        </h1>

                        <p class="text-base sm:text-lg text-stone-300/85 max-w-2xl mx-auto lg:mx-0 mb-8 leading-relaxed">
                            Rancang undangan online untuk <strong class="text-white font-medium">Pernikahan</strong>, <strong class="text-white font-medium">Ulang Tahun</strong>, <strong class="text-white font-medium">Aqiqah</strong>, <strong class="text-white font-medium">Khitanan</strong>, hingga <strong class="text-white font-medium">Wisuda</strong> dalam hitungan menit — tampil rapi di semua layar HP, lengkap dengan RSVP, peta lokasi, dan amplop digital.
                        </p>

                        {{-- Primary & Secondary CTAs --}}
                        <div class="flex flex-col sm:flex-row items-center lg:items-start justify-center lg:justify-start gap-3.5 mb-8">
                            @auth
                                <a
                                    href="{{ route('invitations.new') }}"
                                    id="hero-primary-cta"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 text-sm sm:text-base font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 rounded-2xl hover:brightness-110 transition-all shadow-xl shadow-rose-500/20"
                                >
                                    Buat Undangan Baru
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </a>
                                <a
                                    href="{{ route('dashboard') }}"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 text-sm sm:text-base font-medium text-white bg-white/[0.07] hover:bg-white/[0.12] border border-white/15 rounded-2xl transition-colors"
                                >
                                    Buka Dashboard
                                </a>
                            @else
                                <a
                                    href="{{ route('register') }}"
                                    id="hero-primary-cta"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 text-sm sm:text-base font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 rounded-2xl hover:brightness-110 transition-all shadow-xl shadow-rose-500/20"
                                >
                                    Buat Undangan Gratis
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </a>
                                <a
                                    href="#themes"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 text-sm sm:text-base font-medium text-white bg-white/[0.07] hover:bg-white/[0.12] border border-white/15 rounded-2xl transition-colors"
                                >
                                    Jelajahi Koleksi Tema
                                </a>
                            @endauth
                        </div>

                        {{-- Direct Type-Aware Public Demo Selector Bar --}}
                        <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-3.5 backdrop-blur-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                                <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-400 shrink-0 px-1">
                                    Live Demo:
                                </span>
                                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2">
                                    @foreach($this->availableTypeTabs as $demoType)
                                        <a
                                            href="{{ route('invitation.demo', ['type' => $demoType->value]) }}"
                                            id="hero-demo-{{ $demoType->value }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/[0.08] hover:bg-white text-white hover:text-stone-950 border border-white/10 transition-all"
                                        >
                                            <span aria-hidden="true">{{ $demoType->emoji() }}</span>
                                            <span>{{ $demoType->label() }}</span>
                                            @if($demoType->isNewFeature())
                                                <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider bg-amber-400/20 text-amber-200">
                                                    Baru
                                                </span>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Right Interactive 5-Event Editorial Preview Stage --}}
                    @php
                        $previewCards = $this->heroPreviewCards;
                        $initialPreview = $previewCards[0]['value'] ?? 'wedding';
                    @endphp
                    <div
                        id="hero-interactive-preview"
                        x-data="{ activePreview: @js($initialPreview) }"
                        class="lg:col-span-5"
                    >
                        <div class="max-w-md mx-auto rounded-3xl bg-white/[0.04] border border-white/12 p-4 sm:p-5 shadow-2xl shadow-black/40">
                            {{-- Interactive Preview Type Pills --}}
                            <div class="flex items-center justify-between gap-1.5 p-1 rounded-2xl bg-black/35 border border-white/10 mb-4 overflow-x-auto scrollbar-hide">
                                @foreach($previewCards as $card)
                                    <button
                                        type="button"
                                        id="hero-preview-tab-{{ $card['value'] }}"
                                        @click="activePreview = @js($card['value'])"
                                        :class="activePreview === @js($card['value'])
                                            ? 'bg-white text-stone-950 shadow-sm'
                                            : 'text-stone-300 hover:text-white hover:bg-white/10'"
                                        class="flex-1 min-w-fit inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-xl text-[11px] font-semibold transition-all cursor-pointer whitespace-nowrap"
                                    >
                                        <span aria-hidden="true">{{ $card['emoji'] }}</span>
                                        <span class="hidden sm:inline">{{ $card['label'] }}</span>
                                    </button>
                                @endforeach
                            </div>

                            {{-- Active Editorial Invitation Preview Card --}}
                            @foreach($previewCards as $card)
                                <div
                                    x-show="activePreview === @js($card['value'])"
                                    @if(! $loop->first) x-cloak @endif
                                    x-transition:enter="transition ease-out duration-250"
                                    x-transition:enter-start="opacity-0 translate-y-1.5"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="rounded-2xl overflow-hidden bg-[#1A181D] border border-white/10"
                                >
                                    <div class="relative aspect-[4/3] bg-stone-900 overflow-hidden">
                                        @if($card['thumbnail_url'])
                                            <img
                                                src="{{ $card['thumbnail_url'] }}"
                                                alt="Pratinjau Undangan {{ $card['label'] }}"
                                                class="w-full h-full object-cover object-top"
                                            >
                                            <div class="absolute inset-0 bg-gradient-to-t from-[#121114] via-[#121114]/30 to-transparent"></div>
                                        @else
                                            <div
                                                class="w-full h-full flex items-center justify-center"
                                                style="background: radial-gradient(circle at 50% 30%, {{ $card['accent'] }}45, #121114 75%);"
                                            >
                                                <span class="text-5xl" aria-hidden="true">{{ $card['emoji'] }}</span>
                                            </div>
                                        @endif

                                        <div class="absolute top-3 inset-x-3 flex items-center justify-between gap-2">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#121114]/80 text-white backdrop-blur-sm border border-white/15">
                                                <span aria-hidden="true">{{ $card['emoji'] }}</span>
                                                <span>{{ $card['label'] }}</span>
                                            </span>
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-black/65 text-amber-200 backdrop-blur-sm border border-white/10">
                                                {{ $card['badge'] }}
                                            </span>
                                        </div>

                                        <div class="absolute bottom-3 inset-x-4 text-left">
                                            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-amber-200/90">
                                                {{ $card['eyebrow'] }}
                                            </p>
                                            <p
                                                class="mt-0.5 text-xl sm:text-2xl font-semibold text-white leading-tight truncate"
                                                style="font-family: 'Playfair Display', Georgia, serif;"
                                            >
                                                {{ $card['headline'] }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="p-4 text-left">
                                        <p class="text-xs text-stone-300 leading-relaxed mb-4">
                                            {{ $card['meta'] }}
                                        </p>

                                        <div class="flex items-center gap-2">
                                            <a
                                                href="{{ $card['demo_url'] }}"
                                                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold bg-white text-stone-950 hover:bg-stone-100 transition-colors"
                                            >
                                                <span>Lihat Demo</span>
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                                </svg>
                                            </a>
                                            <a
                                                href="{{ $card['create_url'] }}"
                                                class="flex-1 inline-flex items-center justify-center px-3.5 py-2.5 rounded-xl text-xs font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 hover:brightness-110 transition-all"
                                            >
                                                Pakai Tema Ini
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Factual Capabilities Strip --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-14 pt-8 border-t border-white/10 text-left">
                    <div class="px-4 py-3 rounded-xl bg-white/[0.03] border border-white/[0.06]">
                        <div class="text-2xl font-bold text-white">{{ count($this->availableTypeTabs) }} Jenis Acara</div>
                        <p class="text-xs text-stone-400 mt-1">Pernikahan, Ulang Tahun, Aqiqah, Khitanan &amp; Wisuda</p>
                    </div>
                    <div class="px-4 py-3 rounded-xl bg-white/[0.03] border border-white/[0.06]">
                        <div class="text-2xl font-bold text-white">{{ $this->totalActiveThemes }} Tema Siap Pakai</div>
                        <p class="text-xs text-stone-400 mt-1">Responsif untuk semua layar HP</p>
                    </div>
                    <div class="px-4 py-3 rounded-xl bg-white/[0.03] border border-white/[0.06]">
                        <div class="text-2xl font-bold text-white">RSVP Real-Time</div>
                        <p class="text-xs text-stone-400 mt-1">Pantau kehadiran &amp; doa tamu</p>
                    </div>
                    <div class="px-4 py-3 rounded-xl bg-white/[0.03] border border-white/[0.06]">
                        <div class="text-2xl font-bold text-white">Sebar Personal</div>
                        <p class="text-xs text-stone-400 mt-1">Link nama tamu otomatis via WA</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 1: Event Types Showcase (#event-types) --}}
        <section id="event-types" class="py-20 sm:py-28 bg-[#FAF8F5] dark:bg-[#0E0D10] border-b border-stone-200/70 dark:border-white/10 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mx-auto text-center mb-14">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-600 dark:text-rose-400 mb-3">Pilihan Acara</p>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-stone-900 dark:text-white tracking-tight mb-4"
                        style="font-family: 'Playfair Display', Georgia, serif;"
                    >
                        Satu Platform untuk Setiap Perayaan
                    </h2>
                    <p class="text-base text-stone-600 dark:text-stone-400 leading-relaxed">
                        Setiap jenis undangan dirancang khusus — mulai dari susunan profil, doa, sesi acara, hingga pesan sebar WhatsApp yang sesuai konteks acaranya.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    @foreach($this->availableTypeTabs as $eventType)
                        @php
                            $themeCount = $this->typeThemeCounts[$eventType->value] ?? 0;
                            $demoUrl = route('invitation.demo', ['type' => $eventType->value]);
                            $createUrl = auth()->check()
                                ? route('invitations.create', ['type' => $eventType->value])
                                : route('register', ['type' => $eventType->value]);
                        @endphp
                        <article
                            id="event-card-{{ $eventType->value }}"
                            class="flex flex-col justify-between rounded-3xl bg-white dark:bg-[#17151B] border border-stone-200/90 dark:border-white/10 p-7 shadow-sm hover:shadow-xl hover:shadow-stone-900/5 dark:hover:shadow-black/40 hover:-translate-y-1 transition-all duration-300"
                        >
                            <div>
                                <div class="flex items-start justify-between gap-3 mb-5">
                                    <div class="w-13 h-13 rounded-2xl bg-stone-100 dark:bg-white/[0.06] border border-stone-200/80 dark:border-white/10 flex items-center justify-center text-2xl">
                                        <span aria-hidden="true">{{ $eventType->emoji() }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        @if($eventType->isNewFeature())
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-100 dark:bg-amber-500/15 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30">
                                                Baru
                                            </span>
                                        @endif
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-stone-100 dark:bg-white/[0.07] text-stone-700 dark:text-stone-300 border border-stone-200 dark:border-white/10">
                                            {{ $themeCount }} Tema
                                        </span>
                                    </div>
                                </div>

                                <h3 class="text-2xl font-bold text-stone-900 dark:text-white mb-2">Undangan {{ $eventType->label() }}</h3>
                                <p class="text-sm text-stone-600 dark:text-stone-400 leading-relaxed mb-6">
                                    {{ $eventType->tagline() }}
                                </p>

                                <ul class="space-y-2.5 mb-8">
                                    @foreach($eventType->highlights() as $highlight)
                                        <li class="flex items-start gap-2.5 text-sm text-stone-700 dark:text-stone-300">
                                            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <span>{{ $highlight }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="flex items-center gap-2.5 pt-4 border-t border-stone-100 dark:border-white/10">
                                <a
                                    href="{{ $demoUrl }}"
                                    id="event-card-demo-{{ $eventType->value }}"
                                    class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-stone-800 dark:text-stone-200 bg-stone-100 dark:bg-white/[0.07] hover:bg-stone-200 dark:hover:bg-white/[0.14] transition-colors"
                                >
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Lihat Demo
                                </a>
                                <a
                                    href="{{ $createUrl }}"
                                    id="event-card-create-{{ $eventType->value }}"
                                    class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-stone-900 dark:bg-gradient-to-r dark:from-rose-500 dark:to-amber-500 hover:bg-rose-600 dark:hover:brightness-110 transition-all"
                                >
                                    Buat Undangan
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Coming Soon Roadmap Strip --}}
                @if(count($this->comingSoonTypes) > 0)
                    <div class="mt-10 pt-8 border-t border-stone-200/80 dark:border-white/10 flex flex-col sm:flex-row items-center justify-center gap-3 text-center">
                        <span class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 dark:text-stone-400 shrink-0">Segera Hadir:</span>
                        <div class="flex flex-wrap items-center justify-center gap-2">
                            @foreach(array_slice($this->comingSoonTypes, 0, 6) as $upcoming)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium text-stone-500 dark:text-stone-400 bg-white dark:bg-[#17151B] border border-stone-200/80 dark:border-white/10">
                                    <span aria-hidden="true">{{ $upcoming->emoji() }}</span>
                                    <span>{{ $upcoming->label() }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- Section 2: Filterable Theme Catalog (#themes) --}}
        <section id="themes" class="py-20 sm:py-28 bg-white dark:bg-[#121116] transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-700 dark:text-amber-300 mb-3">Koleksi Tema</p>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-stone-900 dark:text-white tracking-tight mb-4"
                        style="font-family: 'Playfair Display', Georgia, serif;"
                    >
                        Tema Pilihan Terbaik
                    </h2>
                    <p class="text-base text-stone-600 dark:text-stone-400">
                        Filter berdasarkan jenis acara, buka Live Demo langsung dari kartu tema, atau klik Pakai untuk mulai mengisi data undangan Anda.
                    </p>
                </div>

                {{-- Filter Tabs --}}
                <div class="flex flex-wrap items-center justify-center gap-2 mb-10" role="tablist" aria-label="Filter tema berdasarkan jenis acara">
                    <button
                        type="button"
                        id="welcome-filter-all"
                        wire:click="setThemeTypeFilter('all')"
                        @class([
                            'inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-sm font-semibold transition-all border cursor-pointer',
                            'bg-stone-900 dark:bg-white text-white dark:text-stone-950 border-stone-900 dark:border-white shadow-sm' => $themeTypeFilter === 'all',
                            'bg-stone-50 dark:bg-white/[0.05] text-stone-700 dark:text-stone-300 border-stone-200 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/20 hover:bg-stone-100 dark:hover:bg-white/[0.1]' => $themeTypeFilter !== 'all',
                        ])
                    >
                        <span>Semua Acara</span>
                        <span @class([
                            'text-xs px-1.5 py-0.5 rounded-full',
                            'bg-white/20 dark:bg-stone-900/15 text-white dark:text-stone-900' => $themeTypeFilter === 'all',
                            'bg-stone-200/80 dark:bg-white/10 text-stone-600 dark:text-stone-300' => $themeTypeFilter !== 'all',
                        ])>{{ $this->totalActiveThemes }}</span>
                    </button>

                    @foreach($this->availableTypeTabs as $typeTab)
                        @php $tabCount = $this->typeThemeCounts[$typeTab->value] ?? 0; @endphp
                        <button
                            type="button"
                            id="welcome-filter-{{ $typeTab->value }}"
                            wire:click="setThemeTypeFilter('{{ $typeTab->value }}')"
                            @class([
                                'inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-sm font-semibold transition-all border cursor-pointer',
                                'bg-rose-600 dark:bg-rose-500 text-white border-rose-600 dark:border-rose-500 shadow-sm' => $themeTypeFilter === $typeTab->value,
                                'bg-stone-50 dark:bg-white/[0.05] text-stone-700 dark:text-stone-300 border-stone-200 dark:border-white/10 hover:border-rose-300 dark:hover:border-rose-500/40 hover:bg-rose-50/40 dark:hover:bg-rose-500/10' => $themeTypeFilter !== $typeTab->value,
                            ])
                        >
                            <span aria-hidden="true">{{ $typeTab->emoji() }}</span>
                            <span>{{ $typeTab->label() }}</span>
                            <span @class([
                                'text-xs px-1.5 py-0.5 rounded-full',
                                'bg-white/20 text-white' => $themeTypeFilter === $typeTab->value,
                                'bg-stone-200/80 dark:bg-white/10 text-stone-600 dark:text-stone-300' => $themeTypeFilter !== $typeTab->value,
                            ])>{{ $tabCount }}</span>
                        </button>
                    @endforeach
                </div>

                {{-- Theme Grid --}}
                <div
                    wire:loading.class="opacity-60 pointer-events-none"
                    wire:target="setThemeTypeFilter"
                    class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 transition-opacity duration-200"
                >
                    @forelse($this->themes as $theme)
                        <x-public.theme-preview-card :theme="$theme" wire:key="welcome-theme-{{ $theme->id }}" />
                    @empty
                        <div class="sm:col-span-2 lg:col-span-4 text-center py-16 px-4 rounded-3xl bg-stone-50 dark:bg-[#17151B] border border-stone-200/80 dark:border-white/10">
                            <p class="text-base font-semibold text-stone-700 dark:text-stone-200 mb-1">Belum ada tema aktif untuk kategori ini</p>
                            <p class="text-sm text-stone-500 dark:text-stone-400">Pilih kategori lain atau coba halaman demo untuk melihat tema yang tersedia.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Dynamic Filter-Aware Demo CTA --}}
                <div class="text-center mt-12">
                    <a
                        href="{{ $this->demoUrlForCurrentFilter }}"
                        id="welcome-demo-cta"
                        class="group inline-flex items-center gap-2.5 px-7 py-3.5 rounded-2xl text-sm font-semibold text-rose-700 dark:text-rose-300 bg-rose-50 dark:bg-rose-500/10 hover:bg-rose-100 dark:hover:bg-rose-500/20 border border-rose-200/70 dark:border-rose-500/25 transition-all"
                    >
                        <span>{{ $this->demoCtaLabelForCurrentFilter }}</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        {{-- Section 3: How It Works (#how-it-works) --}}
        <section id="how-it-works" class="py-20 sm:py-28 bg-[#FAF8F5] dark:bg-[#0E0D10] border-y border-stone-200/70 dark:border-white/10 transition-colors">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-600 dark:text-rose-400 mb-3">Alur Cepat</p>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-stone-900 dark:text-white tracking-tight mb-4"
                        style="font-family: 'Playfair Display', Georgia, serif;"
                    >
                        3 Langkah Siap Sebar
                    </h2>
                    <p class="text-base text-stone-600 dark:text-stone-400">
                        Tanpa perlu keahlian desain — seluruh form menyesuaikan jenis acara yang Anda pilih.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                    @php
                        $steps = [
                            ['01', 'Pilih Jenis Acara & Tema', 'Tentukan jenis undangan (Pernikahan, Ulang Tahun, Aqiqah, Khitanan, atau Wisuda) lalu pilih desain tema yang paling sesuai.'],
                            ['02', 'Lengkapi Detail Acara', 'Isi profil, jadwal sesi acara, titik Google Maps, galeri foto, hingga rekening tanda kasih lewat builder yang rapi.'],
                            ['03', 'Sebar & Pantau RSVP', 'Generate link personal dengan nama tamu, kirim lewat WhatsApp atau Instagram, dan pantau ucapan secara real-time.'],
                        ];
                    @endphp

                    @foreach($steps as $step)
                        <div class="rounded-3xl bg-white dark:bg-[#17151B] border border-stone-200/80 dark:border-white/10 p-7 shadow-sm dark:shadow-black/25">
                            <div class="text-xs font-bold tracking-[0.2em] text-rose-600 dark:text-rose-400 mb-4">LANGKAH {{ $step[0] }}</div>
                            <h3 class="text-xl font-bold text-stone-900 dark:text-white mb-2.5">{{ $step[1] }}</h3>
                            <p class="text-sm text-stone-600 dark:text-stone-400 leading-relaxed">{{ $step[2] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Section 4: Features (#features) --}}
        <section id="features" class="py-20 sm:py-28 bg-white dark:bg-[#121116] transition-colors">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-700 dark:text-amber-300 mb-3">Fitur Utama</p>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-stone-900 dark:text-white tracking-tight mb-4"
                        style="font-family: 'Playfair Display', Georgia, serif;"
                    >
                        Lengkap &amp; Siap Pakai
                    </h2>
                    <p class="text-base text-stone-600 dark:text-stone-400">
                        Dirancang untuk kebutuhan nyata tamu undangan di Indonesia — cepat dibuka, ringan di jaringan seluler, dan mudah dibagikan.
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @php
                        $features = [
                            ['Form Adaptif per Acara', 'Field data otomatis menyesuaikan Pernikahan, Ulang Tahun, Aqiqah, Khitanan, hingga Wisuda lengkap dengan detail khas tiap acara.', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                            ['RSVP & Buku Doa Digital', 'Tamu bisa mengonfirmasi kehadiran dan menuliskan doa restu langsung dari halaman undangan.', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['Sebar Nama Tamu Personal', 'Hasilkan link khusus per tamu dan template pesan WhatsApp yang ramah untuk setiap jenis acara.', 'M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z'],
                            ['Integrasi Google Maps', 'Navigasi langsung ke lokasi acara untuk 1 hingga 2 sesi berbeda agar tamu tidak tersesat.', 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'],
                            ['Countdown & Galeri Foto', 'Hitung mundur otomatis menuju hari H disertai galeri foto responsif dan musik latar opsional.', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['Amplop & Tanda Kasih', 'Tampilkan nomor rekening atau e-wallet dengan tombol salin sekali klik untuk kemudahan tamu.', 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                        ];
                    @endphp

                    @foreach($features as $feature)
                        <div class="p-7 rounded-2xl bg-[#FAF8F5] dark:bg-[#17151B] border border-stone-200/80 dark:border-white/10 hover:border-stone-300 dark:hover:border-white/20 transition-colors">
                            <div class="w-11 h-11 rounded-xl bg-white dark:bg-white/[0.06] border border-stone-200 dark:border-white/10 flex items-center justify-center text-rose-600 dark:text-rose-400 mb-5 shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="{{ $feature[2] }}"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-stone-900 dark:text-white mb-2">{{ $feature[0] }}</h3>
                            <p class="text-sm text-stone-600 dark:text-stone-400 leading-relaxed">{{ $feature[1] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Section 5: Multi-Event Testimonials (#testimonials) --}}
        <section id="testimonials" class="py-20 sm:py-28 bg-[#FAF8F5] dark:bg-[#0E0D10] border-t border-stone-200/70 dark:border-white/10 transition-colors">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-14">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700 dark:text-emerald-400 mb-3">Testimoni</p>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-stone-900 dark:text-white tracking-tight mb-4"
                        style="font-family: 'Playfair Display', Georgia, serif;"
                    >
                        Dipercaya Keluarga Indonesia
                    </h2>
                    <p class="text-base text-stone-600 dark:text-stone-400">
                        Pengalaman nyata dari pengguna undangan Pernikahan, Ulang Tahun, Aqiqah, Khitanan, dan Wisuda di ExoInvite.
                    </p>
                </div>

                @php
                    $testimonials = [
                        ['Rina & Andi', 'Jakarta', 'Pernikahan', 'Tema-temanya sangat rapi dan elegan saat dibuka dari WhatsApp. Fitur RSVP digitalnya bikin kami gampang menghitung porsi katering.'],
                        ['Aurelia & Keluarga', 'Surabaya', 'Ulang Tahun', 'Suka banget sama desain ulang tahunnya! Bisa pilih gaya elegan untuk Sweet 17, info dress code jelas, dan teman-teman gampang konfirmasi hadir.'],
                        ['Keluarga Bpk. Fauzi', 'Bandung', 'Aqiqah', 'Senang sekali ada undangan khusus Aqiqah lengkap dengan data kelahiran bayi dan doa aqiqah. Keluarga besar langsung muji tampilannya!'],
                        ['Ibu Nadia & Bpk. Hendra', 'Makassar', 'Khitanan', 'Bikin undangan walimatul khitan anak jadi praktis banget. Tinggal isi jadwal syukuran, generate link nama tamu, langsung sebar ke grup keluarga.'],
                        ['Nadia Azzahra, S.Kom', 'Depok', 'Wisuda / Ujian', 'Nuansa akademik navy & gold-nya classy banget! Bisa cantumkan gelar, fakultas, predikat Cum Laude, plus jadwal prosesi & syukuran.'],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-6">
                    @foreach($testimonials as $index => $t)
                        <figure @class([
                            'flex flex-col justify-between p-7 rounded-3xl bg-white dark:bg-[#17151B] border border-stone-200/80 dark:border-white/10 shadow-sm dark:shadow-black/25',
                            'lg:col-span-2' => $index < 3,
                            'lg:col-span-3' => $index >= 3,
                            'sm:col-span-2 lg:col-span-3' => $index === 4,
                        ])>
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-stone-100 dark:bg-white/[0.07] text-stone-700 dark:text-stone-300 border border-stone-200 dark:border-white/10">
                                        {{ $t[2] }}
                                    </span>
                                    <span class="text-xs tracking-widest text-amber-500 dark:text-amber-400" aria-label="Rating 5 dari 5">★★★★★</span>
                                </div>
                                <blockquote class="text-sm text-stone-700 dark:text-stone-300 leading-relaxed mb-6">
                                    "{{ $t[3] }}"
                                </blockquote>
                            </div>
                            <figcaption class="flex items-center gap-3 pt-4 border-t border-stone-100 dark:border-white/10">
                                <div class="w-10 h-10 rounded-full bg-stone-900 dark:bg-white/10 text-amber-200 flex items-center justify-center font-semibold text-sm shrink-0">
                                    {{ strtoupper(substr($t[0], 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-stone-900 dark:text-white">{{ $t[0] }}</div>
                                    <div class="text-xs text-stone-500 dark:text-stone-400">{{ $t[1] }}</div>
                                </div>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Section 6: Frequently Asked Questions (#faq) --}}
        <section id="faq" class="py-20 sm:py-28 bg-white dark:bg-[#121116] border-t border-stone-200/70 dark:border-white/10 transition-colors">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-14">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-600 dark:text-rose-400 mb-3">Pertanyaan Umum</p>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-stone-900 dark:text-white tracking-tight mb-4"
                        style="font-family: 'Playfair Display', Georgia, serif;"
                    >
                        Sering Ditanyakan
                    </h2>
                    <p class="text-base text-stone-600 dark:text-stone-400">
                        Jawaban singkat seputar pembuatan, penyesuaian, hingga cara menyebarkan undangan digital Anda.
                    </p>
                </div>

                @php
                    $faqs = [
                        [
                            'q' => 'Jenis acara apa saja yang didukung ExoInvite saat ini?',
                            'a' => 'Saat ini tersedia 5 jenis undangan aktif dengan formulir dan tema khusus masing-masing: Pernikahan, Ulang Tahun (gaya Elegant & Playful), Aqiqah, Khitanan, serta Wisuda / Ujian.',
                        ],
                        [
                            'q' => 'Apakah saya bisa mencoba tampilan undangan sebelum mendaftar?',
                            'a' => 'Tentu! Klik menu Live Demo di bagian atas atau pilih salah satu tombol Live Demo di halaman ini untuk mencoba langsung tampilan asli undangan di layar HP maupun desktop.',
                        ],
                        [
                            'q' => 'Apakah isi undangan masih bisa diedit setelah dipublikasikan?',
                            'a' => 'Ya, Anda bisa memperbarui detail jadwal, lokasi Google Maps, foto galeri, hingga mengganti tema kapan saja melalui Dashboard — tautan undangan yang sudah dibagikan otomatis menampilkan versi terbaru.',
                        ],
                        [
                            'q' => 'Bagaimana cara mengirim undangan dengan nama tamu berbeda-beda?',
                            'a' => 'Gunakan fitur Sebar Undangan di Dashboard. Cukup masukkan daftar nama tamu, pilih gaya template pesan, lalu klik Generate Link Personal untuk mengirim ke WhatsApp atau salin pesan untuk DM Instagram.',
                        ],
                        [
                            'q' => 'Apakah tamu perlu menginstal aplikasi untuk membuka undangan?',
                            'a' => 'Tidak perlu. Seluruh undangan terbuka langsung lewat browser HP (Chrome, Safari, maupun browser bawaan WhatsApp) dengan cepat dan tetap rapi di segala ukuran layar.',
                        ],
                        [
                            'q' => 'Apakah sudah termasuk RSVP, buku doa, dan amplop/kado digital?',
                            'a' => 'Ya! Setiap jenis undangan mendukung konfirmasi kehadiran (RSVP), ucapan doa real-time, integrasi Google Maps & Simpan Kalender, galeri foto lightbox, musik latar, serta kartu rekening/e-wallet digital opsional.',
                        ],
                    ];
                @endphp

                <div
                    x-data="{ openFaq: 0 }"
                    class="divide-y divide-stone-200 dark:divide-white/10 border-y border-stone-200 dark:border-white/10"
                >
                    @foreach($faqs as $idx => $faq)
                        <div class="py-5">
                            <button
                                type="button"
                                id="faq-toggle-{{ $idx }}"
                                @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                                :aria-expanded="openFaq === {{ $idx }}"
                                aria-controls="faq-panel-{{ $idx }}"
                                class="w-full flex items-center justify-between gap-4 text-left cursor-pointer group"
                            >
                                <span class="text-base sm:text-lg font-semibold text-stone-900 dark:text-white group-hover:text-rose-600 dark:group-hover:text-rose-400 transition-colors">
                                    {{ $faq['q'] }}
                                </span>
                                <span
                                    class="w-8 h-8 rounded-full border border-stone-200 dark:border-white/15 bg-stone-50 dark:bg-white/[0.06] flex items-center justify-center text-stone-600 dark:text-stone-300 shrink-0 transition-transform duration-200"
                                    :class="openFaq === {{ $idx }} ? 'rotate-45 bg-stone-900 dark:bg-white text-white dark:text-stone-950 border-stone-900 dark:border-white' : ''"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </span>
                            </button>
                            <div
                                id="faq-panel-{{ $idx }}"
                                x-show="openFaq === {{ $idx }}"
                                @if($idx !== 0) x-cloak @endif
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="pt-3 pr-10 text-sm sm:text-base text-stone-600 dark:text-stone-400 leading-relaxed"
                            >
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Final Editorial CTA --}}
        <section class="py-20 sm:py-24 bg-[#161417] dark:bg-[#16141B] dark:border-t dark:border-white/10 text-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-amber-200/80 mb-4">Mulai Gratis Hari Ini</p>
                <h2
                    class="text-3xl sm:text-5xl font-semibold text-white mb-5 leading-tight"
                    style="font-family: 'Playfair Display', Georgia, serif;"
                >
                    Siap Membuat Undangan Digital Anda?
                </h2>
                <p class="text-base text-stone-300/85 mb-10 max-w-xl mx-auto">
                    Pilih jenis acara, sesuaikan detailnya, dan bagikan ke seluruh tamu dalam hitungan menit.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5">
                    @auth
                        <a href="{{ route('invitations.new') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 rounded-2xl hover:brightness-110 transition-all shadow-xl shadow-rose-500/20">
                            Buat Undangan Sekarang
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 rounded-2xl hover:brightness-110 transition-all shadow-xl shadow-rose-500/20">
                            Daftar &amp; Mulai Gratis
                        </a>
                    @endauth
                    <a href="{{ $this->demoUrlForCurrentFilter }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-4 text-sm font-medium text-white bg-white/[0.07] hover:bg-white/[0.12] border border-white/15 rounded-2xl transition-colors">
                        Lihat Live Demo
                    </a>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer (Zero dead links) --}}
    <footer class="pt-16 pb-10 bg-[#0D0C0F] text-stone-400 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10 mb-14">
                <div>
                    <x-logo variant="full" :white="true" :subtitle="true" class="mb-4" />
                    <p class="text-sm text-stone-400 leading-relaxed">
                        Platform undangan digital elegan untuk Pernikahan, Ulang Tahun, Aqiqah, Khitanan, dan Wisuda. Siap dibagikan ke seluruh tamu dengan mudah.
                    </p>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4 text-xs uppercase tracking-[0.18em]">Live Demo</h4>
                    <ul class="space-y-2.5 text-sm">
                        @foreach($this->availableTypeTabs as $footerType)
                            <li>
                                <a href="{{ route('invitation.demo', ['type' => $footerType->value]) }}" class="hover:text-white transition-colors">
                                    Demo {{ $footerType->label() }}
                                </a>
                            </li>
                        @endforeach
                        <li><a href="#themes" class="hover:text-white transition-colors">Koleksi Tema</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4 text-xs uppercase tracking-[0.18em]">Navigasi</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="#event-types" class="hover:text-white transition-colors">Jenis Acara</a></li>
                        <li><a href="#how-it-works" class="hover:text-white transition-colors">Cara Kerja</a></li>
                        <li><a href="#features" class="hover:text-white transition-colors">Fitur Lengkap</a></li>
                        <li><a href="#faq" class="hover:text-white transition-colors">Pertanyaan Umum (FAQ)</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-white transition-colors">Blog &amp; Panduan</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-4 text-xs uppercase tracking-[0.18em]">Mulai</h4>
                    <ul class="space-y-2.5 text-sm">
                        @auth
                            <li><a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Dashboard Saya</a></li>
                            <li><a href="{{ route('invitations.new') }}" class="hover:text-white transition-colors">Buat Undangan Baru</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk Akun</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Daftar Gratis</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-white/10 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-stone-500">
                <div>© {{ date('Y') }} ExoInvite. All rights reserved.</div>
                <div>Dirancang untuk momen spesial keluarga Indonesia</div>
            </div>
        </div>
    </footer>
</div>
