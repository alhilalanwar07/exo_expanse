<div class="space-y-6">
    <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
        <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
            📅 Jadwal, Lokasi &amp; Dress Code
        </h2>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
            Atur acara utama, aktifkan sesi tambahan opsional (misal After Party atau Syukuran), serta tambahkan info Dress Code bila ada.
        </p>
    </div>

    <!-- Zona Waktu -->
    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Zona Waktu (WIB / WITA / WIT) *</label>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
            @foreach([
                'WIB' => 'Indonesia Barat (UTC+7)',
                'WITA' => 'Indonesia Tengah (UTC+8)',
                'WIT' => 'Indonesia Timur (UTC+9)',
            ] as $tzCode => $tzDesc)
                <button
                    type="button"
                    wire:click="setTimezone('{{ $tzCode }}')"
                    @class([
                        'px-4 py-2.5 rounded-xl border-2 text-left transition-all flex items-center justify-between gap-2 cursor-pointer',
                        'border-rose-500 bg-rose-50 text-rose-800 dark:bg-rose-900/30 dark:text-rose-200 dark:border-rose-500 shadow-sm' => $this->timezone === $tzCode,
                        'border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-200 hover:border-rose-300' => $this->timezone !== $tzCode,
                    ])
                >
                    <div>
                        <div class="font-bold text-sm">{{ $tzCode }}</div>
                        <div class="text-xs opacity-80">{{ $tzDesc }}</div>
                    </div>
                    @if($this->timezone === $tzCode)
                        <span class="text-rose-600 font-bold text-sm">✓</span>
                    @endif
                </button>
            @endforeach
        </div>
        @error('timezone') <span class="text-rose-500 text-sm mt-1 block">{{ $message }}</span> @enderror
    </div>

    <!-- Acara Utama -->
    <div class="bg-amber-50/70 dark:bg-amber-900/15 border border-amber-200/80 dark:border-amber-800/50 rounded-2xl p-4 md:p-5 space-y-4">
        <h3 class="font-bold text-amber-950 dark:text-amber-200 flex items-center gap-2">
            <span class="w-8 h-8 bg-amber-600 rounded-lg flex items-center justify-center text-white">🗓️</span>
            Acara Utama
        </h3>
        <div class="grid md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Acara *</label>
                <input wire:model.blur="event_data.events.primary.title" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Birthday Celebration / Prosesi Wisuda">
                @error('event_data.events.primary.title') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Tanggal Acara *</label>
                <input wire:model.blur="event_data.events.primary.date" type="date" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700">
                @error('event_data.events.primary.date') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Jam Mulai ({{ $this->timezone }})</label>
                    <input wire:model.blur="event_data.events.primary.time" type="time" class="w-full px-3 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700">
                </div>
                <div>
                    <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Selesai</label>
                    <input wire:model.blur="event_data.events.primary.end_time" type="text" class="w-full px-3 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Selesai / 21:30">
                </div>
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Tempat</label>
                <input wire:model.blur="event_data.events.primary.venue" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Resto / Balairung / Kediaman">
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Link Google Maps</label>
                <input wire:model.blur="event_data.events.primary.maps_link" type="url" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="https://maps.google.com/...">
                @error('event_data.events.primary.maps_link') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Alamat Lengkap</label>
                <textarea wire:model.blur="event_data.events.primary.address" rows="2" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 resize-none" placeholder="Jl. Kemang Raya No. 48, Jakarta Selatan"></textarea>
            </div>
        </div>
    </div>

    <!-- Toggle Sesi Tambahan (Opsional) -->
    <div class="border border-slate-200 dark:border-slate-700 rounded-2xl overflow-hidden">
        <label class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-700/40 cursor-pointer">
            <div class="flex items-center gap-3">
                <span class="text-2xl">➕</span>
                <div>
                    <p class="font-semibold text-slate-800 dark:text-slate-200 text-sm">Tambahkan Sesi Acara Kedua (Opsional)</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Aktifkan jika acara terbagi 2 sesi, misal After Party, Makan Malam, atau Syukuran &amp; Ramah Tamah.</p>
                </div>
            </div>
            <input type="checkbox" wire:model.live="event_data.events.secondary_enabled" class="w-5 h-5 rounded text-rose-600 focus:ring-rose-500">
        </label>

        @if(data_get($event_data, 'events.secondary_enabled'))
            <div class="p-4 md:p-5 bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 space-y-4">
                <h4 class="font-bold text-slate-800 dark:text-white text-sm flex items-center gap-2">
                    <span class="w-7 h-7 bg-rose-500 rounded-lg flex items-center justify-center text-white text-xs">2</span>
                    Detail Sesi Tambahan
                </h4>
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Sesi *</label>
                        <input wire:model.blur="event_data.events.secondary.title" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="After Party / Syukuran & Ramah Tamah">
                        @error('event_data.events.secondary.title') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Tanggal *</label>
                        <input wire:model.blur="event_data.events.secondary.date" type="date" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700">
                        @error('event_data.events.secondary.date') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Jam Mulai ({{ $this->timezone }})</label>
                            <input wire:model.blur="event_data.events.secondary.time" type="time" class="w-full px-3 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700">
                        </div>
                        <div>
                            <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Selesai</label>
                            <input wire:model.blur="event_data.events.secondary.end_time" type="text" class="w-full px-3 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Selesai / 16:00">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Tempat (kosongkan jika sama)</label>
                        <input wire:model.blur="event_data.events.secondary.venue" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Sama dengan acara utama">
                    </div>
                    <div>
                        <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Link Google Maps (opsional)</label>
                        <input wire:model.blur="event_data.events.secondary.maps_link" type="url" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="https://maps.google.com/...">
                        @error('event_data.events.secondary.maps_link') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Alamat Sesi Kedua (kosongkan jika sama)</label>
                        <textarea wire:model.blur="event_data.events.secondary.address" rows="2" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 resize-none" placeholder="Kosongkan jika lokasi sama dengan acara utama"></textarea>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Dress Code & Pesan Pembuka / Penutup -->
    <div class="bg-slate-50 dark:bg-slate-700/40 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 md:p-5 space-y-4">
        <h4 class="font-semibold text-slate-800 dark:text-slate-200 text-sm">👔 Dress Code &amp; Kalimat Undangan</h4>
        <div>
            <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Dress Code (Opsional)</label>
            <input wire:model.blur="event_data.details.dress_code" type="text" class="w-full px-3.5 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm" placeholder="Contoh: Smart Casual — Pastel / Champagne atau Formal / Batik">
            @error('event_data.details.dress_code') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Sambutan Pembuka</label>
            <textarea wire:model.blur="welcome_message" rows="2" class="w-full px-3.5 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm resize-none"></textarea>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Ucapan Penutup</label>
            <textarea wire:model.blur="event_data.closing_note" rows="2" class="w-full px-3.5 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm resize-none"></textarea>
        </div>
    </div>
</div>
