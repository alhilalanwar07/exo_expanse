@props(['wedding', 'guestName', 'wishes', 'totalWishesCount', 'attendingGuestsCount'])

{{--
    One invitation. Every wedding theme shows these sections in this order; a theme differs in its
    stylesheet and its entry in config/wedding-themes.php. The "cover" and "hero" slots are for
    decoration that needs more elements than the four corners of the frame.
--}}
@php($theme = $wedding->theme)

<x-themes.wedding.shell :$wedding :$guestName>
    <x-slot:cover-ornament>
        <x-themes.wedding.frame />
        {{ $cover ?? '' }}
    </x-slot:cover-ornament>

    <x-themes.wedding.hero :couple="$wedding->couple" :subtitle="$wedding->cover->subtitle" :date="$wedding->date"
        :hashtag="$wedding->hashtag" :deep="$theme->isDeep('hero')" :next="$theme->hides('quote') ? 'couple' : 'quote'">
        <x-themes.wedding.frame />
        {{ $hero ?? '' }}
    </x-themes.wedding.hero>

    @unless ($theme->hides('quote'))
        <x-themes.wedding.quote :quote="$wedding->quote" />
    @endunless
    <x-themes.wedding.couple :couple="$wedding->couple" :greeting="$theme->greeting()"
        :welcome="$wedding->welcomeMessage" :deep="$theme->isDeep('couple')" />
    @unless ($theme->hides('countdown'))
        <x-themes.wedding.countdown :countdown="$wedding->countdown" :deep="$theme->isDeep('countdown')" />
    @endunless
    <x-themes.wedding.events :events="$wedding->events" :akad-title="$theme->words('akad')" />
    @unless ($theme->hides('gallery'))
        <x-themes.wedding.gallery :gallery="$wedding->gallery" />
    @endunless
    @unless ($theme->hides('story'))
        <x-themes.wedding.story :stories="$wedding->stories" />
    @endunless
    @unless ($theme->hides('gift'))
        <x-themes.wedding.gift :gift="$wedding->gift" :deep="$theme->isDeep('gift')" />
    @endunless
    @unless ($theme->hides('rsvp'))
        <x-themes.wedding.rsvp :show="$wedding->showRsvp" :$wishes :total="$totalWishesCount" :attending="$attendingGuestsCount" />
    @endunless
    <x-themes.wedding.turut-mengundang :show="$wedding->showTurutMengundang" :couple="$wedding->couple"
        :text="$wedding->turutMengundang" />
    <x-themes.wedding.closing :names="$wedding->cover->title" :photo-url="$wedding->closingPhotoUrl"
        :farewell="$theme->words('farewell')" />
</x-themes.wedding.shell>
