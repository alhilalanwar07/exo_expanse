const TOAST_DURATION = 2500;

const copyWithSelection = (text) => {
    const field = document.createElement('textarea');
    field.value = text;
    field.style.cssText = 'position:fixed;opacity:0';
    document.body.append(field);
    field.select();
    const copied = document.execCommand('copy');
    field.remove();

    return copied;
};

/** Copy buttons and the short message that confirms them. */
export function clipboard() {
    let timer = null;

    return {
        toast: '',

        async copy(text, message) {
            const copied = await navigator.clipboard?.writeText(text).then(() => true, () => false)
                || copyWithSelection(text);

            this.notify(copied ? message : 'Belum tersalin. Tekan lama teksnya untuk menyalin.');
        },

        notify(message) {
            this.toast = message;
            clearTimeout(timer);
            timer = setTimeout(() => { this.toast = ''; }, TOAST_DURATION);
        },
    };
}
