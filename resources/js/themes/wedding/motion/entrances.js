const HIDDEN = 'elementor-invisible';
const PHONE = '(max-width: 767px)';

const settingsOf = (element) => {
    try {
        return JSON.parse(element.dataset.settings ?? '{}');
    } catch {
        return {};
    }
};

function reveal(element) {
    const { _animation: wide, _animation_mobile: narrow, _animation_delay: delay } = settingsOf(element);
    const animation = (window.matchMedia(PHONE).matches ? narrow || wide : wide || narrow) || 'fadeInUp';

    setTimeout(() => {
        element.classList.remove(HIDDEN);
        if (animation !== 'none') element.classList.add('animated', animation);
    }, Number(delay) || 0);
}

/** Plays the entrance of every hidden Elementor widget inside an element. */
export function revealAll(container) {
    container?.querySelectorAll(`.${HIDDEN}`).forEach(reveal);
}

/** Plays entrances as they come into view. The cover and the names over the film have their own cue. */
export function revealOnSight(root) {
    const observer = new IntersectionObserver((entries) => {
        entries.filter((entry) => entry.isIntersecting).forEach(({ target }) => {
            observer.unobserve(target);
            reveal(target);
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });

    root.querySelectorAll(`.${HIDDEN}`).forEach((element) => {
        if (!element.closest('.motionText, #cover')) observer.observe(element);
    });
}
