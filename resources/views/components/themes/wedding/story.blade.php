@props(['stories', 'title' => 'Kisah kami'])

@if ($stories !== [])
    <x-themes.wedding.section id="story" :$title class="wt-story">
        <ol class="wt-story__list">
            @foreach ($stories as $story)
                <li class="wt-story__chapter" wire:key="story-{{ $loop->index }}">
                    @if ($story->photoUrl)
                        <img class="wt-photo" src="{{ $story->photoUrl }}" alt="{{ $story->title }}" loading="lazy" decoding="async">
                    @endif
                    <p class="wt-story__date">{{ $story->date }}</p>
                    <h3 class="wt-story__title">{{ $story->title }}</h3>
                    @if ($story->description !== '')
                        <p>{{ $story->description }}</p>
                    @endif
                </li>
            @endforeach
        </ol>
    </x-themes.wedding.section>
@endif
