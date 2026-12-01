<div class="space-y-6">
    <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
        <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
            🎓 Profil Wisudawan / Wisudawati
        </h2>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
            Lengkapi data kelulusan, gelar akademik, kampus, program studi, dan pesan syukur untuk dibagikan kepada keluarga &amp; sahabat.
        </p>
    </div>

    <!-- Profil Wisuda -->
    <div class="bg-sky-50/70 dark:bg-sky-900/15 border border-sky-200/80 dark:border-sky-800/50 rounded-2xl p-4 md:p-5 space-y-5">
        <h3 class="font-bold text-sky-950 dark:text-sky-200 flex items-center gap-2">
            <span class="w-8 h-8 bg-sky-700 rounded-lg flex items-center justify-center text-white">🎓</span>
            Data Akademik &amp; Profil
        </h3>

        <!-- Upload Foto Toga -->
        <div class="flex flex-col sm:flex-row items-center gap-4 bg-white/85 dark:bg-slate-800/80 rounded-xl p-4 border border-sky-100 dark:border-slate-700">
            @php $celebrantPhoto = data_get($event_data, 'celebrant.photo'); @endphp
            @if($celebrantPhoto)
                <div class="relative shrink-0">
                    <img src="{{ img_url($celebrantPhoto) }}" alt="Foto Wisuda" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md">
                    <button wire:click="removeCelebrantPhoto" type="button" title="Hapus Foto" class="absolute -top-1 -right-1 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center text-xs shadow hover:bg-red-600">✕</button>
                </div>
            @else
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-slate-800 to-sky-700 flex items-center justify-center text-white text-4xl shadow-md shrink-0">
                    🎓
                </div>
            @endif
            <div class="flex-1 text-center sm:text-left">
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Foto Wisuda / Toga (Opsional)</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Ditampilkan pada kartu profil wisudawan. Maksimal 5MB (JPG, PNG).</p>
                <label class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-sky-700 hover:bg-sky-800 text-white text-xs font-semibold rounded-lg cursor-pointer transition-colors">
                    <input type="file" wire:model="celebrantPhotoUpload" accept="image/*" class="hidden">
                    📷 {{ $celebrantPhoto ? 'Ganti Foto' : 'Upload Foto Wisuda' }}
                </label>
                <div wire:loading wire:target="celebrantPhotoUpload" class="mt-2 text-xs text-sky-600">Mengupload foto...</div>
                @error('celebrantPhotoUpload') <span class="block text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Lengkap (Beserta Gelar) *</label>
                <input wire:model.blur="event_data.celebrant.full_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Nadia Azzahra, S.Kom">
                @error('event_data.celebrant.full_name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Panggilan *</label>
                <input wire:model.blur="event_data.celebrant.nickname" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Nadia">
                @error('event_data.celebrant.nickname') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Gelar Akademik (Opsional)</label>
                <input wire:model.blur="event_data.celebrant.degree" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Sarjana Komputer (S.Kom)">
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Universitas / Institusi (Opsional)</label>
                <input wire:model.blur="event_data.celebrant.institution" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Universitas Indonesia">
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Fakultas (Opsional)</label>
                <input wire:model.blur="event_data.celebrant.faculty" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Fakultas Ilmu Komputer">
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Program Studi / Jurusan (Opsional)</label>
                <input wire:model.blur="event_data.celebrant.major" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Sistem Informasi">
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Angkatan / Tahun (Opsional)</label>
                <input wire:model.blur="event_data.celebrant.class_year" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Angkatan 2022">
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Predikat Kelulusan (Opsional)</label>
                <input wire:model.blur="event_data.celebrant.honor" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Cum Laude / Dengan Pujian">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Pesan Syukur Singkat</label>
                <textarea wire:model.blur="event_data.celebrant.bio" rows="2" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 resize-none" placeholder="Alhamdulillah, sebuah bab perjuangan telah usai..."></textarea>
            </div>
        </div>
    </div>

    <!-- Keluarga & Catatan -->
    <div class="bg-slate-50 dark:bg-slate-700/40 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 md:p-5 space-y-4">
        <h3 class="font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2 text-sm">
            <span>👨‍👩‍👧</span> Keluarga &amp; Catatan Apresiasi
        </h3>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Keluarga / Orang Tua (Opsional)</label>
                <input wire:model.blur="event_data.host.name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Keluarga Bpk. Darmawan & Ibu Lestari">
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Catatan Turut Mengundang (Opsional)</label>
                <input wire:model.blur="event_data.host.note" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Dengan penuh syukur mengundang Bapak/Ibu & Sahabat">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Catatan Tanda Kasih Digital (Opsional)</label>
                <input wire:model.blur="event_data.details.gift_note" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Doa dan kehadiran Anda adalah apresiasi terindah bagi kami.">
            </div>
        </div>
    </div>
</div>
