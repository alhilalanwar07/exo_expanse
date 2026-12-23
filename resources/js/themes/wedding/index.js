import { photobooth } from './photobooth/index.js';
import { weddingTheme } from './theme.js';

// Module scripts run before Livewire starts Alpine, so this listener is always in time.
document.addEventListener('alpine:init', () => {
    window.Alpine.data('weddingTheme', weddingTheme);
    window.Alpine.data('weddingPhotobooth', photobooth);
});
