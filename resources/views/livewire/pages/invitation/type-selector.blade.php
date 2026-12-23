<div
    x-data="{ toast: { show: false, message: '', type: 'success' } }"
    x-on:toast.window="toast.message = $event.detail.message; toast.type = $event.detail.type; toast.show = true; setTimeout(() => toast.show = false, 3000)"
>
    <x-toast-notification />

    {{-- Top Header & Breadcrumb --}}
    <div class="mb-8">
        <a
            href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 transition-colors mb-4"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Dashboard
        </a>

        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Pilih Jenis Undangan</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-1.5">
                    Pilih jenis acara yang sesuai — formulir, tema, dan teks pesan sebar otomatis menyesuaikan.
                </p>
            </div>
            <a
                href="{{ route('invitation.demo') }}"
                target="_blank"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors shrink-0"
            >
                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                Jelajahi Semua Demo
            </a>
        </div>
    </div>

    {{-- Available Types Section --}}
    <section aria-labelledby="available-types-heading" class="mb-12">
        <div class="flex items-center justify-between mb-5">
            <h2 id="available-types-heading" class="text-base font-semibold text-slate-800 dark:text-slate-200 flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                Tersedia Sekarang ({{ count($availableTypes) }})
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($availableTypes as $type)
                @php
                    $themeCount = $themeCounts[$type->value] ?? 0;
                    $sampleTheme = $sampleThemes[$type->value] ?? null;
                    $demoUrl = route('invitation.demo', ['type' => $type->value]);
                @endphp
                <article
                    id="type-card-{{ $type->value }}"
                    class="group flex flex-col justify-between rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-xl hover:shadow-slate-900/5 dark:hover:shadow-black/30 hover:border-slate-300 dark:hover:border-slate-700 transition-all duration-300 overflow-hidden"
                >
                    <div>
                        {{-- Subtle Theme Preview Header --}}
                        <div class="relative h-32 bg-slate-100 dark:bg-slate-800 overflow-hidden border-b border-slate-200/70 dark:border-slate-800">
                            @if($sampleTheme?->protected_thumbnail)
                                <img
                                    src="{{ $sampleTheme->protected_thumbnail }}"
                                    alt="Preview {{ $type->label() }}"
                                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-950/25 to-transparent"></div>
                            @else
                                <div class="w-full h-full bg-gradient-to-br {{ $type->gradient() }} opacity-90"></div>
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/55 to-transparent"></div>
                            @endif

                            {{-- Top Badges --}}
                            <div class="absolute top-3 inset-x-3 flex items-center justify-between gap-2">
                                @if($type->isNewFeature())
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-400 text-slate-950 shadow-sm">
                                        Baru
                                    </span>
                                @else
                                    <span></span>
                                @endif

                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-950/70 text-white backdrop-blur-sm border border-white/15">
                                    {{ $themeCount }} Tema Aktif
                                </span>
                            </div>

                            {{-- Type Emblem & Label --}}
                            <div class="absolute bottom-3 inset-x-4 flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-white/95 dark:bg-slate-900/95 shadow-md flex items-center justify-center text-2xl shrink-0">
                                    <span aria-hidden="true">{{ $type->emoji() }}</span>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-lg font-bold text-white leading-tight truncate">Undangan {{ $type->label() }}</h3>
                                    @if($sampleTheme)
                                        <p class="text-[11px] text-white/80 truncate">Termasuk tema {{ $sampleTheme->name }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="p-6">
                            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed mb-5">
                                {{ $type->tagline() }}
                            </p>

                            <ul class="space-y-2.5">
                                @foreach($type->highlights() as $highlight)
                                    <li class="flex items-start gap-2.5 text-sm text-slate-700 dark:text-slate-300">
                                        <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>{{ $highlight }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    {{-- Card Actions --}}
                    <div class="px-6 pb-6 pt-2 flex items-center gap-2.5">
                        <button
                            type="button"
                            id="select-type-{{ $type->value }}"
                            wire:click="select('{{ $type->value }}')"
                            wire:loading.attr="disabled"
                            wire:target="select('{{ $type->value }}')"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 hover:brightness-105 shadow-sm shadow-rose-500/20 transition-all cursor-pointer disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="select('{{ $type->value }}')">Buat Undangan</span>
                            <span wire:loading wire:target="select('{{ $type->value }}')">Membuka...</span>
                            <svg wire:loading.remove wire:target="select('{{ $type->value }}')" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>

                        <a
                            href="{{ $demoUrl }}"
                            target="_blank"
                            id="demo-type-{{ $type->value }}"
                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors whitespace-nowrap"
                            title="{{ $type->demoCtaLabel() }}"
                        >
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Demo
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Coming Soon Section --}}
    <section aria-labelledby="coming-soon-types-heading">
        <div class="flex items-center justify-between mb-4">
            <h2 id="coming-soon-types-heading" class="text-base font-semibold text-slate-700 dark:text-slate-300 flex items-center gap-2">
                <span class="w-2 h-2 bg-amber-500 rounded-full"></span>
                Segera Hadir
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3.5">
            @foreach($comingSoonTypes as $type)
                <div class="rounded-2xl p-4 bg-white/70 dark:bg-slate-900/60 border border-dashed border-slate-300 dark:border-slate-700/80 flex items-start gap-3.5 opacity-80">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-xl shrink-0 grayscale">
                        <span aria-hidden="true">{{ $type->emoji() }}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $type->label() }}</h3>
                            <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 shrink-0">
                                Segera
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 line-clamp-2">{{ $type->description() }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
