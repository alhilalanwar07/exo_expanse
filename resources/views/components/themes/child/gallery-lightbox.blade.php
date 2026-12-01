@props(['photos'])

@php
    $items = collect($photos)->map(function ($photo) {
        if (is_object($photo) && isset($photo->url)) {
            return ['url' => $photo->url, 'caption' => $photo->caption ?? ''];
        }
        if (is_string($photo) && trim($photo) !== '') {
            return ['url' => str_starts_with($photo, 'http') ? $photo : img_url($photo), 'caption' => ''];
        }
        return null;
    })->filter()->values()->all();
@endphp

@if(count($items) > 0)
<div
    x-data="{
        items: @js($items),
        active: null,
        open(idx) { this.active = idx; },
        close() { this.active = null; },
        prev() { this.active = (this.active - 1 + this.items.length) % this.items.length; },
        next() { this.active = (this.active + 1) % this.items.length; }
    }"
    @keydown.escape.window="close()"
>
    <div class="grid grid-cols-2 gap-3">
        @foreach($items as $idx => $item)
            <button
                type="button"
                @click="open({{ $idx }})"
                class="group relative aspect-square rounded-2xl overflow-hidden border shadow-sm focus:outline-none"
                style="border-color: var(--theme-border);"
            >
                <img
                    src="{{ $item['url'] }}"
                    alt="{{ $item['caption'] ?: 'Galeri Foto' }}"
                    loading="lazy"
                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                >
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors"></div>
            </button>
        @endforeach
    </div>

    <!-- Lightbox Modal -->
    <div
        x-show="active !== null"
        x-transition.opacity
        x-cloak
        class="fixed inset-0 z-[220] bg-black/90 backdrop-blur-sm flex items-center justify-center p-4"
        @click.self="close()"
    >
        <button type="button" @click="close()" class="absolute top-5 right-5 w-10 h-10 rounded-full bg-white/15 text-white text-lg flex items-center justify-center hover:bg-white/25">✕</button>
        <button type="button" x-show="items.length > 1" @click="prev()" class="absolute left-3 w-10 h-10 rounded-full bg-white/15 text-white text-xl flex items-center justify-center hover:bg-white/25">‹</button>
        <div class="max-w-md w-full text-center">
            <template x-if="active !== null && items[active]">
                <img :src="items[active].url" :alt="items[active].caption || 'Galeri'" class="max-h-[78vh] w-auto mx-auto rounded-2xl shadow-2xl object-contain">
            </template>
            <p x-show="active !== null && items[active] && items[active].caption"
               x-text="active !== null && items[active] ? items[active].caption : ''"
               class="text-white/85 text-xs mt-3"></p>
        </div>
        <button type="button" x-show="items.length > 1" @click="next()" class="absolute right-3 w-10 h-10 rounded-full bg-white/15 text-white text-xl flex items-center justify-center hover:bg-white/25">›</button>
    </div>
</div>
@endif
