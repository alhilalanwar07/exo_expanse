@props(['id' => null, 'title' => null, 'deep' => false])

<section @if ($id) id="{{ $id }}" @endif {{ $attributes->class(['wt-section', 'wt-section--deep' => $deep]) }}>
    <div class="wt-section__body">
        @if ($title)
            <h2 class="wt-title">{{ $title }}</h2>
        @endif

        {{ $slot }}
    </div>
</section>
