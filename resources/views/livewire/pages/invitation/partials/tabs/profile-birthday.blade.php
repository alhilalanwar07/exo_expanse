<div class="space-y-6">
    <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
        <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
            🎂 Profil Ulang Tahun
        </h2>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
            Lengkapi data yang berulang tahun, pilih suasana tema (Elegant untuk Sweet 17/Dewasa atau Playful untuk Anak), dan tambahkan pesan singkat.
        </p>
    </div>

    <!-- Profil Celebrant -->
    <div class="bg-amber-50/70 dark:bg-amber-900/15 border border-amber-200/80 dark:border-amber-800/50 rounded-2xl p-4 md:p-5 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h3 class="font-bold text-amber-950 dark:text-amber-200 flex items-center gap-2">
                <span class="w-8 h-8 bg-amber-500 rounded-lg flex items-center justify-center text-white">🎂</span>
                Data Utama
            </h3>

            <!-- Pilihan Suasana Tema (Adaptif Elegant vs Playful) -->
            <div class="inline-flex rounded-xl border border-amber-200 dark:border-amber-700 bg-white dark:bg-slate-800 p-1">
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="event_data.celebrant.style_preset" value="elegant" class="sr-only peer">
                    <span class="px-3 py-1.5 rounded-lg text-xs font-semibold block transition-all text-slate-600 dark:text-slate-300 peer-checked:bg-stone-900 peer-checked:text-amber-200">
                        ✨ Elegant (Sweet 17 / Dewasa)
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="event_data.celebrant.style_preset" value="playful" class="sr-only peer">
                    <span class="px-3 py-1.5 rounded-lg text-xs font-semibold block transition-all text-slate-600 dark:text-slate-300 peer-checked:bg-rose-500 peer-checked:text-white">
                        🎈 Playful (Anak / Ceria)
                    </span>
                </label>
            </div>
        </div>

        <!-- Upload Foto Celebrant -->
        <div class="flex flex-col sm:flex-row items-center gap-4 bg-white/85 dark:bg-slate-800/80 rounded-xl p-4 border border-amber-100 dark:border-slate-700">
            @php $celebrantPhoto = data_get($event_data, 'celebrant.photo'); @endphp
            @if($celebrantPhoto)
                <div class="relative shrink-0">
                    <img src="{{ img_url($celebrantPhoto) }}" alt="Foto Profil Ulang Tahun" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md">
                    <button wire:click="removeCelebrantPhoto" type="button" title="Hapus Foto" class="absolute -top-1 -right-1 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center text-xs shadow hover:bg-red-600">✕</button>
                </div>
            @else
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-amber-400 to-rose-500 flex items-center justify-center text-white text-4xl shadow-md shrink-0">
                    🎂
                </div>
            @endif
            <div class="flex-1 text-center sm:text-left">
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Foto Profil (Opsional)</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Ditampilkan di halaman profil undangan. Maksimal 5MB (JPG, PNG).</p>
                <label class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-lg cursor-pointer transition-colors">
                    <input type="file" wire:model="celebrantPhotoUpload" accept="image/*" class="hidden">
                    📷 {{ $celebrantPhoto ? 'Ganti Foto' : 'Upload Foto' }}
                </label>
                <div wire:loading wire:target="celebrantPhotoUpload" class="mt-2 text-xs text-amber-600">Mengupload foto...</div>
                @error('celebrantPhotoUpload') <span class="block text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Lengkap *</label>
                <input wire:model.blur="event_data.celebrant.full_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Aurelia Putri Nabila">
                @error('event_data.celebrant.full_name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Panggilan *</label>
                <input wire:model.blur="event_data.celebrant.nickname" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Aurel">
                @error('event_data.celebrant.nickname') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Usia Ke- (Opsional)</label>
                <input wire:model.blur="event_data.celebrant.age" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="17 / 1 / 25">
                @error('event_data.celebrant.age') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Label Perayaan (Opsional)</label>
                <input wire:model.blur="event_data.celebrant.age_label" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Sweet 17th / 1st Birthday / Turning 25">
                @error('event_data.celebrant.age_label') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Pesan / Bio Singkat</label>
                <textarea wire:model.blur="event_data.celebrant.bio" rows="2" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 resize-none" placeholder="Bersyukur atas usia baru penuh kebahagiaan bersama sahabat & keluarga..."></textarea>
            </div>
        </div>
    </div>

    <!-- Penyelenggara & Catatan -->
    <div class="bg-slate-50 dark:bg-slate-700/40 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 md:p-5 space-y-4">
        <h3 class="font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2 text-sm">
            <span>🎉</span> Keluarga / Host &amp; Catatan Tanda Kasih
        </h3>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Keluarga / Host (Opsional)</label>
                <input wire:model.blur="event_data.host.name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Keluarga Bpk. Hendra & Ibu Maya">
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Catatan Turut Mengundang (Opsional)</label>
                <input wire:model.blur="event_data.host.note" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Turut mengundang sahabat & keluarga tercinta">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Catatan Kado / Amplop Digital (Opsional)</label>
                <input wire:model.blur="event_data.details.gift_note" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Kehadiran & doa terbaik kalian adalah kado terindah...">
            </div>
        </div>
    </div>
</div>
