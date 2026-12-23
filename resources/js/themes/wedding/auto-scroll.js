const PIXELS_PER_SECOND = 70;
const MAX_SPEED = 3;
const CONTROLS = '[data-keeps-scrolling]';

export const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Hands-free reading: scrolls at a steady pace until the guest touches the page
 * or reaches the end, and keeps the screen awake meanwhile.
 *
 * @param {string} controls Selector of the buttons that may be touched without stopping it
 */
export function autoScroll(controls = CONTROLS) {
    let frame = null;
    let startTimer = null;
    let wakeLock = null;

    const keepAwake = async () => {
        wakeLock = await navigator.wakeLock?.request('screen').catch(() => null) ?? null;
    };

    const allowSleep = () => {
        wakeLock?.release().catch(() => {});
        wakeLock = null;
    };

    return {
        autoScrolling: false,
        scrollSpeed: 1,
        scrollProgress: 0,

        watchScrolling() {
            const measure = () => {
                const distance = document.documentElement.scrollHeight - window.innerHeight;
                this.scrollProgress = distance > 0 ? Math.min(100, Math.round((window.scrollY / distance) * 100)) : 0;
            };

            const stopForGuest = (event) => {
                clearTimeout(startTimer);
                if (!event.target.closest?.(controls)) this.stopAutoScroll();
            };

            window.addEventListener('scroll', measure, { passive: true });
            ['wheel', 'touchstart', 'keydown'].forEach((type) => {
                window.addEventListener(type, stopForGuest, { passive: true });
            });
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible' && this.autoScrolling) keepAwake();
            });
            measure();
        },

        startAutoScrollAfter(delay) {
            if (prefersReducedMotion()) return;

            startTimer = setTimeout(() => this.startAutoScroll(), delay);
        },

        startAutoScroll() {
            clearTimeout(startTimer);
            cancelAnimationFrame(frame);
            this.autoScrolling = true;
            keepAwake();

            // Browsers round scroll positions, so the exact one is tracked here.
            let position = window.scrollY;
            let previous = null;

            const step = (now) => {
                if (!this.autoScrolling) return;

                position += ((now - (previous ?? now)) / 1000) * PIXELS_PER_SECOND * this.scrollSpeed;
                previous = now;
                window.scrollTo({ top: position, behavior: 'instant' });

                if (window.innerHeight + position >= document.documentElement.scrollHeight) {
                    this.stopAutoScroll();
                    return;
                }

                frame = requestAnimationFrame(step);
            };

            frame = requestAnimationFrame(step);
        },

        stopAutoScroll() {
            clearTimeout(startTimer);
            cancelAnimationFrame(frame);
            this.autoScrolling = false;
            allowSleep();
        },

        toggleAutoScroll() {
            if (this.autoScrolling) {
                this.stopAutoScroll();
            } else {
                this.startAutoScroll();
            }
        },

        nextScrollSpeed() {
            this.scrollSpeed = (this.scrollSpeed % MAX_SPEED) + 1;
        },
    };
}
