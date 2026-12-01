@props(['musicUrl'])

@if(! empty($musicUrl))
<div
    x-data="{
        playing: false,
        toggle() {
            const audio = this.$refs.audio;
            if (!audio) return;
            if (this.playing) {
                audio.pause();
                this.playing = false;
            } else {
                audio.play().then(() => { this.playing = true; }).catch(() => { this.playing = false; });
            }
        },
        start() {
            const audio = this.$refs.audio;
            if (!audio || this.playing) return;
            audio.play().then(() => { this.playing = true; }).catch(() => { this.playing = false; });
        }
    }"
    @invitation:opened.window="start()"
    class="fixed right-4 bottom-20 z-[180]"
>
    <audio x-ref="audio" src="{{ $musicUrl }}" loop preload="none"></audio>
    <button
        type="button"
        @click="toggle()"
        :aria-label="playing ? 'Jeda Musik' : 'Putar Musik'"
        class="w-11 h-11 rounded-full text-white shadow-lg flex items-center justify-center border-2 border-white/70 transition-transform active:scale-95"
        style="background: var(--theme-primary);"
    >
        <span :class="playing ? 'animate-spin' : ''" class="text-base leading-none" style="animation-duration: 6s;">
            <template x-if="playing"><span>♫</span></template>
            <template x-if="!playing"><span>♪</span></template>
        </span>
    </button>
</div>
@endif
