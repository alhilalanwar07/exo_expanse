const SECOND = 1000;
const MINUTE = 60 * SECOND;
const HOUR = 60 * MINUTE;
const DAY = 24 * HOUR;

/** @param {number} timestamp Unix time in seconds */
export function countdown(timestamp) {
    const target = timestamp * SECOND;

    return {
        remaining: { days: 0, hours: 0, minutes: 0, seconds: 0 },

        startCountdown() {
            const update = () => {
                const left = Math.max(0, target - Date.now());

                this.remaining = {
                    days: Math.floor(left / DAY),
                    hours: Math.floor((left % DAY) / HOUR),
                    minutes: Math.floor((left % HOUR) / MINUTE),
                    seconds: Math.floor((left % MINUTE) / SECOND),
                };

                if (left === 0) clearInterval(timer);
            };

            const timer = setInterval(update, SECOND);
            update();
        },
    };
}
