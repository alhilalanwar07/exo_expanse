{{-- Tema buatan admin di Theme Builder. Tampilannya ada di resources/css/themes/generic.css. --}}
<x-themes.wedding.invitation :$wedding :$guestName :$wishes :$totalWishesCount :$attendingGuestsCount>
    <x-slot:cover>
        <x-themes.wedding.frame-images :images="$wedding->theme->frameImages()" />
    </x-slot:cover>
    <x-slot:hero>
        <x-themes.wedding.frame-images :images="$wedding->theme->frameImages()" />
    </x-slot:hero>
</x-themes.wedding.invitation>
