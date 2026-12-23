@props(['theme'])

@php
    $themeType = $theme->invitationType();
    $demoUrl = route('invitation.demo', [
        'type' => $themeType->value,
        'theme' => $theme->slug,
    ]);
    $useUrl = auth()->check()
        ? route('invitations.create', ['type' => $themeType->value, 'theme' => $theme->slug])
        : route('register', ['type' => $themeType->value, 'theme' => $theme->slug]);
    $primaryColor = $theme->primary_color ?: '#b45309';
    $bgColor = $theme->background_color ?: '#faf7f2';
@endphp

<article
    {{ $attributes->merge(['class' => 'group flex flex-col rounded-2xl overflow-hidden bg-white dark:bg-[#17151B] border border-stone-200/80 dark:border-white/10 shadow-sm hover:shadow-xl hover:shadow-stone-900/10 dark:hover:shadow-black/40 hover:-translate-y-1 transition-all duration-300']) }}
>
    {{-- Preview Thumbnail --}}
    <a href="{{ $demoUrl }}" class="relative aspect-[3/4] bg-stone-100 dark:bg-stone-900 overflow-hidden block focus:outline-none">
        @if($theme->protected_thumbnail)
            <img
                src="{{ $theme->protected_thumbnail }}"
                alt="Preview tema {{ $theme->name }} ({{ $themeType->label() }})"
                loading="lazy"
                class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
            >
        @else
            <div
                class="w-full h-full flex flex-col items-center justify-center p-6 text-center relative"
                style="background: radial-gradient(circle at 30% 20%, {{ $bgColor }}, {{ $primaryColor }}22);"
            >
                <div class="absolute inset-4 rounded-xl border border-stone-900/10 pointer-events-none"></div>
                <span class="text-5xl mb-3 group-hover:scale-110 transition-transform duration-300" aria-hidden="true">{{ $themeType->emoji() }}</span>
                <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-stone-600">{{ $themeType->label() }}</span>
            </div>
        @endif

        <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/45 to-transparent pointer-events-none"></div>

        {{-- Top Badges --}}
        <div class="absolute top-3 inset-x-3 flex items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 dark:bg-[#121114]/85 text-stone-800 dark:text-stone-100 dark:border dark:border-white/10 backdrop-blur-sm shadow-sm">
                <span aria-hidden="true">{{ $themeType->emoji() }}</span>
                <span>{{ $themeType->label() }}</span>
            </span>

            @if($theme->is_premium)
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500 text-white shadow-sm">
                    Premium
                </span>
            @else
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-600 text-white shadow-sm">
                    Gratis
                </span>
            @endif
        </div>
    </a>

    {{-- Always-Visible Card Details & Actions --}}
    <div class="p-4 flex flex-col flex-1 justify-between gap-3">
        <div>
            <h3 class="text-base font-bold text-stone-900 dark:text-white truncate">{{ $theme->name }}</h3>
            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">
                {{ $theme->category ?: 'Editorial' }} · {{ $themeType->label() }}
            </p>
        </div>

        <div class="flex items-center gap-2 pt-1">
            <a
                href="{{ $demoUrl }}"
                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-stone-800 dark:text-stone-200 bg-stone-100 dark:bg-white/[0.07] hover:bg-stone-200 dark:hover:bg-white/[0.14] transition-colors"
            >
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                Live Demo
            </a>
            <a
                href="{{ $useUrl }}"
                class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl text-xs font-semibold text-white bg-stone-900 dark:bg-gradient-to-r dark:from-rose-500 dark:to-amber-500 hover:bg-rose-600 dark:hover:brightness-110 transition-all whitespace-nowrap"
            >
                Pakai
            </a>
        </div>
    </div>
</article>
