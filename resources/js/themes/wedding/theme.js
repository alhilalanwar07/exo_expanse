import { autoScroll } from './auto-scroll.js';
import { clipboard } from './clipboard.js';
import { countdown } from './countdown.js';
import { keepOnOneLine } from './fit-text.js';
import { lightbox } from './lightbox.js';
import { music } from './music.js';

const LOCK_CLASS = 'wt-locked';
const AUTO_SCROLL_DELAY = 4500;

/**
 * State of one invitation page. Each feature lives in its own module;
 * this file only decides when they start.
 */
export function weddingTheme({ countdownTo }) {
    return {
        ...countdown(countdownTo),
        ...music(),
        ...autoScroll(),
        ...clipboard(),
        ...lightbox(),

        isOpen: false,
        menuOpen: false,

        init() {
            document.documentElement.classList.add(LOCK_CLASS);
            keepOnOneLine(this.$root);
            this.startCountdown();
            this.watchMusic();
            this.watchScrolling();
        },

        openInvitation() {
            if (this.isOpen) return;

            this.isOpen = true;
            document.documentElement.classList.remove(LOCK_CLASS);
            window.scrollTo({ top: 0, behavior: 'instant' });
            this.playMusic();
            this.startAutoScrollAfter(AUTO_SCROLL_DELAY);
        },

        goTo(id) {
            this.stopAutoScroll();
            this.menuOpen = false;
            document.getElementById(id)?.scrollIntoView({ block: 'start' });
        },
    };
}
