import { photobooth } from '../photobooth/index.js';
import { havenPhotobooth } from './haven-photobooth.js';
import { motionTheme } from './theme.js';

// Seconds of the opening film: when the couple's names appear, and when it is over.
const BUGIS = { namesAt: 9.2, filmEnds: 20.5 };
const SILENT_HAVEN = { namesAt: 14, filmEnds: 21.5, lottieSpeed: 0.7 };

document.addEventListener('alpine:init', () => {
    window.Alpine.data('bugisTheme', (timestamp) => motionTheme(timestamp, BUGIS));
    window.Alpine.data('silentHavenTheme', (timestamp) => motionTheme(timestamp, SILENT_HAVEN));
    window.Alpine.data('weddingPhotobooth', photobooth);
    window.Alpine.data('havenPhotobooth', havenPhotobooth);
});
