export const FILTERS = [
    { key: 'original', label: 'Asli', css: 'none' },
    { key: 'warm', label: 'Hangat', css: 'sepia(0.22) saturate(1.12) brightness(1.03)' },
    { key: 'bright', label: 'Cerah', css: 'brightness(1.08) contrast(1.05) saturate(1.15)' },
    { key: 'soft', label: 'Lembut', css: 'brightness(1.07) contrast(0.9) saturate(0.92)' },
    { key: 'classic', label: 'Klasik', css: 'sepia(0.5) contrast(1.06) brightness(0.98)' },
    { key: 'mono', label: 'Hitam putih', css: 'grayscale(1) contrast(1.12)' },
];

const scale = (value) => [value, 0, 0, 0, value, 0, 0, 0, value];

// Color matrices from the W3C Filter Effects specification, as rows of three plus an optional offset.
const OPERATIONS = {
    brightness: (v) => ({ matrix: scale(v), offset: 0 }),
    contrast: (v) => ({ matrix: scale(v), offset: (0.5 - 0.5 * v) * 255 }),
    saturate: (v) => ({
        matrix: [
            0.213 + 0.787 * v, 0.715 - 0.715 * v, 0.072 - 0.072 * v,
            0.213 - 0.213 * v, 0.715 + 0.285 * v, 0.072 - 0.072 * v,
            0.213 - 0.213 * v, 0.715 - 0.715 * v, 0.072 + 0.928 * v,
        ],
        offset: 0,
    }),
    sepia: (v) => ({
        matrix: [
            1 - 0.607 * v, 0.769 * v, 0.189 * v,
            0.349 * v, 1 - 0.314 * v, 0.168 * v,
            0.272 * v, 0.534 * v, 1 - 0.869 * v,
        ],
        offset: 0,
    }),
    grayscale: (v) => ({
        matrix: [
            1 - 0.7874 * v, 0.7152 * v, 0.0722 * v,
            0.2126 * v, 1 - 0.2848 * v, 0.0722 * v,
            0.2126 * v, 0.7152 * v, 1 - 0.9278 * v,
        ],
        offset: 0,
    }),
};

const row = (matrix, index) => matrix.slice(index * 3, index * 3 + 3);

/** One color step after another, folded into a single step. */
const combine = (first, second) => ({
    matrix: [0, 1, 2].flatMap((r) => [0, 1, 2].map(
        (c) => row(second.matrix, r).reduce((sum, value, i) => sum + value * first.matrix[i * 3 + c], 0),
    )),
    offsets: [0, 1, 2].map(
        (r) => row(second.matrix, r).reduce((sum, value, i) => sum + value * first.offsets[i], second.offset),
    ),
});

const parse = (css) => [...css.matchAll(/([a-z]+)\(([\d.]+)\)/g)]
    .map(([, name, value]) => OPERATIONS[name](parseFloat(value)))
    .reduce(combine, { matrix: scale(1), offsets: [0, 0, 0] });

/** Bakes a CSS filter into the canvas pixels, because Safari has no ctx.filter. */
export function applyFilter(ctx, css) {
    if (css === 'none') return;

    const { matrix: m, offsets: o } = parse(css);
    const image = ctx.getImageData(0, 0, ctx.canvas.width, ctx.canvas.height);
    const pixels = image.data;

    for (let i = 0; i < pixels.length; i += 4) {
        const r = pixels[i];
        const g = pixels[i + 1];
        const b = pixels[i + 2];

        pixels[i] = m[0] * r + m[1] * g + m[2] * b + o[0];
        pixels[i + 1] = m[3] * r + m[4] * g + m[5] * b + o[1];
        pixels[i + 2] = m[6] * r + m[7] * g + m[8] * b + o[2];
    }

    ctx.putImageData(image, 0, 0);
}
