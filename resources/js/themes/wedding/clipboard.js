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
        toastShow: false,
        toastMessage: '',

        async copy(text, message) {
            const copied = await navigator.clipboard?.writeText(text).then(() => true, () => false)
                || copyWithSelection(text);

            this.notify(copied ? message : 'Belum tersalin. Tekan lama teksnya untuk menyalin.');
        },

        notify(message) {
            this.toastMessage = message;
            this.toastShow = true;
            clearTimeout(timer);
            timer = setTimeout(() => { this.toastShow = false; }, TOAST_DURATION);
        },
    };
}
