@props(['wishes', 'totalWishesCount' => 0, 'enableRsvp' => true, 'enableWishes' => true, 'rsvpStatus' => 'confirmed', 'placeholder' => 'Tulis doa terbaik untuk ananda...', 'confirmedLabel' => 'InsyaAllah Hadir'])

@if($enableRsvp || $enableWishes)
<div class="space-y-5">
    @if(session('rsvp_success'))
        <div class="p-3.5 rounded-xl text-xs font-medium text-center border"
             style="background: var(--theme-primary-soft); border-color: var(--theme-border); color: var(--theme-primary);">
            {{ session('rsvp_success') }}
        </div>
    @endif

    <form wire:submit.prevent="submitRSVP"
          class="rounded-2xl p-5 border shadow-sm space-y-3.5"
          style="background: var(--theme-surface); border-color: var(--theme-border);">
        <div>
            <label class="block text-xs font-semibold mb-1.5" style="color: var(--theme-heading);">Nama Anda</label>
            <input
                wire:model.defer="rsvpName"
                type="text"
                placeholder="Nama lengkap / keluarga"
                class="w-full px-3.5 py-2.5 rounded-xl text-sm border bg-white/90 focus:outline-none"
                style="border-color: var(--theme-border); color: var(--theme-text);"
            >
            @error('rsvpName') <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
        </div>

        @if($enableRsvp)
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1.5" style="color: var(--theme-heading);">Konfirmasi Kehadiran</label>
                    <select
                        wire:model.live="rsvpStatus"
                        class="w-full px-3 py-2.5 rounded-xl text-sm border bg-white/90 focus:outline-none"
                        style="border-color: var(--theme-border); color: var(--theme-text);"
                    >
                        <option value="confirmed">{{ $confirmedLabel }}</option>
                        <option value="tentative">Masih Ragu</option>
                        <option value="declined">Maaf Tidak Hadir</option>
                    </select>
                </div>
                @if($rsvpStatus === 'confirmed')
                    <div>
                        <label class="block text-xs font-semibold mb-1.5" style="color: var(--theme-heading);">Jumlah Tamu</label>
                        <input
                            wire:model.defer="rsvpGuests"
                            type="number"
                            min="1"
                            max="20"
                            class="w-full px-3.5 py-2.5 rounded-xl text-sm border bg-white/90 focus:outline-none"
                            style="border-color: var(--theme-border); color: var(--theme-text);"
                        >
                    </div>
                @endif
            </div>
        @endif

        <div>
            <label class="block text-xs font-semibold mb-1.5" style="color: var(--theme-heading);">Ucapan & Doa</label>
            <textarea
                wire:model.defer="rsvpMessage"
                rows="3"
                placeholder="{{ $placeholder }}"
                class="w-full px-3.5 py-2.5 rounded-xl text-sm border bg-white/90 focus:outline-none resize-none"
                style="border-color: var(--theme-border); color: var(--theme-text);"
            ></textarea>
            @error('rsvpMessage') <span class="text-rose-600 text-[11px] mt-1 block">{{ $message }}</span> @enderror
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="w-full py-3 px-4 rounded-xl text-sm font-semibold text-white shadow-md transition-all active:scale-[0.99] disabled:opacity-60"
            style="background: var(--theme-primary);"
        >
            <span wire:loading.remove wire:target="submitRSVP">Kirim Ucapan & Konfirmasi</span>
            <span wire:loading wire:target="submitRSVP">Mengirim...</span>
        </button>
    </form>

    <!-- Wishes List -->
    <div class="space-y-3">
        <div class="flex items-center justify-between text-xs px-1" style="color: var(--theme-muted);">
            <span class="font-semibold" style="color: var(--theme-heading);">Ucapan & Doa ({{ $totalWishesCount }})</span>
        </div>

        <div class="space-y-2.5 max-h-[380px] overflow-y-auto pr-1">
            @forelse($wishes as $wish)
                <div class="rounded-2xl p-4 border" style="background: var(--theme-surface); border-color: var(--theme-border);">
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <div class="font-semibold text-sm truncate" style="color: var(--theme-heading);">{{ $wish->name }}</div>
                        @if(! empty($wish->attendance_status))
                            @php
                                $statusMap = [
                                    'confirmed' => ['label' => 'Hadir', 'bg' => 'rgba(16, 185, 129, 0.14)', 'fg' => '#047857'],
                                    'tentative' => ['label' => 'Ragu', 'bg' => 'rgba(245, 158, 11, 0.16)', 'fg' => '#b45309'],
                                    'declined' => ['label' => 'Berhalangan', 'bg' => 'rgba(239, 68, 68, 0.14)', 'fg' => '#b91c1c'],
                                ];
                                $badge = $statusMap[$wish->attendance_status] ?? null;
                            @endphp
                            @if($badge)
                                <span class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-semibold"
                                      style="background: {{ $badge['bg'] }}; color: {{ $badge['fg'] }};">
                                    {{ $badge['label'] }}
                                </span>
                            @endif
                        @endif
                    </div>
                    <p class="text-xs leading-relaxed" style="color: var(--theme-text);">{{ $wish->message }}</p>
                    @if(! empty($wish->created_at))
                        <div class="text-[10px] mt-2" style="color: var(--theme-muted);">
                            {{ \Carbon\Carbon::parse($wish->created_at)->diffForHumans() }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="rounded-2xl p-6 text-center text-xs border"
                     style="background: var(--theme-surface); border-color: var(--theme-border); color: var(--theme-muted);">
                    Jadilah yang pertama mengirimkan doa & ucapan terbaik.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endif
