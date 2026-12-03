<div class="space-y-6">
    <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
        <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
            🏢 Profil Instansi &amp; Acara Perusahaan
        </h2>
        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
            Pilih gaya visual korporat, unggah logo perusahaan/instansi, tentukan kategori acara, dan lengkapi kontak Event PIC.
        </p>
    </div>

    <!-- Profil Perusahaan / Instansi -->
    <div class="bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 md:p-5 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h3 class="font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
                <span class="w-8 h-8 bg-slate-900 dark:bg-slate-700 rounded-lg flex items-center justify-center text-white">🏢</span>
                Identitas Instansi
            </h3>

            <!-- Pilihan Gaya Tema (Adaptif Executive Charcoal & Gold vs Corporate Slate & Blue) -->
            <div class="inline-flex flex-wrap rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-900 p-1 gap-1">
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="event_data.organizer.style_preset" value="executive" class="sr-only peer">
                    <span class="px-3 py-1.5 rounded-lg text-xs font-semibold block transition-all text-slate-600 dark:text-slate-300 peer-checked:bg-stone-900 peer-checked:text-amber-200">
                        ✨ Executive (Charcoal &amp; Gold)
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="event_data.organizer.style_preset" value="modern_blue" class="sr-only peer">
                    <span class="px-3 py-1.5 rounded-lg text-xs font-semibold block transition-all text-slate-600 dark:text-slate-300 peer-checked:bg-blue-700 peer-checked:text-white">
                        💼 Corporate (Slate &amp; Blue)
                    </span>
                </label>
            </div>
        </div>
        @error('event_data.organizer.style_preset') <span class="text-rose-500 text-xs block">{{ $message }}</span> @enderror

        <!-- Upload Logo Perusahaan / Instansi -->
        <div class="flex flex-col sm:flex-row items-center gap-4 bg-white dark:bg-slate-900/70 rounded-xl p-4 border border-slate-200/80 dark:border-slate-700">
            @php $organizerLogo = data_get($event_data, 'organizer.logo'); @endphp
            @if($organizerLogo)
                <div class="relative shrink-0">
                    <img src="{{ img_url($organizerLogo) }}" alt="Logo Perusahaan atau Instansi" class="w-24 h-24 rounded-2xl object-contain bg-white border-2 border-slate-200 shadow-sm p-1.5">
                    <button wire:click="removeOrganizerLogo" type="button" title="Hapus Logo" aria-label="Hapus Logo Perusahaan" class="absolute -top-1 -right-1 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center text-xs shadow hover:bg-red-600 cursor-pointer">✕</button>
                </div>
            @else
                <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-700 flex items-center justify-center text-amber-200 text-4xl shadow-sm shrink-0">
                    🏢
                </div>
            @endif
            <div class="flex-1 text-center sm:text-left">
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Logo Perusahaan / Instansi (Opsional)</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Gunakan logo berlatar transparan (PNG) atau persegi agar tampil tajam di cover undangan. Maksimal 5MB.</p>
                <label class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-slate-900 hover:bg-slate-800 dark:bg-slate-700 dark:hover:bg-slate-600 text-white text-xs font-semibold rounded-lg cursor-pointer transition-colors">
                    <input type="file" wire:model="organizerLogoUpload" accept="image/*" class="hidden">
                    📷 {{ $organizerLogo ? 'Ganti Logo Instansi' : 'Upload Logo Instansi' }}
                </label>
                <div wire:loading wire:target="organizerLogoUpload" class="mt-2 text-xs text-slate-600 dark:text-slate-300">Mengupload logo...</div>
                @error('organizerLogoUpload') <span class="block text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Perusahaan / Instansi *</label>
                <input wire:model.blur="event_data.organizer.name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="PT Nusantara Digital Indonesia">
                @error('event_data.organizer.name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Divisi / Unit Penyelenggara (Opsional)</label>
                <input wire:model.blur="event_data.organizer.sub_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="People &amp; Culture Division / Corporate Communications">
                @error('event_data.organizer.sub_name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Kategori Acara (Opsional)</label>
                <input wire:model.blur="event_data.organizer.event_category" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Annual Gathering / Seminar / Workshop / Product Launch">
                @error('event_data.organizer.event_category') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Tema / Tagline Acara (Opsional)</label>
                <input wire:model.blur="event_data.organizer.tagline" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Innovate Together, Grow Stronger">
                @error('event_data.organizer.tagline') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Ringkasan / Deskripsi Acara (Opsional)</label>
                <textarea wire:model.blur="event_data.organizer.description" rows="2" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 resize-none" placeholder="Forum tahunan yang mempertemukan seluruh tim, mitra strategis, dan pemangku kepentingan..."></textarea>
                @error('event_data.organizer.description') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Catatan Registrasi Peserta (Opsional)</label>
                <textarea wire:model.blur="event_data.organizer.registration_note" rows="2" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 resize-none" placeholder="Mohon konfirmasi kehadiran paling lambat H-3 melalui formulir RSVP di bawah ini."></textarea>
                @error('event_data.organizer.registration_note') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    <!-- Kontak Event PIC -->
    <div class="bg-slate-50 dark:bg-slate-700/40 border border-slate-200 dark:border-slate-700 rounded-2xl p-4 md:p-5 space-y-4">
        <h3 class="font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2 text-sm">
            <span>📞</span> Kontak Event PIC / Narahubung
        </h3>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nama Event PIC / Narahubung (Opsional)</label>
                <input wire:model.blur="event_data.contact.person_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Dina Kartika (Event PIC)">
                @error('event_data.contact.person_name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm text-slate-700 dark:text-slate-300 font-medium mb-1">Nomor WhatsApp PIC (Opsional)</label>
                <input wire:model.blur="event_data.contact.phone" type="tel" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="081198765432">
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Tampil sebagai tombol <strong>Hubungi Event PIC (WhatsApp)</strong> pada halaman undangan.</p>
                @error('event_data.contact.phone') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="rounded-xl bg-blue-50/70 dark:bg-slate-800 border border-blue-200/70 dark:border-slate-600 px-3.5 py-2.5 text-xs text-slate-600 dark:text-slate-300">
            <strong class="text-slate-800 dark:text-slate-100">Info B2B:</strong> Bagian Tanda Kasih / Rekening dinonaktifkan secara default agar undangan tetap formal &amp; profesional. Anda tetap dapat mengaktifkannya kapan saja di tab <strong>Settings</strong> bila diperlukan (misal untuk donasi CSR atau registrasi).
        </div>
    </div>
</div>
