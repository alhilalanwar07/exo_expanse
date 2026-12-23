import { applyFilter, FILTERS } from './filters.js';
import { createFrame, drawCovering, HEIGHT, loadImage, WIDTH } from './frame.js';

const JPEG_QUALITY = 0.92;
const FLASH_DURATION = 160;

const CUSTOM_FRAME = { key: 'custom', label: 'Bingkai undangan' };
const THEME_FRAMES = [{ key: 'theme', label: 'Bingkai tema' }, { key: 'none', label: 'Tanpa bingkai' }];

const wait = (duration) => new Promise((resolve) => { setTimeout(resolve, duration); });
const stopTracks = (stream) => stream?.getTracks().forEach((track) => track.stop());

/**
 * Guest photobooth: a camera shot or a photo from the gallery, inside the
 * invitation's frame, saved as a 1080x1920 JPEG. Nothing leaves the phone.
 *
 * A theme may bring its own frames: the choices, and a painter with the methods of createFrame().
 */
export function photobooth(config, { frames = THEME_FRAMES, painter = createFrame(config) } = {}) {
    // Alpine must not wrap these in a proxy.
    let stream = null;
    let photo = null;

    return {
        boothOpen: false,
        step: 'camera',
        frames: config.customFrame ? [CUSTOM_FRAME, ...frames] : frames,
        frame: config.customFrame ? 'custom' : frames[0].key,
        filters: FILTERS,
        filter: 'original',
        facing: 'user',
        streaming: false,
        canFlip: false,
        timer: 0,
        countdown: 0,
        flash: false,
        busy: false,
        error: '',
        photoUrl: '',
        canShare: false,

        get filterCss() {
            return FILTERS.find(({ key }) => key === this.filter).css;
        },

        get videoStyle() {
            return `filter:${this.filterCss};transform:${this.facing === 'user' ? 'scaleX(-1)' : 'none'}`;
        },

        async openBooth() {
            this.boothOpen = true;
            this.step = 'camera';
            this.startCamera();
            await this.prepareFrame();
            this.drawFrame();
        },

        closeBooth() {
            this.boothOpen = false;
            this.stopCamera();
            this.discardPhoto();
        },

        async prepareFrame() {
            await painter.prepare(this.$root);
            if (this.frame === 'custom' && !painter.hasCustomFrame()) {
                this.frames = frames;
                this.frame = frames[0].key;
            }
        },

        chooseFrame(key) {
            this.frame = key;
            this.drawFrame();
        },

        drawFrame() {
            painter.draw(this.$refs.overlay, this.frame);
        },

        async startCamera() {
            this.stopCamera();
            this.error = '';

            if (!navigator.mediaDevices?.getUserMedia) {
                this.error = 'Kamera tidak bisa dibuka di browser ini. Pilih foto dari galeri lewat tombol di kiri bawah.';
                return;
            }

            try {
                const opened = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: this.facing, width: { ideal: 1920 }, height: { ideal: 1080 } },
                    audio: false,
                });

                // The guest may have closed the booth while the permission prompt was open.
                if (!this.boothOpen || this.step !== 'camera') {
                    stopTracks(opened);
                    return;
                }

                stream = opened;
                this.$refs.video.srcObject = stream;
                await this.$refs.video.play().catch(() => {});
                this.streaming = true;

                const devices = await navigator.mediaDevices.enumerateDevices().catch(() => []);
                this.canFlip = devices.filter(({ kind }) => kind === 'videoinput').length > 1;
            } catch (error) {
                this.error = ['NotAllowedError', 'SecurityError'].includes(error.name)
                    ? 'Izin kamera ditolak. Izinkan kamera di pengaturan browser, atau pilih foto dari galeri.'
                    : 'Kamera tidak bisa dibuka. Coba lagi, atau pilih foto dari galeri.';
            }
        },

        stopCamera() {
            stopTracks(stream);
            stream = null;
            this.streaming = false;
            if (this.$refs.video) this.$refs.video.srcObject = null;
        },

        flipCamera() {
            this.facing = this.facing === 'user' ? 'environment' : 'user';
            this.startCamera();
        },

        async shoot() {
            if (this.busy || !this.streaming) return;

            this.busy = true;
            for (this.countdown = this.timer; this.countdown > 0 && this.boothOpen; this.countdown -= 1) {
                await wait(1000);
            }
            this.countdown = 0;

            const { video } = this.$refs;
            if (this.boothOpen && video.videoWidth) {
                this.flash = true;
                setTimeout(() => { this.flash = false; }, FLASH_DURATION);
                await this.compose(video, video.videoWidth, video.videoHeight, this.facing === 'user');
            }
            this.busy = false;
        },

        async useFile(event) {
            const [file] = event.target.files;
            event.target.value = '';
            if (!file) return;

            this.busy = true;
            const url = URL.createObjectURL(file);
            const image = await loadImage(url);
            URL.revokeObjectURL(url);

            if (image) {
                await this.compose(image, image.naturalWidth, image.naturalHeight, false);
            } else {
                this.error = 'Foto tidak bisa dibaca. Coba pilih foto lain.';
            }
            this.busy = false;
        },

        async compose(source, width, height, mirrored) {
            await this.prepareFrame();

            const canvas = document.createElement('canvas');
            canvas.width = WIDTH;
            canvas.height = HEIGHT;

            const ctx = canvas.getContext('2d');
            drawCovering(ctx, source, width, height, mirrored);
            applyFilter(ctx, this.filterCss);
            this.drawFrame();
            ctx.drawImage(this.$refs.overlay, 0, 0);

            const blob = await new Promise((resolve) => { canvas.toBlob(resolve, 'image/jpeg', JPEG_QUALITY); });
            if (!blob) {
                this.error = 'Foto gagal dibuat. Coba lagi.';
                return;
            }

            this.discardPhoto();
            photo = new File([blob], config.filename, { type: 'image/jpeg' });
            this.photoUrl = URL.createObjectURL(photo);
            this.canShare = navigator.canShare?.({ files: [photo] }) ?? false;
            this.stopCamera();
            this.step = 'result';
        },

        discardPhoto() {
            if (this.photoUrl) URL.revokeObjectURL(this.photoUrl);
            this.photoUrl = '';
            photo = null;
        },

        retake() {
            this.discardPhoto();
            this.step = 'camera';
            this.startCamera();
        },

        async share() {
            // Rejects when the guest closes the share sheet, which is not an error.
            await navigator.share({ files: [photo], title: `${config.subtitle} ${config.title}` }).catch(() => {});
        },
    };
}
