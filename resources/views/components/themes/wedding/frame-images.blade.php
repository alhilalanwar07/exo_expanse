@props(['images'])

{{-- Pictures an admin uploaded for the corners and sides, over the nearest positioned parent. --}}
@if ($images !== [])
    <div class="wt-frame-images" aria-hidden="true">
        @foreach ($images as $position => $url)
            <img class="is-{{ $position }}" src="{{ $url }}" alt="" decoding="async">
        @endforeach
    </div>
@endif
