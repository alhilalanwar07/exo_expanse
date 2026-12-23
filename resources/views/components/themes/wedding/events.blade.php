@props(['events', 'akadTitle' => null])

<x-themes.wedding.section id="events" title="Waktu dan tempat" class="wt-events">
    @if ($events->akad)
        <x-themes.wedding.event :title="$akadTitle ?? 'Akad nikah'" :event="$events->akad" />
    @endif

    @if ($events->resepsi)
        <x-themes.wedding.event title="Resepsi" :event="$events->resepsi" />
    @endif

    @if ($events->unduhMantu)
        <x-themes.wedding.event title="Unduh mantu" :event="$events->unduhMantu" />
    @endif

    @if ($events->streamingUrl)
        <article class="wt-card">
            <h3 class="wt-card__title">Siaran langsung</h3>
            <p>Tidak bisa hadir langsung? Saksikan pernikahan kami secara virtual lewat siaran langsung.</p>
            <a class="wt-button" href="{{ $events->streamingUrl }}" target="_blank" rel="noopener noreferrer">
                <x-themes.wedding.icon name="play" />
                Tonton siaran
            </a>
        </article>
    @endif
</x-themes.wedding.section>
