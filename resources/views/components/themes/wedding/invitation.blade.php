@props(['wedding', 'guestName', 'wishes', 'totalWishesCount', 'attendingGuestsCount'])

{{--
    One invitation. Every wedding theme shows these sections in this order; a theme differs in its
    stylesheet and its entry in config/wedding-themes.php. The "cover" and "hero" slots are for
    decoration that needs more elements than the four corners of the frame.
--}}
<x-themes.wedding.shell :$wedding :$guestName>
    <x-slot:cover-ornament>
        <x-themes.wedding.frame />
        {{ $cover ?? '' }}
    </x-slot:cover-ornament>

    <x-themes.wedding.hero :couple="$wedding->couple" :subtitle="$wedding->cover->subtitle" :date="$wedding->date"
        :hashtag="$wedding->hashtag" :deep="$wedding->theme->isDeep('hero')">
        <x-themes.wedding.frame />
        {{ $hero ?? '' }}
    </x-themes.wedding.hero>

    <x-themes.wedding.quote :quote="$wedding->quote" />
    <x-themes.wedding.couple :couple="$wedding->couple" :greeting="$wedding->theme->greeting()"
        :welcome="$wedding->welcomeMessage" :deep="$wedding->theme->isDeep('couple')" />
    <x-themes.wedding.countdown :countdown="$wedding->countdown" :deep="$wedding->theme->isDeep('countdown')" />
    <x-themes.wedding.events :events="$wedding->events" :akad-title="$wedding->theme->words('akad')" />
    <x-themes.wedding.gallery :gallery="$wedding->gallery" />
    <x-themes.wedding.story :stories="$wedding->stories" />
    <x-themes.wedding.gift :gift="$wedding->gift" :deep="$wedding->theme->isDeep('gift')" />
    <x-themes.wedding.rsvp :show="$wedding->showRsvp" :$wishes :total="$totalWishesCount" :attending="$attendingGuestsCount" />
    <x-themes.wedding.turut-mengundang :show="$wedding->showTurutMengundang" :couple="$wedding->couple"
        :text="$wedding->turutMengundang" />
    <x-themes.wedding.closing :names="$wedding->cover->title" :photo-url="$wedding->closingPhotoUrl"
        :farewell="$wedding->theme->words('farewell')" />
</x-themes.wedding.shell>
