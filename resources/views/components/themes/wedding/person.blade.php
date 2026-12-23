@props(['person'])

<article {{ $attributes->class('wt-person') }}>
    @if ($person->photoUrl)
        <img class="wt-photo wt-person__photo" src="{{ $person->photoUrl }}" alt="Foto {{ $person->fullName }}"
            loading="lazy" decoding="async">
    @endif

    <h3 class="wt-person__name">{{ $person->fullName }}</h3>

    @if ($person->parents !== '')
        <p class="wt-person__parents">
            {{ $person->lineage() }}<br>
            {{ $person->parents }}
        </p>
    @endif

    @if ($person->instagram !== '')
        <a class="wt-link" href="https://www.instagram.com/{{ $person->instagram }}" target="_blank" rel="noopener noreferrer">
            <x-themes.wedding.icon name="instagram" />
            {{ '@'.$person->instagram }}
        </a>
    @endif
</article>
