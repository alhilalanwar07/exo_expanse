{{-- Emas Kerajaan: buku bersampul kulit dengan cap emas. Tampilannya ada di resources/css/themes/royal-gold.css. --}}
<x-themes.wedding.shell :$wedding :$guestName>
    <x-slot:cover-ornament>
        <x-themes.wedding.frame />
    </x-slot:cover-ornament>

    <x-themes.wedding.hero :couple="$wedding->couple" :subtitle="$wedding->cover->subtitle" :date="$wedding->date"
        :hashtag="$wedding->hashtag">
        <x-themes.wedding.frame />
    </x-themes.wedding.hero>

    <x-themes.wedding.quote :quote="$wedding->quote" />

    <x-themes.wedding.couple :couple="$wedding->couple" :welcome="$wedding->welcomeMessage">
        <x-slot:greeting>
            <p class="wt-couple__greeting">Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
        </x-slot:greeting>
    </x-themes.wedding.couple>

    <x-themes.wedding.countdown :countdown="$wedding->countdown" />
    <x-themes.wedding.events :events="$wedding->events" />
    <x-themes.wedding.gallery :gallery="$wedding->gallery" />
    <x-themes.wedding.story :stories="$wedding->stories" />
    <x-themes.wedding.gift :gift="$wedding->gift" />
    <x-themes.wedding.rsvp :show="$wedding->showRsvp" :$wishes :total="$totalWishesCount" :attending="$attendingGuestsCount" />
    <x-themes.wedding.turut-mengundang :show="$wedding->showTurutMengundang" :couple="$wedding->couple"
        :text="$wedding->turutMengundang" />
    <x-themes.wedding.closing :names="$wedding->cover->title" :photo-url="$wedding->closingPhotoUrl" />
</x-themes.wedding.shell>
