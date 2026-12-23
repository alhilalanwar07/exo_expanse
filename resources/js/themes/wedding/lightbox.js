const SWIPE_DISTANCE = 40;

/** Full-screen gallery. Photos are the elements marked with data-gallery-photo. */
export function lightbox() {
    let photos = [];
    let swipeStart = 0;

    return {
        lightboxOpen: false,
        lightboxIndex: 0,
        lightboxUrl: '',
        lightboxCount: 0,

        openLightbox(index) {
            this.stopAutoScroll();
            photos = [...this.$root.querySelectorAll('[data-gallery-photo]')].map((link) => link.href);
            this.lightboxCount = photos.length;
            this.showPhoto(index);
            this.lightboxOpen = true;
        },

        showPhoto(index) {
            this.lightboxIndex = (index + photos.length) % photos.length;
            this.lightboxUrl = photos[this.lightboxIndex];
        },

        startSwipe(event) {
            swipeStart = event.changedTouches[0].clientX;
        },

        endSwipe(event) {
            const distance = event.changedTouches[0].clientX - swipeStart;
            if (Math.abs(distance) < SWIPE_DISTANCE) return;

            this.showPhoto(this.lightboxIndex + (distance < 0 ? 1 : -1));
        },
    };
}
