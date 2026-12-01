<div class="space-y-6">
    <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
        <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
            ✨ Data Anak Khitan & Orang Tua
        </h2>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Lengkapi profil putra tercinta yang dikhitan beserta nama kedua orang tua.</p>
    </div>

    <!-- Profil Anak Khitan -->
    <div class="bg-indigo-50/70 dark:bg-indigo-900/20 border border-indigo-100 dark:border-indigo-800/60 rounded-2xl p-4 md:p-5 space-y-5">
        <h3 class="font-bold text-indigo-900 dark:text-indigo-200 flex items-center gap-2">
            <span class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white">✨</span>
            Profil Putra Khitan
        </h3>

        <!-- Upload Foto Anak -->
        <div class="flex flex-col sm:flex-row items-center gap-4 bg-white/80 dark:bg-slate-800/70 rounded-xl p-4 border border-indigo-100 dark:border-slate-700">
            @php $childPhoto = data_get($event_data, 'child.photo'); @endphp
            @if($childPhoto)
                <div class="relative shrink-0">
                    <img src="{{ img_url($childPhoto) }}" alt="Foto Anak" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md">
                    <button wire:click="removeChildPhoto" type="button" title="Hapus Foto" class="absolute -top-1 -right-1 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center text-xs shadow hover:bg-red-600">✕</button>
                </div>
            @else
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-emerald-600 to-teal-700 flex items-center justify-center text-white text-4xl shadow-md shrink-0">
                    ✨
                </div>
            @endif
            <div class="flex-1 text-center sm:text-left">
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Foto Putra Khitan (Opsional)</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Ditampilkan pada kartu profil di undangan. Maksimal 5MB (JPG, PNG).</p>
                <label class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg cursor-pointer transition-colors">
                    <input type="file" wire:model="childPhotoUpload" accept="image/*" class="hidden">
                    📷 {{ $childPhoto ? 'Ganti Foto' : 'Upload Foto Anak' }}
                </label>
                <div wire:loading wire:target="childPhotoUpload" class="mt-2 text-xs text-indigo-600">Mengupload foto...</div>
                @error('childPhotoUpload') <span class="block text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Lengkap Putra *</label>
                <input wire:model.blur="event_data.child.full_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Arkanza Pratama Putra">
                @error('event_data.child.full_name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Panggilan *</label>
                <input wire:model.blur="event_data.child.nickname" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Arkanza">
                @error('event_data.child.nickname') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Keterangan Putra Ke-</label>
                <input wire:model.blur="event_data.child.child_order" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Putra Pertama Dari">
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Usia / Keterangan Singkat (Opsional)</label>
                <input wire:model.blur="event_data.child.age" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="9 Tahun">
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
                <input wire:model.blur="event_data.parents.father_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Bpk. Hendra Pratama">
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Ibu</label>
                <input wire:model.blur="event_data.parents.mother_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Ibu Rahmawati">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Catatan Keluarga / Turut Mengundang (Opsional)</label>
                <input wire:model.blur="event_data.parents.family_note" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Turut mengundang segenap keluarga besar">
            </div>
        </div>
    </div>
</div>
