<div class="space-y-6">
    <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
        <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
            👶 Data Bayi & Orang Tua
        </h2>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Lengkapi profil buah hati, detail kelahiran (opsional), dan nama orang tua.</p>
    </div>

    <!-- Profil Buah Hati -->
    <div class="bg-emerald-50/70 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800/60 rounded-2xl p-4 md:p-5 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h3 class="font-bold text-emerald-900 dark:text-emerald-200 flex items-center gap-2">
                <span class="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center text-white">👶</span>
                Profil Buah Hati
            </h3>

            <!-- Pilihan Jenis Kelamin (juga menyesuaikan aksen lembut tema Aqiqah) -->
            <div class="inline-flex rounded-xl border border-emerald-200 dark:border-emerald-700 bg-white dark:bg-slate-800 p-1">
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="event_data.child.gender" value="male" class="sr-only peer">
                    <span class="px-3 py-1.5 rounded-lg text-xs font-semibold block transition-all text-slate-600 dark:text-slate-300 peer-checked:bg-emerald-600 peer-checked:text-white">
                        👦 Putra
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="event_data.child.gender" value="female" class="sr-only peer">
                    <span class="px-3 py-1.5 rounded-lg text-xs font-semibold block transition-all text-slate-600 dark:text-slate-300 peer-checked:bg-rose-500 peer-checked:text-white">
                        👧 Putri
                    </span>
                </label>
            </div>
        </div>

        <!-- Upload Foto Bayi -->
        <div class="flex flex-col sm:flex-row items-center gap-4 bg-white/80 dark:bg-slate-800/70 rounded-xl p-4 border border-emerald-100 dark:border-slate-700">
            @php $childPhoto = data_get($event_data, 'child.photo'); @endphp
            @if($childPhoto)
                <div class="relative shrink-0">
                    <img src="{{ img_url($childPhoto) }}" alt="Foto Bayi" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md">
                    <button wire:click="removeChildPhoto" type="button" title="Hapus Foto" class="absolute -top-1 -right-1 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center text-xs shadow hover:bg-red-600">✕</button>
                </div>
            @else
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-4xl shadow-md shrink-0">
                    👶
                </div>
            @endif
            <div class="flex-1 text-center sm:text-left">
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Foto Buah Hati (Opsional)</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Ditampilkan pada kartu profil di undangan. Maksimal 5MB (JPG, PNG).</p>
                <label class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg cursor-pointer transition-colors">
                    <input type="file" wire:model="childPhotoUpload" accept="image/*" class="hidden">
                    📷 {{ $childPhoto ? 'Ganti Foto' : 'Upload Foto Bayi' }}
                </label>
                <div wire:loading wire:target="childPhotoUpload" class="mt-2 text-xs text-emerald-600">Mengupload foto...</div>
                @error('childPhotoUpload') <span class="block text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Lengkap Bayi *</label>
                <input wire:model.blur="event_data.child.full_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Muhammad Rayyan Al-Fatih">
                @error('event_data.child.full_name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Panggilan *</label>
                <input wire:model.blur="event_data.child.nickname" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Rayyan">
                @error('event_data.child.nickname') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Keterangan Anak Ke-</label>
                <input wire:model.blur="event_data.child.child_order" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Putra Pertama Dari / Putri Kedua Dari">
            </div>
        </div>

        <!-- Detail Kelahiran (Opsional) -->
        <div class="border-t border-emerald-200/70 dark:border-emerald-800/50 pt-4">
            <h4 class="text-sm font-semibold text-emerald-900 dark:text-emerald-200 mb-3">Detail Kelahiran (Opsional)</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs text-slate-600 dark:text-slate-400 mb-1">Tanggal Lahir</label>
                    <input wire:model.blur="event_data.child.birth_date" type="date" class="w-full px-3.5 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-600 dark:text-slate-400 mb-1">Jam Lahir</label>
                    <input wire:model.blur="event_data.child.birth_time" type="time" class="w-full px-3.5 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-600 dark:text-slate-400 mb-1">Tempat Lahir</label>
                    <input wire:model.blur="event_data.child.birth_place" type="text" class="w-full px-3.5 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm" placeholder="Jakarta">
                </div>
                <div>
                    <label class="block text-xs text-slate-600 dark:text-slate-400 mb-1">Berat Lahir</label>
                    <input wire:model.blur="event_data.child.birth_weight" type="text" class="w-full px-3.5 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm" placeholder="3,2 kg">
                </div>
                <div>
                    <label class="block text-xs text-slate-600 dark:text-slate-400 mb-1">Panjang Lahir</label>
                    <input wire:model.blur="event_data.child.birth_length" type="text" class="w-full px-3.5 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm" placeholder="49 cm">
                </div>
            </div>
        </div>
    </div>

    <!-- Data Orang Tua -->
    <div class="bg-amber-50/70 dark:bg-amber-900/20 border border-amber-100 dark:border-amber-800/50 rounded-2xl p-4 md:p-5 space-y-4">
        <h3 class="font-bold text-amber-900 dark:text-amber-200 flex items-center gap-2">
            <span class="w-8 h-8 bg-amber-500 rounded-lg flex items-center justify-center text-white">👨‍👩‍👦</span>
            Orang Tua & Keluarga
        </h3>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Ayah</label>
                <input wire:model.blur="event_data.parents.father_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Bpk. Ahmad Fauzi">
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Ibu</label>
                <input wire:model.blur="event_data.parents.mother_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Ibu Siti Aisyah">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Catatan Keluarga / Turut Mengundang (Opsional)</label>
                <input wire:model.blur="event_data.parents.family_note" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Turut mengundang segenap keluarga besar">
            </div>
        </div>
    </div>
</div>
