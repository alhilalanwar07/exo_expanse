@props(['cover', 'photoUrl' => null, 'date' => null])

{{-- Large screens only: the couple's photo beside the invitation. --}}
<aside class="wt-side" aria-hidden="true">
    @if ($photoUrl)
        <img class="wt-side__photo" src="{{ $photoUrl }}" alt="" loading="lazy" decoding="async">
    @endif
    <div class="wt-side__text">
        <p>{{ $cover->subtitle }}</p>
        <p class="wt-side__names">{{ $cover->title }}</p>
        @if ($date)
            <p>{{ $date->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
        @endif
    </div>
</aside>
