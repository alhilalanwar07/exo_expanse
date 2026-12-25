@props(['cover', 'guestName', 'button'])

<div class="wt-cover" x-bind:inert="isOpen">
    <div class="wt-cover__board">
        {{ $slot }}

        <div class="wt-cover__content">
            <p class="wt-cover__subtitle">{{ $cover->subtitle }}</p>

            @if ($cover->photoUrl)
                <img class="wt-cover__photo" src="{{ $cover->photoUrl }}" alt="Foto {{ $cover->title }}"
                    fetchpriority="high" decoding="async">
            @endif

            <h2 class="wt-cover__names" data-one-line wire:ignore.self>{{ $cover->title }}</h2>

            <div class="wt-cover__guest">
                <p>Kepada Yth. Bapak/Ibu/Saudara/i</p>
                <p class="wt-cover__guest-name">{{ $guestName }}</p>
            </div>

            <button type="button" class="wt-button wt-button--solid" x-on:click="openInvitation()">
                <x-themes.wedding.icon name="book" />
                {{ $button }}
            </button>
        </div>
    </div>
</div>
