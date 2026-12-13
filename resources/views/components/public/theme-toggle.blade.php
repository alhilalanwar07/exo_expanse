@props([
    'variant' => 'adaptive',
    'showLabel' => false,
])

@php
    $variantClasses = match ($variant) {
        'dark-nav' => 'text-white/80 hover:text-white bg-white/[0.07] hover:bg-white/[0.14] border border-white/15',
        default => 'text-stone-600 dark:text-stone-200 hover:text-stone-900 dark:hover:text-white bg-white/90 dark:bg-white/[0.06] hover:bg-stone-100 dark:hover:bg-white/[0.12] border border-stone-200/90 dark:border-white/15 shadow-xs',
    };
@endphp

<button
    type="button"
    onclick="window.__exoToggleTheme && window.__exoToggleTheme()"
    aria-label="Ubah tema terang atau gelap"
    title="Ubah mode terang / gelap"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center justify-center gap-2 rounded-xl transition-all cursor-pointer ' . ($showLabel ? 'px-3 py-2 text-xs font-semibold ' : 'p-2 ') . $variantClasses,
    ]) }}
>
    {{-- Sun Icon (shown in Dark Mode -> switch to Light Mode) --}}
    <svg class="hidden dark:block w-4 h-4 text-amber-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
    </svg>
    {{-- Moon Icon (shown in Light Mode -> switch to Dark Mode) --}}
    <svg class="block dark:hidden w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
    </svg>

    @if($showLabel)
        <span class="hidden dark:inline">Mode Terang</span>
        <span class="inline dark:hidden">Mode Gelap</span>
    @endif
</button>
