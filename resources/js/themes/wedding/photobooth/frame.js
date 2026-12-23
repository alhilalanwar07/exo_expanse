export const WIDTH = 1080;
export const HEIGHT = 1920;

const INK = '#FFFDF8';
const SHADE = '18, 12, 6';
const FONT_TIMEOUT = 2500;

export const loadImage = (url) => new Promise((resolve) => {
    const image = new Image();
    image.onload = () => resolve(image);
    image.onerror = () => resolve(null);
    image.src = url;
});

/** Draws a picture so that it fills the whole photo, like background-size: cover. */
export function drawCovering(ctx, source, width, height, mirrored = false) {
    const ratio = Math.max(WIDTH / width, HEIGHT / height);

    ctx.save();
    if (mirrored) {
        ctx.translate(WIDTH, 0);
        ctx.scale(-1, 1);
    }
    ctx.drawImage(source, (WIDTH - width * ratio) / 2, (HEIGHT - height * ratio) / 2, width * ratio, height * ratio);
    ctx.restore();
}

/** Turns a single-color ornament into one painted with the theme's foil. */
function gild(ornament, size, { foilDark, accent, foilLight }) {
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;

    const ctx = canvas.getContext('2d');
    ctx.drawImage(ornament, 0, 0, size, size);
    ctx.globalCompositeOperation = 'source-in';

    const foil = ctx.createLinearGradient(0, 0, size, size);
    foil.addColorStop(0, foilLight);
    foil.addColorStop(0.45, accent);
    foil.addColorStop(1, foilDark);
    ctx.fillStyle = foil;
    ctx.fillRect(0, 0, size, size);

    return canvas;
}

function writeFitted(ctx, text, family, y, { size, smallest, width }) {
    ctx.font = `${size}px ${family}`;
    const fitted = Math.max(smallest, Math.min(size, size * (width / ctx.measureText(text).width)));
    ctx.font = `${fitted}px ${family}`;
    ctx.fillText(text, WIDTH / 2, y);
}

/**
 * The invitation frame around a guest's photo: the couple's own upload, or the
 * theme's ornament with their names.
 */
export function createFrame({ subtitle, title, date, hashtag, cornerUrl, customFrame }) {
    let corner = null;
    let custom = null;
    let style = null;
    let loading = null;

    const readStyle = (element) => {
        const token = (name) => getComputedStyle(element).getPropertyValue(`--theme-${name}`).trim();

        return {
            accent: token('accent'),
            foilDark: token('foil-dark'),
            foilLight: token('foil-light'),
            script: token('font-script'),
            text: token('font-heading'),
        };
    };

    const loadFonts = () => Promise.race([
        Promise.all([
            document.fonts.load(`120px ${style.script}`, title),
            document.fonts.load(`56px ${style.text}`, subtitle + date),
        ]).catch(() => {}),
        new Promise((resolve) => { setTimeout(resolve, FONT_TIMEOUT); }),
    ]);

    const load = async (element) => {
        style = readStyle(element);
        [corner, custom] = await Promise.all([
            cornerUrl ? loadImage(cornerUrl) : null,
            customFrame ? loadImage(customFrame) : null,
            loadFonts(),
        ]);
    };

    const drawCorners = (ctx) => {
        if (!corner) return;

        const size = 300;
        const gilded = gild(corner, size, style);
        [[0, 1, 1], [WIDTH, -1, 1], [0, 1, -1], [WIDTH, -1, -1]].forEach(([x, flipX, flipY]) => {
            ctx.save();
            ctx.translate(x, flipY === 1 ? 0 : HEIGHT);
            ctx.scale(flipX, flipY);
            ctx.drawImage(gilded, 56, 56);
            ctx.restore();
        });
    };

    const drawThemeFrame = (ctx) => {
        const shade = ctx.createLinearGradient(0, HEIGHT, 0, HEIGHT * 0.52);
        shade.addColorStop(0, `rgba(${SHADE}, 0.72)`);
        shade.addColorStop(1, `rgba(${SHADE}, 0)`);
        ctx.fillStyle = shade;
        ctx.fillRect(0, 0, WIDTH, HEIGHT);

        ctx.strokeStyle = style.accent;
        [[36, 6], [52, 2]].forEach(([inset, thickness]) => {
            ctx.lineWidth = thickness;
            ctx.strokeRect(inset, inset, WIDTH - inset * 2, HEIGHT - inset * 2);
        });
        drawCorners(ctx);

        ctx.textAlign = 'center';
        ctx.fillStyle = INK;
        ctx.shadowColor = 'rgba(0, 0, 0, 0.5)';
        ctx.shadowBlur = 16;
        writeFitted(ctx, subtitle, style.text, HEIGHT - 480, { size: 54, smallest: 34, width: 760 });
        writeFitted(ctx, title, style.script, HEIGHT - 335, { size: 150, smallest: 64, width: 820 });
        if (date) writeFitted(ctx, date, style.text, HEIGHT - 235, { size: 54, smallest: 34, width: 640 });
        if (hashtag) writeFitted(ctx, hashtag, style.text, HEIGHT - 165, { size: 42, smallest: 28, width: 560 });
        ctx.shadowBlur = 0;
    };

    return {
        /** Safe to call often: the work happens once. */
        prepare(element) {
            loading ??= load(element);

            return loading;
        },

        hasCustomFrame: () => custom !== null,

        draw(canvas, kind) {
            const ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, WIDTH, HEIGHT);

            if (kind === 'custom' && custom) {
                drawCovering(ctx, custom, custom.naturalWidth, custom.naturalHeight);
            } else if (kind === 'theme' && style) {
                drawThemeFrame(ctx);
            }
        },
    };
}
