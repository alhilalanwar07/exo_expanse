@php
    $isCorporate = $this->type === 'corporate';
    $rundownItems = data_get($event_data, 'rundown', []);
    if (! is_array($rundownItems)) {
        $rundownItems = [];
    }
    $rundownCount = count($rundownItems);
@endphp

<div class="space-y-6">
    <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
        <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
            📅 Jadwal, Susunan Acara &amp; Lokasi
        </h2>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
            @if($isCorporate)
                Atur jadwal sesi utama, sesi tambahan opsional (misal Gala Dinner &amp; Networking), susunan agenda / rundown acara, serta Dress Code &amp; catatan lokasi.
            @else
                Atur jadwal acara utama, sesi tambahan opsional (misal Ramah Tamah &amp; Foto Bersama), susunan acara / rundown, serta Dress Code &amp; info fasilitas lokasi.
            @endif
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
    <div class="{{ $isCorporate ? 'bg-slate-50 dark:bg-slate-800/60 border-slate-200 dark:border-slate-700' : 'bg-teal-50/70 dark:bg-teal-900/15 border-teal-200/80 dark:border-teal-800/50' }} border rounded-2xl p-4 md:p-5 space-y-4">
        <h3 class="font-bold {{ $isCorporate ? 'text-slate-900 dark:text-slate-100' : 'text-teal-950 dark:text-teal-200' }} flex items-center gap-2">
            <span class="w-8 h-8 {{ $isCorporate ? 'bg-slate-900 dark:bg-slate-700' : 'bg-teal-700' }} rounded-lg flex items-center justify-center text-white">🗓️</span>
            Acara Utama
        </h3>
        <div class="grid md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Acara *</label>
                <input wire:model.blur="event_data.events.primary.title" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="{{ $isCorporate ? 'Annual Gathering & Keynote / Seminar Nasional' : 'Halal Bihalal & Silaturahmi / Buka Puasa Bersama' }}">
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
                    <input wire:model.blur="event_data.events.primary.end_time" type="text" class="w-full px-3 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="{{ $isCorporate ? '15:30 / Selesai' : '13:00 / Selesai' }}">
                </div>
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Tempat / Venue</label>
                <input wire:model.blur="event_data.events.primary.venue" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="{{ $isCorporate ? 'Grand Ballroom Nusantara Hotel' : 'Pendopo Serbaguna Al-Falah' }}">
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Link Google Maps</label>
                <input wire:model.blur="event_data.events.primary.maps_link" type="url" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="https://maps.google.com/...">
                @error('event_data.events.primary.maps_link') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Alamat Lengkap</label>
                <textarea wire:model.blur="event_data.events.primary.address" rows="2" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 resize-none" placeholder="{{ $isCorporate ? 'Jl. Jend. Sudirman Kav. 52-53, SCBD, Jakarta Selatan' : 'Jl. Kemang Timur No. 25, Jakarta Selatan' }}"></textarea>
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
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        @if($isCorporate)
                            Aktifkan jika acara terbagi 2 sesi, misal Gala Dinner, Breakout Session, atau Awarding Night.
                        @else
                            Aktifkan jika acara terbagi 2 sesi, misal Ramah Tamah &amp; Foto Bersama atau Tarawih Berjamaah.
                        @endif
                    </p>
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
                        <input wire:model.blur="event_data.events.secondary.title" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="{{ $isCorporate ? 'Gala Dinner & Networking' : 'Ramah Tamah & Foto Bersama' }}">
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
                            <input wire:model.blur="event_data.events.secondary.end_time" type="text" class="w-full px-3 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Selesai">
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

    <!-- Editor Susunan Acara / Rundown (Dinamis, Maks 12 Agenda) -->
    <div id="builder-rundown-editor" class="bg-amber-50/60 dark:bg-amber-900/15 border border-amber-200/80 dark:border-amber-800/50 rounded-2xl p-4 md:p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-amber-950 dark:text-amber-200 flex items-center gap-2 text-sm sm:text-base">
                    <span class="w-8 h-8 bg-amber-600 rounded-lg flex items-center justify-center text-white text-sm">📋</span>
                    Susunan Acara / Rundown (Opsional)
                </h3>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">
                    Tampilkan timeline kegiatan secara ringkas agar tamu mengetahui alur acara. Baris kosong akan otomatis diabaikan saat disimpan.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-amber-200 dark:border-amber-800">
                    {{ $rundownCount }}/12 Agenda
                </span>
                <button
                    type="button"
                    wire:click="addRundownItem"
                    @disabled($rundownCount >= 12)
                    class="px-3.5 py-2 rounded-xl text-xs font-semibold transition-colors cursor-pointer {{ $rundownCount >= 12 ? 'bg-slate-200 text-slate-400 cursor-not-allowed dark:bg-slate-700 dark:text-slate-500' : 'bg-amber-600 hover:bg-amber-700 text-white shadow-xs' }}"
                >
                    + Tambah Agenda
                </button>
            </div>
        </div>

        @error('event_data.rundown') <span class="text-rose-500 text-xs block">{{ $message }}</span> @enderror

        @if($rundownCount > 0)
            <div class="space-y-2.5">
                @foreach($rundownItems as $index => $item)
                    <div wire:key="rundown-item-{{ $index }}" class="flex flex-col sm:flex-row sm:items-center gap-2 bg-white/90 dark:bg-slate-800/90 border border-amber-200/70 dark:border-slate-700 rounded-xl p-2.5">
                        <div class="flex items-center gap-2 sm:w-40 shrink-0">
                            <span class="w-6 h-6 rounded-full bg-amber-100 dark:bg-amber-900/50 text-amber-800 dark:text-amber-200 text-xs font-bold flex items-center justify-center shrink-0">
                                {{ $index + 1 }}
                            </span>
                            <input
                                wire:model.blur="event_data.rundown.{{ $index }}.time"
                                type="text"
                                class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm"
                                placeholder="09:00"
                                aria-label="Waktu agenda {{ $index + 1 }}"
                            >
                        </div>
                        <div class="flex-1 flex items-center gap-2">
                            <input
                                wire:model.blur="event_data.rundown.{{ $index }}.title"
                                type="text"
                                class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm"
                                placeholder="{{ $isCorporate ? 'Contoh: Opening Remarks & Keynote Session' : 'Contoh: Tausiyah & Ikrar Halal Bihalal' }}"
                                aria-label="Judul agenda {{ $index + 1 }}"
                            >
                            <button
                                type="button"
                                wire:click="removeRundownItem({{ $index }})"
                                title="Hapus agenda"
                                aria-label="Hapus agenda {{ $index + 1 }}"
                                class="shrink-0 w-9 h-9 rounded-lg border border-rose-200 dark:border-rose-800/70 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/30 flex items-center justify-center transition-colors cursor-pointer"
                            >
                                ✕
                            </button>
                        </div>
                    </div>
                    @error('event_data.rundown.'.$index.'.time') <span class="text-rose-500 text-xs block pl-2">{{ $message }}</span> @enderror
                    @error('event_data.rundown.'.$index.'.title') <span class="text-rose-500 text-xs block pl-2">{{ $message }}</span> @enderror
                @endforeach
            </div>
        @else
            <div class="rounded-xl border border-dashed border-amber-300 dark:border-amber-700/70 bg-white/70 dark:bg-slate-800/50 p-5 text-center">
                <p class="text-xs text-slate-600 dark:text-slate-400">Belum ada susunan acara ditambahkan. Klik tombol <strong>+ Tambah Agenda</strong> untuk mulai menyusun rundown.</p>
            </div>
        @endif
    </div>

    <!-- Dress Code, Catatan Lokasi & Kalimat Undangan -->
    <div class="bg-slate-50 dark:bg-slate-700/40 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 md:p-5 space-y-4">
        <h4 class="font-semibold text-slate-800 dark:text-slate-200 text-sm">👔 Dress Code, Catatan Lokasi &amp; Kalimat Undangan</h4>
        <div>
            <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Dress Code (Opsional)</label>
            <input wire:model.blur="event_data.details.dress_code" type="text" class="w-full px-3.5 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm" placeholder="{{ $isCorporate ? 'Contoh: Business Casual — Navy / White atau Batik Formal' : 'Contoh: Busana Muslim Putih / Earth Tone' }}">
            @error('event_data.details.dress_code') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">Catatan Tambahan Lokasi / Fasilitas (Opsional)</label>
            <textarea wire:model.blur="event_data.details.notes" rows="2" class="w-full px-3.5 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm resize-none" placeholder="{{ $isCorporate ? 'Contoh: Harap membawa kartu identitas / kartu nama untuk registrasi di meja resepsionis.' : 'Contoh: Tersedia area parkir luas dan ruang mushola di lokasi acara.' }}"></textarea>
            @error('event_data.details.notes') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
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
