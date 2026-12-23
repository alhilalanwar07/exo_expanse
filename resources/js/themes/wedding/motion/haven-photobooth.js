import { drawCovering, HEIGHT, loadFonts, loadImage, WIDTH, writeFitted } from '../photobooth/frame.js';
import { photobooth } from '../photobooth/index.js';

const LOCK_CLASS = 'haven-pb-lock';
const INK = '#FFFDF8';
const LINE = 'rgba(243, 230, 196, 0.95)';
const SHADE = '22, 10, 8';
const PAPER = [251, 246, 238];

const FRAMES = [{ key: 'bunga', label: 'Bingkai Bunga' }, { key: 'klasik', label: 'Bingkai Klasik' }];

const channels = (hex) => [1, 3, 5].map((start) => parseInt(hex.slice(start, start + 2), 16));

const fontOf = (selector, fallback) => {
    const element = document.querySelector(selector);

    return element ? getComputedStyle(element).fontFamily : fallback;
};

/** Paints a sketched flower between the invitation's text color and paper, like the ornaments on the page. */
function tinted(image, color) {
    const canvas = document.createElement('canvas');
    canvas.width = image.naturalWidth;
    canvas.height = image.naturalHeight;

    const ctx = canvas.getContext('2d');
    ctx.drawImage(image, 0, 0);
    if (!color) return canvas;

    const ink = channels(color);
    const picture = ctx.getImageData(0, 0, canvas.width, canvas.height);
    const pixels = picture.data;

    for (let i = 0; i < pixels.length; i += 4) {
        const light = (0.299 * pixels[i] + 0.587 * pixels[i + 1] + 0.114 * pixels[i + 2]) / 255;

        ink.forEach((base, channel) => {
            pixels[i + channel] = light < 0.5
                ? base * (0.45 + 1.1 * light)
                : base + (PAPER[channel] - base) * ((light - 0.5) / 0.5);
        });
    }
    ctx.putImageData(picture, 0, 0);

    return canvas;
}

function drawSprig(ctx, flower, { x, y, angle, height }) {
    if (!flower) return;

    const width = (height * flower.width) / flower.height;
    ctx.save();
    ctx.translate(x, y);
    ctx.rotate((angle * Math.PI) / 180);
    ctx.drawImage(flower, -width / 2, -height, width, height);
    ctx.restore();
}

function createFlowerFrame({ subtitle, title, date, hashtag, tint, flowerA, flowerB, customFrame }) {
    let custom = null;
    let flowers = [null, null];
    let fonts = null;
    let loading = null;

    const load = async () => {
        fonts = {
            title: fontOf('.custom-font-cover .elementor-heading-title', '"Great Vibes", cursive'),
            text: fontOf('.elementor-element-3b6b22a0 .elementor-heading-title', '"Caudex", serif'),
        };

        const [first, second, own] = await Promise.all([
            loadImage(flowerA),
            loadImage(flowerB),
            customFrame ? loadImage(customFrame) : null,
            loadFonts([`120px ${fonts.title}`, title], [`56px ${fonts.text}`, subtitle + date]),
        ]);

        flowers = [first, second].map((flower) => flower && tinted(flower, tint));
        custom = own;
    };

    const drawBorder = (ctx) => {
        ctx.strokeStyle = LINE;
        [[44, 30, 3], [60, 20, 1.5]].forEach(([inset, radius, thickness]) => {
            ctx.lineWidth = thickness;
            ctx.beginPath();
            ctx.roundRect(inset, inset, WIDTH - inset * 2, HEIGHT - inset * 2, radius);
            ctx.stroke();
        });
    };

    const drawText = (ctx, top, hashtagAt) => {
        ctx.textAlign = 'center';
        ctx.fillStyle = INK;
        ctx.shadowColor = 'rgba(0, 0, 0, 0.55)';
        ctx.shadowBlur = 18;
        writeFitted(ctx, subtitle, fonts.text, top, { size: 54, smallest: 34, width: 860 });
        writeFitted(ctx, title, fonts.title, top + 165, { size: 150, smallest: 64, width: 880 });
        if (date) writeFitted(ctx, date, fonts.text, top + 275, { size: 58, smallest: 34, width: 760 });
        if (hashtag) writeFitted(ctx, hashtag, fonts.text, hashtagAt, { size: 44, smallest: 28, width: 700 });
        ctx.shadowBlur = 0;
    };

    const drawFrame = (ctx, hasFlowers) => {
        const [from, to] = hasFlowers ? [0, HEIGHT * 0.48] : [HEIGHT, HEIGHT * 0.55];
        const shade = ctx.createLinearGradient(0, from, 0, to);
        shade.addColorStop(0, `rgba(${SHADE}, 0.55)`);
        shade.addColorStop(1, `rgba(${SHADE}, 0)`);
        ctx.fillStyle = shade;
        ctx.fillRect(0, 0, WIDTH, HEIGHT);
        drawBorder(ctx);

        if (!hasFlowers) {
            drawText(ctx, HEIGHT - 480, HEIGHT - 115);
            return;
        }

        const [small, large] = flowers;
        drawSprig(ctx, small, { x: 22, y: 22, angle: 138, height: 500 });
        drawSprig(ctx, large, { x: WIDTH - 26, y: HEIGHT - 26, angle: -45, height: 560 });
        drawSprig(ctx, large, { x: 26, y: HEIGHT - 26, angle: 45, height: 380 });
        drawText(ctx, 470, HEIGHT - 120);
    };

    return {
        prepare() {
            loading ??= load();

            return loading;
        },

        hasCustomFrame: () => custom !== null,

        draw(canvas, kind) {
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, WIDTH, HEIGHT);

            if (kind === 'custom') {
                if (custom) drawCovering(ctx, custom, custom.naturalWidth, custom.naturalHeight);
            } else if (fonts) {
                drawFrame(ctx, kind === 'bunga');
            }
        },
    };
}

/** The shared photobooth under the names 3D Naungan Hening's own markup binds to. */
export function havenPhotobooth(config) {
    const booth = photobooth(config, { frames: FRAMES, painter: createFlowerFrame(config) });
    const { openBooth, closeBooth } = booth;

    return Object.defineProperties(booth, Object.getOwnPropertyDescriptors({
        get isOpen() { return this.boothOpen; },
        get resultUrl() { return this.photoUrl; },

        open() {
            document.documentElement.classList.add(LOCK_CLASS);
            window.dispatchEvent(new CustomEvent('photobooth-opened'));
            openBooth.call(this);
        },

        close() {
            document.documentElement.classList.remove(LOCK_CLASS);
            closeBooth.call(this);
        },

        videoStyle() {
            return `filter:${this.filterCss};transform:${this.facing === 'user' ? 'scaleX(-1)' : 'none'}`;
        },

        flip() { this.flipCamera(); },
        fromFile(event) { this.useFile(event); },

        download() {
            const link = document.createElement('a');
            link.href = this.photoUrl;
            link.download = config.filename;
            link.click();
        },
    }));
}
