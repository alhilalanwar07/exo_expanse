@props(['targetIso'])

<div
    x-data="{
        target: new Date(@js($targetIso)).getTime(),
        days: '00',
        hours: '00',
        minutes: '00',
        seconds: '00',
        ended: false,
        timer: null,
        tick() {
            const diff = this.target - Date.now();
            if (isNaN(diff) || diff <= 0) {
                this.days = '00';
                this.hours = '00';
                this.minutes = '00';
                this.seconds = '00';
                this.ended = true;
                if (this.timer) clearInterval(this.timer);
                return;
            }
            this.days = String(Math.floor(diff / 86400000)).padStart(2, '0');
            this.hours = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
            this.minutes = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
            this.seconds = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
        },
        init() {
            this.tick();
            this.timer = setInterval(() => this.tick(), 1000);
        }
    }"
    class="grid grid-cols-4 gap-2.5 max-w-xs mx-auto"
>
    @foreach([
        ['key' => 'days', 'label' => 'Hari'],
        ['key' => 'hours', 'label' => 'Jam'],
        ['key' => 'minutes', 'label' => 'Menit'],
        ['key' => 'seconds', 'label' => 'Detik'],
    ] as $unit)
        <div class="rounded-2xl py-3 px-2 text-center border backdrop-blur-sm shadow-sm"
             style="background: var(--theme-surface); border-color: var(--theme-border);">
            <div class="text-xl font-bold leading-none tabular-nums"
                 style="color: var(--theme-primary); font-family: var(--theme-font-heading);"
                 x-text="{{ $unit['key'] }}">00</div>
            <div class="text-[10px] uppercase tracking-wider mt-1.5 font-medium"
                 style="color: var(--theme-muted);">{{ $unit['label'] }}</div>
        </div>
    @endforeach
</div>
