@props(['wedding', 'guestName'])

@if ($wedding->theme->fontsUrl())
    @push('fonts')
        <link href="{{ $wedding->theme->fontsUrl() }}" rel="stylesheet">
    @endpush
@endif

@push('styles')
    @vite(['resources/css/themes/'.$wedding->theme->slug.'.css', 'resources/js/themes/wedding/index.js'])
    @if ($wedding->theme->customCss())
        <style>{!! $wedding->theme->customCss() !!}</style>
    @endif
@endpush

<div {{ $attributes->class(['wt', 'wt--photo-bg' => $wedding->appearance->backgroundUrl !== null]) }}
    style="{{ $wedding->cssVariables() }}"
    x-data="weddingTheme(@js(['countdownTo' => $wedding->countdown->timestamp]))"
    x-bind:class="{ 'is-open': isOpen }">

    @if ($wedding->music)
        <audio x-ref="music" loop preload="none" playsinline wire:ignore>
            <source src="{{ $wedding->music->url }}" type="{{ $wedding->music->mimeType }}">
        </audio>
    @endif

    <x-themes.wedding.sidebar :cover="$wedding->cover" :date="$wedding->date"
        :photo-url="$wedding->closingPhotoUrl ?? $wedding->cover->photoUrl" />

    <x-themes.wedding.cover :cover="$wedding->cover" :guest-name="$guestName"
        :button="$wedding->theme->words('open') ?? 'Buka Undangan'">
        {{ $coverOrnament ?? '' }}
    </x-themes.wedding.cover>

    <main class="wt-page" x-bind:inert="!isOpen">
        {{ $slot }}
        <x-themes.wedding.footer :dark-logo="$wedding->theme->hasPaleDeepSections()" />
    </main>

    <x-themes.wedding.controls :$wedding />
    <x-themes.wedding.lightbox />

    @if ($wedding->photobooth->enabled)
        <x-themes.wedding.photobooth :$wedding />
    @endif

    <x-themes.wedding.toast />
</div>
