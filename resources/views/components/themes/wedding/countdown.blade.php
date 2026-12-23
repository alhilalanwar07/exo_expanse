@props(['countdown', 'title' => 'Menghitung hari', 'deep' => false])

@if ($countdown->isVisible())
    <x-themes.wedding.section id="countdown" :$title :$deep class="wt-countdown">
        <dl class="wt-countdown__units">
            @foreach (['days' => 'Hari', 'hours' => 'Jam', 'minutes' => 'Menit', 'seconds' => 'Detik'] as $unit => $label)
                <div>
                    <dt>{{ $label }}</dt>
                    <dd x-text="remaining.{{ $unit }}">0</dd>
                </div>
            @endforeach
        </dl>

        <a class="wt-button" href="{{ $countdown->calendarUrl }}" target="_blank" rel="nofollow noopener noreferrer">
            <x-themes.wedding.icon name="calendar" />
            Simpan ke kalender
        </a>
    </x-themes.wedding.section>
@endif
