/**
 * Background music. Plays <audio x-ref="music"> unless the theme names another element;
 * without one every call is a no-op.
 */
export function music(findAudio = (page) => page.$refs.music) {
    let pausedByGuest = false;

    return {
        musicPlaying: false,

        watchMusic() {
            const audio = findAudio(this);
            if (!audio) return;

            audio.addEventListener('play', () => { this.musicPlaying = true; });
            audio.addEventListener('pause', () => { this.musicPlaying = false; });
        },

        playMusic() {
            const audio = findAudio(this);
            if (!audio) return;

            pausedByGuest = false;
            audio.preload = 'auto';
            audio.play().catch(() => this.playMusicOnNextTouch());
        },

        // iOS and some in-app browsers refuse the first play(); the next touch is allowed to start it.
        playMusicOnNextTouch() {
            const retry = () => {
                if (!pausedByGuest) findAudio(this).play().catch(() => {});
            };

            window.addEventListener('touchend', retry, { once: true, passive: true });
            window.addEventListener('click', retry, { once: true });
        },

        // Some phones pause the music when a video starts.
        resumeMusic() {
            if (!pausedByGuest && !this.musicPlaying) this.playMusic();
        },

        toggleMusic() {
            if (this.musicPlaying) {
                pausedByGuest = true;
                findAudio(this).pause();
            } else {
                this.playMusic();
            }
        },
    };
}
