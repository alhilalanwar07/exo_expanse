@props(['couple', 'subtitle', 'date' => null, 'hashtag' => null, 'deep' => false, 'next' => 'quote'])

<section id="hero" {{ $attributes->class(['wt-hero', 'wt-section--deep' => $deep]) }}>
    {{ $slot }}

    <div class="wt-hero__content">
        <p class="wt-hero__subtitle">{{ $subtitle }}</p>

        <h1 class="wt-hero__names">
            <span data-one-line wire:ignore.self>{{ $couple->first()->nickname }}</span>
            <span class="wt-hero__and">&amp;</span>
            <span data-one-line wire:ignore.self>{{ $couple->second()->nickname }}</span>
        </h1>

        @if ($date)
            <p class="wt-hero__date">{{ $date->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
        @endif

        @if ($hashtag)
            <p class="wt-hero__hashtag">{{ $hashtag }}</p>
        @endif
    </div>

    <button type="button" class="wt-hero__next" x-on:click="goTo('{{ $next }}')" aria-label="Lanjut ke halaman berikutnya">
        <x-themes.wedding.icon name="chevron-down" />
    </button>
</section>
