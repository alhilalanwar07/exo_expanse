const RESIZE_PAUSE = 150;
const SMALLEST_SHARE = 0.45;
const SMALLEST_SIZE = 10;

const innerWidth = (element) => {
    const { paddingLeft, paddingRight } = getComputedStyle(element);

    return element.clientWidth - parseFloat(paddingLeft) - parseFloat(paddingRight);
};

/** Width of the text itself, with the scale of a running entrance animation taken out. */
const textWidth = (element) => {
    const range = document.createRange();
    range.selectNodeContents(element);
    const scale = element.offsetWidth ? element.getBoundingClientRect().width / element.offsetWidth : 1;

    return range.getBoundingClientRect().width / (scale || 1);
};

const fit = (name) => {
    name.style.removeProperty('font-size');

    const box = name.parentElement;
    if (box.clientWidth === 0) return;

    const { fontSize, paddingLeft, paddingRight } = getComputedStyle(name);
    const available = innerWidth(box) - parseFloat(paddingLeft) - parseFloat(paddingRight);
    const smallest = Math.max(SMALLEST_SIZE, parseFloat(fontSize) * SMALLEST_SHARE);

    // The view's own sizes are !important, so this one has to be as well.
    for (let size = parseFloat(fontSize); textWidth(name) > available + 0.5 && size > smallest;) {
        size -= 1;
        name.style.setProperty('font-size', `${size}px`, 'important');
    }
};

/** Shrinks the couple's names until each fits on one line. */
export function keepNamesOnOneLine(root) {
    const names = [...root.querySelectorAll('.haven-one-line')];
    if (names.length === 0) return;

    const fitAll = () => names.forEach(fit);
    let timer = null;

    fitAll();
    document.fonts?.ready.then(fitAll);
    window.addEventListener('resize', () => {
        clearTimeout(timer);
        timer = setTimeout(fitAll, RESIZE_PAUSE);
    });
}
