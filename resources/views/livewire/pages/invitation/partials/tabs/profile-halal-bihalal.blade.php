<div class="space-y-6">
    <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
        <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
            🌙 Info Acara Halal Bihalal / Bukber
        </h2>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
            Pilih suasana acara (Halal Bihalal Syawal atau Buka Puasa Bersama Ramadhan), unggah logo/foto keluarga besar atau komunitas, dan lengkapi informasi panitia.
        </p>
    </div>

    <!-- Profil Penyelenggara -->
    <div class="bg-teal-50/70 dark:bg-teal-900/15 border border-teal-200/80 dark:border-teal-800/50 rounded-2xl p-4 md:p-5 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h3 class="font-bold text-teal-950 dark:text-teal-200 flex items-center gap-2">
                <span class="w-8 h-8 bg-teal-700 rounded-lg flex items-center justify-center text-white">🌙</span>
                Identitas Penyelenggara
            </h3>

            <!-- Pilihan Suasana Tema (Adaptif Halal Bihalal Syawal vs Bukber Ramadhan) -->
            <div class="inline-flex flex-wrap rounded-xl border border-teal-200 dark:border-teal-700 bg-white dark:bg-slate-800 p-1 gap-1">
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="event_data.organizer.event_variant" value="halal_bihalal" class="sr-only peer">
                    <span class="px-3 py-1.5 rounded-lg text-xs font-semibold block transition-all text-slate-600 dark:text-slate-300 peer-checked:bg-emerald-800 peer-checked:text-amber-100">
                        🌙 Halal Bihalal (Syawal)
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="event_data.organizer.event_variant" value="bukber" class="sr-only peer">
                    <span class="px-3 py-1.5 rounded-lg text-xs font-semibold block transition-all text-slate-600 dark:text-slate-300 peer-checked:bg-slate-900 peer-checked:text-amber-200">
                        🕌 Buka Puasa Bersama (Ramadhan)
                    </span>
                </label>
            </div>
        </div>
        @error('event_data.organizer.event_variant') <span class="text-rose-500 text-xs block">{{ $message }}</span> @enderror

        <!-- Upload Logo / Foto Komunitas -->
        <div class="flex flex-col sm:flex-row items-center gap-4 bg-white/85 dark:bg-slate-800/80 rounded-xl p-4 border border-teal-100 dark:border-slate-700">
            @php $organizerLogo = data_get($event_data, 'organizer.logo'); @endphp
            @if($organizerLogo)
                <div class="relative shrink-0">
                    <img src="{{ img_url($organizerLogo) }}" alt="Logo atau Foto Penyelenggara" class="w-24 h-24 rounded-2xl object-cover border-4 border-white shadow-md">
                    <button wire:click="removeOrganizerLogo" type="button" title="Hapus Logo / Foto" aria-label="Hapus Logo atau Foto Penyelenggara" class="absolute -top-1 -right-1 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center text-xs shadow hover:bg-red-600 cursor-pointer">✕</button>
                </div>
            @else
                <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-emerald-800 to-teal-600 flex items-center justify-center text-amber-100 text-4xl shadow-md shrink-0">
                    🌙
                </div>
            @endif
            <div class="flex-1 text-center sm:text-left">
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Logo Komunitas / Foto Keluarga Besar (Opsional)</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Ditampilkan pada cover &amp; profil penyelenggara. Maksimal 5MB (JPG, PNG, WebP).</p>
                <label class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold rounded-lg cursor-pointer transition-colors">
                    <input type="file" wire:model="organizerLogoUpload" accept="image/*" class="hidden">
                    📷 {{ $organizerLogo ? 'Ganti Logo / Foto' : 'Upload Logo / Foto' }}
                </label>
                <div wire:loading wire:target="organizerLogoUpload" class="mt-2 text-xs text-teal-700 dark:text-teal-300">Mengupload gambar...</div>
                @error('organizerLogoUpload') <span class="block text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Keluarga Besar / Komunitas / Instansi *</label>
                <input wire:model.blur="event_data.organizer.name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Keluarga Besar Bani Hasyim / Alumni SMAN 1 2016">
                @error('event_data.organizer.name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Panitia / Penyelenggara (Opsional)</label>
                <input wire:model.blur="event_data.organizer.sub_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Panitia Halal Bihalal 1447 H">
                @error('event_data.organizer.sub_name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Tahun Hijriah / Masehi (Opsional)</label>
                <input wire:model.blur="event_data.organizer.hijri_year" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="1447 H / 2026">
                @error('event_data.organizer.hijri_year') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Penceramah / Pengisi Tausiyah (Opsional)</label>
                <input wire:model.blur="event_data.organizer.speaker_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Ust. H. Ahmad Fauzan, Lc.">
                @error('event_data.organizer.speaker_name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Tema / Tagline Silaturahmi (Opsional)</label>
                <input wire:model.blur="event_data.organizer.tagline" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Merajut Silaturahmi, Membuka Pintu Maaf &amp; Keberkahan">
                @error('event_data.organizer.tagline') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Deskripsi Singkat Acara (Opsional)</label>
                <textarea wire:model.blur="event_data.organizer.description" rows="2" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 resize-none" placeholder="Momentum penuh kehangatan untuk saling memaafkan, berbagi cerita, dan mempererat persaudaraan..."></textarea>
                @error('event_data.organizer.description') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    <!-- Kontak Panitia & Catatan Partisipasi -->
    <div class="bg-slate-50 dark:bg-slate-700/40 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 md:p-5 space-y-4">
        <h3 class="font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2 text-sm">
            <span>📞</span> Kontak Panitia &amp; Catatan Partisipasi
        </h3>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Narahubung / Panitia (Opsional)</label>
                <input wire:model.blur="event_data.contact.person_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Rizky Pratama (Panitia)">
                @error('event_data.contact.person_name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nomor WhatsApp Panitia (Opsional)</label>
                <input wire:model.blur="event_data.contact.phone" type="tel" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="081234567890">
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Akan tampil sebagai tombol <strong>Hubungi Panitia (WhatsApp)</strong> di halaman undangan.</p>
                @error('event_data.contact.phone') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Catatan Partisipasi / Tanda Kasih (Opsional)</label>
                <input wire:model.blur="event_data.details.gift_note" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Kehadiran dan doa Bapak/Ibu adalah kebahagiaan bagi kami. Bagi yang berkenan berpartisipasi...">
                @error('event_data.details.gift_note') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>
</div>
