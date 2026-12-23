import { autoScroll, prefersReducedMotion } from '../auto-scroll.js';
import { clipboard } from '../clipboard.js';
import { countdown } from '../countdown.js';
import { music } from '../music.js';
import { revealAll, revealOnSight } from './entrances.js';
import { keepNamesOnOneLine } from './fit-names.js';
import { warmUp, watchFilm } from './film.js';
import { playLotties } from './lottie.js';
import { followTimeline } from './timeline.js';

const LOCK_CLASS = 'stop-scrolling';
const CONTROLS = '.zipill-panel, .haven-bottom-dock, .bugis-bottom-dock';
const COVER_DELAY = 200;
const NAMES_GRACE = 0.5;

const seconds = (value) => value * 1000;

/**
 * State of a 3D invitation: the features every wedding theme shares, plus the film that
 * plays once it is opened. Property names are the ones the two Elementor views bind to.
 *
 * @param {number} timestamp Unix time of the countdown, in seconds
 * @param {{namesAt: number, filmEnds: number, lottieSpeed?: number}} film
 */
export function motionTheme(timestamp, { namesAt, filmEnds, lottieSpeed = 1 }) {
    let hasScrolledOnce = false;

    return {
        ...countdown(timestamp),
        ...music(() => document.getElementById('song')),
        ...autoScroll(CONTROLS),
        ...clipboard(),

        isOpened: false,
        coverBtnVisible: false,
        heroTextVisible: false,
        menuCollapsed: true,
        lightboxOpen: false,
        lightboxImg: '',

        get days() { return this.remaining.days; },
        get hours() { return this.remaining.hours; },
        get minutes() { return this.remaining.minutes; },
        get seconds() { return this.remaining.seconds; },
        get isPlaying() { return this.musicPlaying; },

        init() {
            document.body.classList.add(LOCK_CLASS);
            this.startCountdown();
            this.watchMusic();
            this.watchScrolling();
            keepNamesOnOneLine(this.$root);
            revealOnSight(this.$root);
            followTimeline(this.$root);
            playLotties(this.$root, lottieSpeed);
            warmUp();
            watchFilm(this.$root, {
                isOpened: () => this.isOpened,
                onTime: (time, duration) => {
                    if (time >= namesAt) this.revealHeroText();
                    if (time >= duration - 0.35) this.scrollOnce();
                },
            });

            setTimeout(() => {
                this.coverBtnVisible = true;
                revealAll(document.getElementById('cover'));
            }, COVER_DELAY);
        },

        openInvitation() {
            if (this.isOpened) return;

            this.isOpened = true;
            document.body.classList.remove(LOCK_CLASS);
            this.playMusic();
            this.playFilm();
            this.scrollTo('.motionSection', 'instant');

            // In case the film cannot play.
            setTimeout(() => this.revealHeroText(), seconds(namesAt + NAMES_GRACE));
            setTimeout(() => this.scrollOnce(), seconds(filmEnds));
        },

        playFilm() {
            const film = document.getElementById('heroVideo');
            if (!film) return;

            film.muted = true;
            film.preload = 'auto';
            film.currentTime = 0;
            film.play().then(() => this.resumeMusic(), () => {});
        },

        revealHeroText() {
            if (this.heroTextVisible) return;

            this.heroTextVisible = true;
            this.$nextTick(() => revealAll(this.$root.querySelector('.motionText')));
        },

        /** The page starts scrolling by itself once, after the film. */
        scrollOnce() {
            if (!this.isOpened || hasScrolledOnce) return;

            hasScrolledOnce = true;
            if (this.autoScrolling || prefersReducedMotion()) return;

            this.startAutoScroll();
            this.notify('Auto scroll aktif');
        },

        cycleScrollSpeed() {
            this.nextScrollSpeed();
        },

        scrollTo(selector, behavior = 'smooth') {
            document.querySelector(selector)?.scrollIntoView({ behavior, block: 'start' });
        },

        toggleMenu() {
            this.menuCollapsed = !this.menuCollapsed;
        },

        openLightbox(url) {
            this.lightboxImg = url;
            this.lightboxOpen = true;
        },

        copyToClipboard(text) {
            if (text) this.copy(text, `Berhasil disalin: ${text}`);
        },
    };
}
