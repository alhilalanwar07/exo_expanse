@props(['name'])

{{-- 24x24 line icons, decorative: the button or link next to it carries the label. --}}
<svg {{ $attributes->class('wt-icon') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('book')
            <path d="M12 6.5C10 5 7 4.5 3.5 4.8v13.4c3.5-.3 6.5.2 8.5 1.7 2-1.5 5-2 8.5-1.7V4.8C17 4.5 14 5 12 6.5zM12 6.5v13.4" />
            @break
        @case('chevron-down')
            <path d="m6 9.5 6 6 6-6" />
            @break
        @case('chevron-left')
            <path d="m14.5 6-6 6 6 6" />
            @break
        @case('chevron-right')
            <path d="m9.5 6 6 6-6 6" />
            @break
        @case('close')
            <path d="m6 6 12 12M18 6 6 18" />
            @break
        @case('instagram')
            <rect x="4" y="4" width="16" height="16" rx="4.5" />
            <circle cx="12" cy="12" r="3.7" />
            <path d="M16.6 7.4h.01" />
            @break
        @case('calendar')
            <path d="M4 6.5h16v13H4zM4 10.5h16M8 4v4M16 4v4" />
            @break
        @case('map-pin')
            <path d="M12 21c4.5-4.8 6.5-8 6.5-11a6.5 6.5 0 1 0-13 0c0 3 2 6.2 6.5 11z" />
            <circle cx="12" cy="10" r="2.3" />
            @break
        @case('play')
            <path d="M8 5.5v13l10.5-6.5z" />
            @break
        @case('copy')
            <path d="M9 9h10.5v10.5H9zM15 9V4.5H4.5V15H9" />
            @break
        @case('camera')
            <path d="M4 8h3.5L9 5.5h6L16.5 8H20v11H4z" />
            <circle cx="12" cy="13.2" r="3.4" />
            @break
        @case('list')
            <path d="M4 7h16M4 12h16M4 17h10" />
            @break
        @case('scroll')
            <path d="M12 4v15M6.5 13.5 12 19l5.5-5.5" />
            @break
        @case('pause')
            <path d="M9 5.5v13M15 5.5v13" />
            @break
        @case('music')
            <path d="M9 17.5V6l10-2v11.5" />
            <circle cx="6.6" cy="17.5" r="2.4" />
            <circle cx="16.6" cy="15.5" r="2.4" />
            @break
        @case('image')
            <path d="M4 5h16v14H4zM4 16l4.5-4.5L13 16l3-3 4 4" />
            <circle cx="15.5" cy="9" r="1.3" />
            @break
        @case('flip')
            <path d="M4 11a8 8 0 0 1 14-4.5M20 13a8 8 0 0 1-14 4.5M18.5 3v4h-4M5.5 21v-4h4" />
            @break
        @case('timer')
            <circle cx="12" cy="13.5" r="7" />
            <path d="M12 10v3.5l2 1.5M9.5 3h5" />
            @break
        @case('download')
            <path d="M12 4v11M7 10.5l5 5 5-5M5 20h14" />
            @break
        @case('share')
            <path d="M12 15V4M8 7.5 12 3.5l4 4M6 11.5H5V20.5h14v-9h-1" />
            @break
    @endswitch
</svg>
