@props(['show', 'couple', 'text' => null])

@if ($show && ($text !== null || $couple->withParents() !== []))
    <x-themes.wedding.section title="Turut mengundang" class="wt-inviters">
        @if ($text !== null)
            <p>{!! nl2br(e($text)) !!}</p>
        @else
            @foreach ($couple->withParents() as $person)
                <p>
                    Keluarga besar {{ $person->isBride ? 'mempelai wanita' : 'mempelai pria' }}<br>
                    <strong>{{ $person->parents }}</strong>
                </p>
            @endforeach
        @endif
    </x-themes.wedding.section>
@endif
