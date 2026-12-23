@props(['gallery', 'title' => 'Galeri'])

@if ($gallery->isVisible())
    <x-themes.wedding.section id="gallery" :$title class="wt-gallery">
        @if ($gallery->youtubeUrl)
            <iframe class="wt-gallery__video" src="{{ $gallery->youtubeUrl }}" title="Video pernikahan" loading="lazy"
                allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen wire:ignore></iframe>
        @endif

        @if ($gallery->photos !== [])
            <div class="wt-gallery__grid">
                @foreach ($gallery->photos as $photo)
                    <a href="{{ $photo->url }}" data-gallery-photo wire:key="photo-{{ $loop->index }}"
                        x-on:click.prevent="openLightbox({{ $loop->index }})"
                        @class(['is-wide' => $photo->isWide()])
                        @if ($photo->isWide()) style="aspect-ratio: {{ $photo->displayRatio() }}" @endif>
                        <img src="{{ $photo->url }}" alt="Foto galeri {{ $loop->iteration }}" loading="lazy" decoding="async">
                    </a>
                @endforeach
            </div>
        @endif
    </x-themes.wedding.section>
@endif
