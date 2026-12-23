{{--
    Flora Merah Marun: kertas perkamen, bunga di keempat sudut, dan foto berbingkai lengkung.
    Tampilannya ada di resources/css/themes/crimson-botanical.css.
--}}
<x-themes.wedding.invitation :$wedding :$guestName :$wishes :$totalWishesCount :$attendingGuestsCount>
    <x-slot:cover>
        @unless ($wedding->cover->photoUrl)
            <p class="cb-monogram" aria-hidden="true">{{ $wedding->couple->initials() }}</p>
        @endunless
    </x-slot:cover>

    <x-slot:hero>
        @if ($wedding->cover->photoUrl)
            <img class="cb-hero-photo" src="{{ $wedding->cover->photoUrl }}" alt="" decoding="async">
        @else
            <p class="cb-monogram" aria-hidden="true">{{ $wedding->couple->initials() }}</p>
        @endif
    </x-slot:hero>
</x-themes.wedding.invitation>
