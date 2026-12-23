/** Lights up the love story chapter by chapter and draws the line between them. */
export function followTimeline(root) {
    const chapters = [...root.querySelectorAll('#story .jet-timeline-item')];
    const line = root.querySelector('#story .jet-timeline__line-progress');

    const observer = new IntersectionObserver((entries) => {
        entries.filter((entry) => entry.isIntersecting).forEach(({ target }) => {
            target.classList.add('is--show', 'is--active');
        });

        const reached = chapters.filter((chapter) => chapter.classList.contains('is--active')).length;
        if (line && reached > 0) line.style.height = `${Math.round((reached / chapters.length) * 100)}%`;
    }, { threshold: 0.18 });

    chapters.forEach((chapter) => observer.observe(chapter));
}
