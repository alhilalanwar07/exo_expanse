@props(['couple', 'welcome', 'greeting' => null, 'deep' => false])

<x-themes.wedding.section id="couple" :$deep class="wt-couple">
    <div class="wt-couple__welcome">
        @if ($greeting)
            <p class="wt-couple__greeting">{{ $greeting }}</p>
        @endif
        <p>{{ $welcome }}</p>
    </div>

    <x-themes.wedding.person :person="$couple->first()" />
    <p class="wt-couple__and" aria-hidden="true">&amp;</p>
    <x-themes.wedding.person :person="$couple->second()" />
</x-themes.wedding.section>
