const film = () => document.getElementById('heroVideo');

/** Fetches the size and length of the film and the song once the page itself has loaded. */
export function warmUp() {
    const fetchMetadata = () => {
        [film(), document.getElementById('song')].forEach((media) => {
            if (media?.preload === 'none') media.preload = 'metadata';
        });
    };

    if (document.readyState === 'complete') {
        fetchMetadata();
    } else {
        window.addEventListener('load', fetchMetadata, { once: true });
    }
}

/** Reports the film's progress, and replays it when the guest scrolls back to the top. */
export function watchFilm(root, { isOpened, onTime }) {
    const video = film();
    const section = root.querySelector('.motionSection');
    if (!video || !section) return;

    let hasLeft = false;

    video.addEventListener('timeupdate', () => onTime(video.currentTime, video.duration || Infinity));
    video.addEventListener('ended', () => onTime(Infinity, 0));

    new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) {
            hasLeft = true;
            video.pause();
        } else if (hasLeft && isOpened()) {
            hasLeft = false;
            video.currentTime = 0;
            video.play().catch(() => {});
        }
    }, { threshold: 0.25 }).observe(section);
}
