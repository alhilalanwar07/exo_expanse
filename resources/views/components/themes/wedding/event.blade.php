@props(['title', 'event'])

<article {{ $attributes->class('wt-card wt-event') }}>
    <h3 class="wt-card__title">{{ $title }}</h3>

    @if ($event->date)
        <p class="wt-event__date">
            <span>{{ $event->dayName() }}</span>
            <span class="wt-event__day">{{ $event->date->day }}</span>
            <span>{{ $event->monthYear() }}</span>
        </p>
    @endif

    <p class="wt-event__time">{{ $event->time }}</p>

    <div class="wt-event__place">
        @if ($event->venue)
            <p class="wt-event__venue">{{ $event->venue }}</p>
        @endif
        <p>{{ $event->address ?: ($event->venue ? '' : 'Lokasi akan diinformasikan lebih lanjut.') }}</p>
    </div>

    @if ($event->mapsUrl)
        <a class="wt-button" href="{{ $event->mapsUrl }}" target="_blank" rel="noopener noreferrer">
            <x-themes.wedding.icon name="map-pin" />
            Buka peta
        </a>
    @endif
</article>
