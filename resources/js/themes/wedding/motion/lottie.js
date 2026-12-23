/** Needs lottie.min.js, which the view loads before this module. */
export function playLotties(root, speed) {
    root.querySelectorAll('.elementor-widget-lottie').forEach((widget) => {
        const container = widget.querySelector('.e-lottie__animation');
        const path = widget.dataset.lottieUrl;
        if (!container || !path) return;

        window.lottie?.loadAnimation({ container, path, renderer: 'svg', loop: true, autoplay: true }).setSpeed(speed);
    });
}
