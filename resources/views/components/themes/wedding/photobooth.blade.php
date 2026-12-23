@props(['wedding'])

@php
    $config = [
        'subtitle' => $wedding->cover->subtitle,
        'title' => $wedding->cover->title,
        'date' => (string) $wedding->date?->locale('id')->isoFormat('D MMMM Y'),
        'hashtag' => (string) $wedding->hashtag,
        'filename' => $wedding->photobooth->filename,
        'customFrame' => $wedding->photobooth->framePath,
        'cornerUrl' => $wedding->theme->ornaments()['corner'] ?? null,
    ];
@endphp

<div class="wt-booth" role="dialog" aria-modal="true" aria-label="Photobooth" wire:ignore x-cloak
    x-data="weddingPhotobooth(@js($config))" x-show="boothOpen" x-transition.opacity x-trap.noscroll="boothOpen"
    x-on:open-photobooth.window="openBooth()" x-on:keydown.escape.window="if (boothOpen) closeBooth()">

    <div class="wt-booth__bar">
        <button type="button" class="wt-booth__icon" x-on:click="closeBooth()" aria-label="Tutup photobooth">
            <x-themes.wedding.icon name="close" />
        </button>
        <p x-text="step === 'result' ? 'Hasil foto' : 'Photobooth'">Photobooth</p>
        <button type="button" class="wt-booth__icon" x-show="step === 'camera'" x-on:click="timer = timer ? 0 : 3"
            x-bind:aria-pressed="timer > 0" aria-label="Timer 3 detik">
            <x-themes.wedding.icon name="timer" />
        </button>
    </div>

    <div class="wt-booth__stage">
        <div class="wt-booth__shot" x-show="step === 'camera'">
            <video x-ref="video" playsinline muted autoplay x-bind:style="videoStyle"></video>
            <canvas x-ref="overlay" width="1080" height="1920" aria-hidden="true"></canvas>
            <p class="wt-booth__message" role="alert" x-show="error" x-text="error"></p>
            <p class="wt-booth__countdown" x-show="countdown > 0" x-text="countdown"></p>
            <span class="wt-booth__flash" x-show="flash" x-transition.opacity></span>
        </div>
        <div class="wt-booth__shot" x-show="step === 'result'">
            <img x-bind:src="photoUrl" alt="Hasil foto photobooth">
        </div>
    </div>

    <div class="wt-booth__panel" x-show="step === 'camera'">
        <div class="wt-booth__options" role="group" aria-label="Bingkai">
            <template x-for="option in frames" x-bind:key="option.key">
                <button type="button" x-bind:aria-pressed="frame === option.key" x-on:click="chooseFrame(option.key)"
                    x-text="option.label"></button>
            </template>
        </div>
        <div class="wt-booth__options" role="group" aria-label="Filter">
            <template x-for="option in filters" x-bind:key="option.key">
                <button type="button" x-bind:aria-pressed="filter === option.key" x-on:click="filter = option.key"
                    x-text="option.label"></button>
            </template>
        </div>
        <div class="wt-booth__actions">
            <button type="button" class="wt-booth__icon" x-on:click="$refs.file.click()" x-bind:disabled="busy"
                aria-label="Pilih foto dari galeri">
                <x-themes.wedding.icon name="image" />
            </button>
            <button type="button" class="wt-booth__shutter" x-on:click="shoot()" x-bind:disabled="busy || !streaming"
                aria-label="Ambil foto"></button>
            <button type="button" class="wt-booth__icon" x-on:click="flipCamera()" x-bind:disabled="busy || !canFlip"
                aria-label="Ganti kamera depan atau belakang">
                <x-themes.wedding.icon name="flip" />
            </button>
        </div>
        <input type="file" accept="image/*" hidden x-ref="file" x-on:change="useFile($event)">
    </div>

    <div class="wt-booth__panel" x-show="step === 'result'">
        <div class="wt-booth__actions">
            <button type="button" class="wt-booth__action" x-on:click="retake()">Foto ulang</button>
            <a class="wt-booth__action wt-booth__action--main" x-bind:href="photoUrl" download="{{ $config['filename'] }}">Simpan foto</a>
            <button type="button" class="wt-booth__action" x-show="canShare" x-on:click="share()">Bagikan</button>
        </div>
    </div>
</div>
