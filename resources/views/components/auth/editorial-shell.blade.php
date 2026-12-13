@props([
    'eyebrow' => 'ExoInvite',
    'heading' => '',
    'subtitle' => '',
    'sideHeading' => 'Satu Akun untuk Semua Perayaan Keluarga',
    'sideSubtitle' => 'Rancang undangan digital elegan, pantau RSVP real-time, dan bagikan link personal ke seluruh tamu lewat WhatsApp.',
    'intendedTypeEnum' => null,
    'intendedThemeName' => null,
    'availableEventTypes' => [],
])

<div class="min-h-screen bg-[#FAF8F5] dark:bg-[#0E0D10] text-stone-900 dark:text-stone-100 grid lg:grid-cols-12 selection:bg-rose-500/20 selection:text-rose-900 dark:selection:text-rose-200 transition-colors duration-300">
    {{-- Left Editorial Charcoal Showcase (Desktop) --}}
    <aside class="hidden lg:flex lg:col-span-5 xl:col-span-5 relative overflow-hidden bg-[#121114] dark:bg-[#121116] dark:border-r dark:border-white/10 text-white flex-col justify-between p-10 xl:p-14">
        {{-- Subtle Warm Ambient Lighting (Matches Welcome Hero) --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 75% 55% at 88% 12%, rgba(244, 63, 94, 0.16), transparent 65%), radial-gradient(ellipse 65% 50% at 12% 90%, rgba(217, 119, 6, 0.14), transparent 65%);"
        ></div>

        <div class="relative z-10">
            <x-logo variant="full" :white="true" />
        </div>

        <div class="relative z-10 my-auto py-10 space-y-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-amber-200/80 mb-4">
                    Undangan Digital Multi-Acara
                </p>
                <h2
                    class="text-3xl xl:text-4xl font-semibold text-white leading-[1.18] tracking-tight"
                    style="font-family: 'Playfair Display', Georgia, serif;"
                >
                    {{ $sideHeading }}
                </h2>
                <p class="mt-4 text-sm xl:text-base text-stone-300/85 leading-relaxed">
                    {{ $sideSubtitle }}
                </p>
            </div>

            {{-- Active Event Types Quick Demo Links --}}
            @if(! empty($availableEventTypes))
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-stone-400 mb-3">
                        5 Jenis Undangan Tersedia
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($availableEventTypes as $eventType)
                            <a
                                href="{{ route('invitation.demo', ['type' => $eventType->value]) }}"
                                target="_blank"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-medium bg-white/[0.06] hover:bg-white/[0.14] text-stone-100 border border-white/10 transition-colors"
                            >
                                <span aria-hidden="true">{{ $eventType->emoji() }}</span>
                                <span>{{ $eventType->label() }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Value Checklist --}}
            <ul class="space-y-3 pt-4 border-t border-white/10">
                <li class="flex items-start gap-3 text-sm text-stone-300">
                    <span class="mt-0.5 w-5 h-5 rounded-full bg-emerald-500/15 text-emerald-300 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <span>Form &amp; tema otomatis menyesuaikan jenis acara pilihan Anda.</span>
                </li>
                <li class="flex items-start gap-3 text-sm text-stone-300">
                    <span class="mt-0.5 w-5 h-5 rounded-full bg-emerald-500/15 text-emerald-300 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <span>Sebar link nama tamu personal via WhatsApp &amp; pantau RSVP real-time.</span>
                </li>
                <li class="flex items-start gap-3 text-sm text-stone-300">
                    <span class="mt-0.5 w-5 h-5 rounded-full bg-emerald-500/15 text-emerald-300 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <span>Bisa diedit kapan saja bahkan setelah undangan dipublikasikan.</span>
                </li>
            </ul>
        </div>

        <div class="relative z-10 flex items-center justify-between text-xs text-stone-400 pt-6 border-t border-white/10">
            <span>&copy; {{ date('Y') }} ExoInvite</span>
            <a href="{{ route('invitation.demo') }}" class="inline-flex items-center gap-1.5 text-amber-200/90 hover:text-amber-100 font-medium transition-colors">
                <span>Jelajahi Live Demo</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </aside>

    {{-- Right Clean Editorial Form Column --}}
    <main class="lg:col-span-7 xl:col-span-7 flex flex-col justify-between min-h-screen px-4 sm:px-8 py-6 sm:py-10">
        {{-- Top Utility Header --}}
        <div class="w-full max-w-md mx-auto flex items-center justify-between gap-3">
            <div class="lg:hidden">
                <x-logo variant="full" />
            </div>
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-medium text-stone-500 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white transition-colors lg:ml-0 ml-auto"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
            <x-public.theme-toggle variant="adaptive" id="auth-theme-toggle" />
        </div>

        {{-- Main Form Card --}}
        <div class="w-full max-w-md mx-auto my-auto py-8">
            <div class="mb-7">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-600 dark:text-rose-400 mb-2">
                    {{ $eyebrow }}
                </p>
                <h1
                    class="text-3xl sm:text-4xl font-semibold text-stone-900 dark:text-white tracking-tight leading-tight"
                    style="font-family: 'Playfair Display', Georgia, serif;"
                >
                    {{ $heading }}
                </h1>
                @if($subtitle !== '')
                    <p class="mt-2 text-sm sm:text-base text-stone-600 dark:text-stone-400 leading-relaxed">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>

            {{-- Selected Event/Theme Context Banner (when redirected from Live Demo or Welcome cards) --}}
            @if($intendedTypeEnum)
                <div
                    id="auth-intended-context"
                    class="mb-6 rounded-2xl border border-amber-200/90 dark:border-amber-500/25 bg-amber-50/80 dark:bg-amber-500/10 px-4 py-3.5 flex items-start gap-3"
                >
                    <div class="w-10 h-10 rounded-xl bg-white dark:bg-[#1B1820] border border-amber-200/80 dark:border-amber-500/30 flex items-center justify-center text-xl shrink-0 shadow-xs">
                        <span aria-hidden="true">{{ $intendedTypeEnum->emoji() }}</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-amber-800 dark:text-amber-300">
                            Pilihan Anda Tersimpan
                        </p>
                        <p class="text-sm font-semibold text-stone-900 dark:text-white mt-0.5">
                            Undangan {{ $intendedTypeEnum->label() }}
                            @if($intendedThemeName)
                                <span class="font-normal text-stone-600 dark:text-stone-300">· Tema {{ $intendedThemeName }}</span>
                            @endif
                        </p>
                        <p class="text-xs text-stone-600 dark:text-stone-400 mt-0.5">
                            Anda akan langsung diarahkan ke Builder setelah selesai.
                        </p>
                    </div>
                </div>
            @endif

            <div class="rounded-3xl bg-white dark:bg-[#17151B] border border-stone-200/90 dark:border-white/10 p-6 sm:p-8 shadow-xl shadow-stone-900/[0.04] dark:shadow-black/40 transition-colors">
                {{ $slot }}
            </div>
        </div>

        {{-- Mobile Footer Note --}}
        <div class="w-full max-w-md mx-auto text-center lg:text-left text-xs text-stone-400 dark:text-stone-500">
            <span class="lg:hidden">&copy; {{ date('Y') }} ExoInvite · </span>
            <span>Keamanan akun dilindungi enkripsi standar modern.</span>
        </div>
    </main>
</div>
