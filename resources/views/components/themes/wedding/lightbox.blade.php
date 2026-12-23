<div class="wt-lightbox" role="dialog" aria-modal="true" aria-label="Galeri foto" wire:ignore x-cloak
    x-show="lightboxOpen" x-transition.opacity x-trap.noscroll="lightboxOpen"
    x-on:keydown.escape.window="lightboxOpen = false"
    x-on:keydown.left="showPhoto(lightboxIndex - 1)" x-on:keydown.right="showPhoto(lightboxIndex + 1)"
    x-on:touchstart.passive="startSwipe($event)" x-on:touchend.passive="endSwipe($event)"
    x-on:click.self="lightboxOpen = false">
    <img x-bind:src="lightboxUrl" x-bind:alt="`Foto ${lightboxIndex + 1} dari ${lightboxCount}`">

    <button type="button" class="wt-lightbox__close" x-on:click="lightboxOpen = false" aria-label="Tutup galeri">
        <x-themes.wedding.icon name="close" />
    </button>
    <button type="button" class="wt-lightbox__previous" x-show="lightboxCount > 1"
        x-on:click="showPhoto(lightboxIndex - 1)" aria-label="Foto sebelumnya">
        <x-themes.wedding.icon name="chevron-left" />
    </button>
    <button type="button" class="wt-lightbox__next" x-show="lightboxCount > 1"
        x-on:click="showPhoto(lightboxIndex + 1)" aria-label="Foto berikutnya">
        <x-themes.wedding.icon name="chevron-right" />
    </button>
    <p class="wt-lightbox__position" x-text="`${lightboxIndex + 1} / ${lightboxCount}`"></p>
</div>
