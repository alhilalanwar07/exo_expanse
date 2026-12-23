const SMALLEST_SHARE = 0.5;
const WRAPPED_SHARE = 0.65;
const SWASH_ROOM = 0.96;
const RESIZE_PAUSE = 150;

const wrap = (element, size) => {
    element.style.whiteSpace = 'normal';
    element.style.overflowWrap = 'normal';
    element.style.fontSize = `${size}px`;

    // The longest word still has to fit, or it would be broken in the middle
    const share = element.clientWidth / element.scrollWidth;
    if (share < 1) element.style.fontSize = `${size * share * SWASH_ROOM}px`;
};

const fit = (element) => {
    ['font-size', 'white-space', 'overflow-wrap'].forEach((property) => element.style.removeProperty(property));

    const available = element.clientWidth;
    if (available === 0 || element.scrollWidth <= available) return;

    // Text width grows in step with its size, so one division is enough
    const size = parseFloat(getComputedStyle(element).fontSize);
    const share = (available / element.scrollWidth) * SWASH_ROOM;
    const canWrap = element.textContent.trim().includes(' ');

    if (share < SMALLEST_SHARE && canWrap) {
        wrap(element, size * WRAPPED_SHARE);
    } else {
        element.style.fontSize = `${size * share}px`;
    }
};

/** Shrinks names marked with data-one-line until they fit; very long ones wrap instead. */
export function keepOnOneLine(root) {
    const names = [...root.querySelectorAll('[data-one-line]')];
    const fitAll = () => names.forEach(fit);
    let timer = null;

    fitAll();
    // Not fonts.ready: on a slow connection it settles before the script font is even requested
    document.fonts?.addEventListener('loadingdone', fitAll);
    window.addEventListener('resize', () => {
        clearTimeout(timer);
        timer = setTimeout(fitAll, RESIZE_PAUSE);
    });
}
