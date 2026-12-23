@props(['wedding'])

@php
    $pages = array_filter([
        'hero' => 'Awal',
        'couple' => 'Mempelai',
        'countdown' => $wedding->countdown->isVisible() ? 'Hitung mundur' : null,
        'events' => 'Waktu dan tempat',
        'gallery' => $wedding->gallery->isVisible() ? 'Galeri' : null,
        'story' => $wedding->stories !== [] ? 'Kisah kami' : null,
        'gift' => $wedding->gift->enabled ? 'Tanda kasih' : null,
        'rsvp' => $wedding->showRsvp ? 'Kehadiran dan ucapan' : null,
    ], fn (?string $label, string $id) => $label !== null && ! $wedding->theme->hides($id), ARRAY_FILTER_USE_BOTH);
@endphp

<div class="wt-controls" data-keeps-scrolling wire:ignore x-cloak x-show="isOpen" x-transition.opacity>
    <nav class="wt-menu" id="wt-menu" aria-label="Daftar isi undangan" x-show="menuOpen" x-transition.opacity
        x-on:click.outside="menuOpen = false" x-on:keydown.escape.window="menuOpen = false">
        <p class="wt-menu__title">Daftar isi</p>
        <ul>
            @foreach ($pages as $id => $label)
                <li><a href="#{{ $id }}" x-on:click.prevent="goTo('{{ $id }}')">{{ $label }}</a></li>
            @endforeach
        </ul>
    </nav>

    <div class="wt-toolbar" role="group" aria-label="Kontrol undangan">
        <span class="wt-toolbar__progress" x-bind:style="`transform: scaleX(${scrollProgress / 100})`" aria-hidden="true"></span>

        <button type="button" x-on:click.stop="menuOpen = !menuOpen" x-bind:aria-expanded="menuOpen"
            aria-controls="wt-menu" aria-label="Daftar isi">
            <x-themes.wedding.icon name="list" />
        </button>

        <button type="button" x-on:click="toggleAutoScroll()" x-bind:aria-pressed="autoScrolling" aria-label="Gulir otomatis">
            <x-themes.wedding.icon name="scroll" x-show="!autoScrolling" />
            <x-themes.wedding.icon name="pause" x-show="autoScrolling" x-cloak />
        </button>

        <button type="button" class="wt-toolbar__speed" x-show="autoScrolling" x-cloak x-on:click="nextScrollSpeed()"
            x-bind:aria-label="`Kecepatan gulir ${scrollSpeed} kali`" x-text="`${scrollSpeed}×`"></button>

        @if ($wedding->music)
            <button type="button" x-on:click="toggleMusic()" x-bind:aria-pressed="musicPlaying" aria-label="Musik">
                <x-themes.wedding.icon name="music" />
            </button>
        @endif

        @if ($wedding->photobooth->enabled)
            <button type="button" x-on:click="stopAutoScroll(); $dispatch('open-photobooth')" aria-label="Photobooth">
                <x-themes.wedding.icon name="camera" />
            </button>
        @endif
    </div>
</div>
