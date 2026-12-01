@php
    $activeType = $this->activeTypeEnum();
    $hasMultipleThemes = count($filteredThemes) > 1;
@endphp

<div
    class="theme-page-router relative"
    x-data="{
        bannerHeight: 58,
        syncHeight() {
            const el = this.$refs.demoBanner;
            if (el) {
                this.bannerHeight = el.offsetHeight;
            }
        }
    }"
    x-init="
        syncHeight();
        window.addEventListener('resize', () => syncHeight());
        if (window.ResizeObserver && $refs.demoBanner) {
            new ResizeObserver(() => syncHeight()).observe($refs.demoBanner);
        }
    "
>
    @push('fonts')
        @if(!empty($this->googleFontsUrl))
            <link rel="stylesheet" href="{{ $this->googleFontsUrl }}">
        @endif
    @endpush

    @push('styles')
        <style>
            {!! $this->themeCssVariables !!}
        </style>
    @endpush

    @unless($isEmbedded)
        {{-- Editorial Type-Aware Demo Bar --}}
        <header
            x-ref="demoBanner"
            id="demo-banner"
            class="fixed top-0 left-0 right-0 z-[999999] bg-slate-950/92 text-white backdrop-blur-md border-b border-white/10 shadow-xl shadow-black/25 font-outfit"
        >
            <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6 py-2">
                {{-- Top / Desktop Row --}}
                <div class="flex items-center justify-between gap-2 sm:gap-4">
                    {{-- Left: Back + Brand Context --}}
                    <div class="flex items-center gap-2 shrink-0">
                        <a
                            href="{{ $this->backUrl() }}"
                            id="demo-back-link"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white/[0.06] hover:bg-white/[0.12] border border-white/10 text-xs font-medium text-white/85 hover:text-white transition-colors"
                            title="Kembali ke {{ $this->backLabel() }}"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span class="hidden sm:inline">{{ $this->backLabel() }}</span>
                        </a>

                        <div class="hidden lg:flex items-center gap-2 pl-1">
                            <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-amber-300/90">Live Demo</span>
                            <span class="text-white/20">/</span>
                            <span class="text-xs font-medium text-white/80">{{ $activeType->label() }}</span>
                        </div>
                    </div>

                    {{-- Center: Event Type Switcher (Full page reload so theme JS/fonts re-init cleanly) --}}
                    <nav
                        aria-label="Pilih jenis undangan demo"
                        class="flex items-center gap-1 p-1 rounded-full bg-white/[0.06] border border-white/10 overflow-x-auto scrollbar-hide max-w-full"
                    >
                        @foreach($availableDemoTypes as $typeItem)
                            @php $isActive = $typeItem['value'] === $activeEventType; @endphp
                            <a
                                href="{{ $typeItem['url'] }}"
                                id="demo-type-tab-{{ $typeItem['value'] }}"
                                aria-current="{{ $isActive ? 'page' : 'false' }}"
                                @class([
                                    'inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full text-xs font-semibold transition-all whitespace-nowrap shrink-0',
                                    'bg-white text-slate-950 shadow-sm' => $isActive,
                                    'text-white/75 hover:text-white hover:bg-white/10' => ! $isActive,
                                ])
                            >
                                <span aria-hidden="true">{{ $typeItem['emoji'] }}</span>
                                <span>{{ $typeItem['label'] }}</span>
                                @if($typeItem['is_new'] && ! $isActive)
                                    <span class="hidden sm:inline-block px-1.5 py-0.2 rounded-full text-[9px] font-bold uppercase tracking-wider bg-amber-400/20 text-amber-200 border border-amber-300/25">
                                        Baru
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </nav>

                    {{-- Right: Theme Selector (Desktop) + Primary CTA --}}
                    <div class="flex items-center gap-2 shrink-0">
                        {{-- Desktop Theme Switcher (Filtered to Active Event Type) --}}
                        <div class="hidden md:flex items-center">
                            @if($hasMultipleThemes)
                                <label for="demo-theme-select-desktop" class="sr-only">Pilih tema {{ $activeType->label() }}</label>
                                <select
                                    id="demo-theme-select-desktop"
                                    x-data
                                    x-on:change="window.location.href = '{{ route('invitation.demo') }}?type={{ $activeEventType }}&theme=' + encodeURIComponent($event.target.value)"
                                    class="text-xs font-medium bg-white/[0.08] hover:bg-white/[0.12] border border-white/15 rounded-xl pl-3 pr-8 py-1.5 text-white focus:ring-2 focus:ring-rose-400/40 focus:border-white/30 max-w-[210px] transition-colors cursor-pointer [&>option]:text-slate-900 [&>option]:bg-white"
                                >
                                    @foreach($filteredThemes as $t)
                                        <option value="{{ $t['slug'] }}" @selected($t['slug'] === $themeSlug)>
                                            {{ $t['name'] }}{{ $t['is_premium'] ? ' ★' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            @elseif($activeThemeName !== '')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/[0.06] border border-white/10 text-xs font-medium text-white/85 whitespace-nowrap">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    {{ $activeThemeName }}
                                </span>
                            @endif
                        </div>

                        <a
                            href="{{ $this->useThemeUrl() }}"
                            id="demo-use-theme-cta"
                            class="inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-1.5 bg-gradient-to-r from-rose-500 to-amber-500 hover:brightness-110 text-white text-xs font-semibold rounded-xl shadow-md shadow-rose-500/20 transition-all whitespace-nowrap"
                        >
                            <span class="hidden sm:inline">{{ $this->useThemeLabel() }}</span>
                            <span class="sm:hidden">Pakai</span>
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Mobile Sub-Row: Active Event Info + Filtered Theme Selector --}}
                <div class="flex md:hidden items-center justify-between gap-2 pt-2 mt-2 border-t border-white/10">
                    <div class="flex items-center gap-1.5 min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md bg-white/10 text-amber-200 shrink-0">
                            Demo {{ $activeType->label() }}
                        </span>
                        @if(! $hasMultipleThemes && $activeThemeName !== '')
                            <span class="text-xs text-white/80 font-medium truncate">{{ $activeThemeName }}</span>
                        @endif
                    </div>

                    @if($hasMultipleThemes)
                        <label for="demo-theme-select-mobile" class="sr-only">Pilih tema {{ $activeType->label() }}</label>
                        <select
                            id="demo-theme-select-mobile"
                            x-data
                            x-on:change="window.location.href = '{{ route('invitation.demo') }}?type={{ $activeEventType }}&theme=' + encodeURIComponent($event.target.value)"
                            class="flex-1 max-w-[220px] text-xs font-medium bg-white/[0.08] border border-white/15 rounded-lg pl-2.5 pr-7 py-1 text-white focus:ring-2 focus:ring-rose-400/40 [&>option]:text-slate-900 [&>option]:bg-white"
                        >
                            @foreach($filteredThemes as $t)
                                <option value="{{ $t['slug'] }}" @selected($t['slug'] === $themeSlug)>
                                    {{ $t['name'] }}{{ $t['is_premium'] ? ' ★' : '' }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>
            </div>
        </header>

        {{-- Dynamic Spacer matching actual fixed banner height --}}
        <div class="h-[92px] md:h-[58px]" :style="'height: ' + bannerHeight + 'px'"></div>
    @endunless

    {{-- Theme Content --}}
    @livewire($themeComponent, ['invitation' => $invitation, 'metadata' => $metadata], key($activeEventType.'-'.$themeSlug))
</div>
