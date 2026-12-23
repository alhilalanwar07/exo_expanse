@props(['quote'])

<x-themes.wedding.section id="quote" :title="$quote->title" class="wt-quote">
    @if ($quote->photoUrl)
        <img class="wt-photo" src="{{ $quote->photoUrl }}" alt="" loading="lazy" decoding="async">
    @endif

    <blockquote class="wt-quote__verse">
        <p>{!! nl2br(e($quote->verse)) !!}</p>
        @if ($quote->reference !== '')
            <cite>{{ $quote->reference }}</cite>
        @endif
    </blockquote>
</x-themes.wedding.section>
