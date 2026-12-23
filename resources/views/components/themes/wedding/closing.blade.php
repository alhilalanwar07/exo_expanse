@props(['names', 'photoUrl' => null])

<x-themes.wedding.section class="wt-closing">
    @if ($photoUrl)
        <img class="wt-photo" src="{{ $photoUrl }}" alt="Foto {{ $names }}" loading="lazy" decoding="async">
    @endif

    <p>Menjadi kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir pada hari bahagia ini. Terima kasih atas segala doa, ucapan, dan perhatian yang diberikan.</p>
    {{ $slot }}
    <p class="wt-closing__names" data-one-line wire:ignore.self>{{ $names }}</p>
</x-themes.wedding.section>
