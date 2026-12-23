const SMALLEST_SHARE = 0.5;
const WRAPPED_SHARE = 0.65;
const RESIZE_PAUSE = 150;

const fit = (element) => {
    element.style.removeProperty('font-size');
    element.style.removeProperty('white-space');

    const available = element.clientWidth;
    if (available === 0 || element.scrollWidth <= available) return;

    // Text width grows in step with its size, so one division is enough; 0.96 leaves room for swashes.
    const size = parseFloat(getComputedStyle(element).fontSize);
    const share = (available / element.scrollWidth) * 0.96;
    const canWrap = element.textContent.trim().includes(' ');

    if (share < SMALLEST_SHARE && canWrap) {
        element.style.whiteSpace = 'normal';
        element.style.fontSize = `${size * WRAPPED_SHARE}px`;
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
    document.fonts?.ready.then(fitAll);
    window.addEventListener('resize', () => {
        clearTimeout(timer);
        timer = setTimeout(fitAll, RESIZE_PAUSE);
    });
}
