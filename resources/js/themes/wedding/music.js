/**
 * Background music. Needs <audio x-ref="music"> on the page; without one every call is a no-op.
 */
export function music() {
    let pausedByGuest = false;

    return {
        musicPlaying: false,

        watchMusic() {
            const audio = this.$refs.music;
            if (!audio) return;

            audio.addEventListener('play', () => { this.musicPlaying = true; });
            audio.addEventListener('pause', () => { this.musicPlaying = false; });
        },

        playMusic() {
            const audio = this.$refs.music;
            if (!audio) return;

            pausedByGuest = false;
            audio.preload = 'auto';
            audio.play().catch(() => this.playMusicOnNextTouch());
        },

        // iOS and some in-app browsers refuse the first play(); the next touch is allowed to start it.
        playMusicOnNextTouch() {
            const retry = () => {
                if (!pausedByGuest) this.$refs.music.play().catch(() => {});
            };

            window.addEventListener('touchend', retry, { once: true, passive: true });
            window.addEventListener('click', retry, { once: true });
        },

        toggleMusic() {
            if (this.musicPlaying) {
                pausedByGuest = true;
                this.$refs.music.pause();
            } else {
                this.playMusic();
            }
        },
    };
}
