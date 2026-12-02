@php
    $invType = $invitation->invitationType();
@endphp

<div
    class="max-w-4xl mx-auto"
    x-data="{
        toast: { show: false, message: '', type: 'success', timer: null },
        copiedKey: null,
        showToast(message, type = 'success') {
            clearTimeout(this.toast.timer);
            this.toast.message = message;
            this.toast.type = type;
            this.toast.show = true;
            this.toast.timer = setTimeout(() => { this.toast.show = false; }, 3000);
        },
        async copyText(text, key, successMessage) {
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(text);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.setAttribute('readonly', '');
                    ta.style.position = 'fixed';
                    ta.style.left = '-9999px';
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                }
                this.copiedKey = key;
                setTimeout(() => { if (this.copiedKey === key) this.copiedKey = null; }, 1800);
                if (successMessage) {
                    this.showToast(successMessage, 'success');
                }
            } catch (e) {
                this.showToast('Gagal menyalin ke clipboard.', 'error');
            }
        },
        async shareLink(title, url) {
            if (navigator.share) {
                try {
                    await navigator.share({ title, url });
                } catch (e) {}
            } else {
                this.copyText(url, 'share-fallback', 'Link undangan disalin ke clipboard.');
            }
        }
    }"
    x-on:toast.window="showToast($event.detail.message, $event.detail.type || 'success')"
>
    <x-toast-notification />

    {{-- Top Breadcrumb & Workspace Header --}}
    <div class="mb-7">
        <a
            href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 transition-colors mb-4"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Dashboard
        </a>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="min-w-0">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
                        Sebar Undangan
                    </h1>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $invType->badgeClasses() }}">
                        <span aria-hidden="true">{{ $invType->emoji() }}</span>
                        <span>{{ $invType->label() }}</span>
                    </span>
                </div>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1 truncate">
                    Buat tautan nama tamu personal dan kirim pesan WhatsApp atau DM Instagram dengan cepat.
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a
                    href="{{ route('invitations.edit', $invitation->id) }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Edit</span>
                </a>
                <a
                    href="{{ $this->baseUrl }}"
                    target="_blank"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold bg-slate-900 dark:bg-white text-white dark:text-slate-900 hover:opacity-90 transition-opacity"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span>Lihat</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Invitation Summary Card --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-5 sm:p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
                @if($invitation->cover_image)
                    <img src="{{ img_url($invitation->cover_image) }}" alt="{{ $invitation->title }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border border-slate-200 dark:border-slate-700 shrink-0">
                @elseif($invitation->theme?->protected_thumbnail)
                    <img src="{{ $invitation->theme->protected_thumbnail }}" alt="{{ $invitation->title }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover object-top border border-slate-200 dark:border-slate-700 shrink-0">
                @else
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center shrink-0">
                        <span class="text-3xl" aria-hidden="true">{{ $invType->emoji() }}</span>
                    </div>
                @endif
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white truncate">{{ $invitation->title }}</h2>
                        @if($invitation->theme)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                {{ $invitation->theme->name }}
                            </span>
                        @endif
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm mt-0.5">
                        {{ $invitation->event_date?->translatedFormat('l, d F Y') ?? 'Tanggal acara belum diset' }}
                    </p>
                    <a href="{{ $this->baseUrl }}" target="_blank" class="text-rose-600 dark:text-rose-400 hover:underline text-xs sm:text-sm mt-1 inline-flex items-center gap-1 break-all font-medium">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        <span>{{ $this->baseUrl }}</span>
                    </a>
                </div>
            </div>

            <button
                type="button"
                id="sebar-copy-base-url"
                @click="copyText(@js($this->baseUrl), 'base-url', 'Link utama undangan disalin!')"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors shrink-0 cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                <span x-show="copiedKey !== 'base-url'">Salin Link Utama</span>
                <span x-show="copiedKey === 'base-url'" x-cloak class="text-emerald-600 dark:text-emerald-400">Tersalin ✓</span>
            </button>
        </div>
    </div>

    {{-- Step 1: Add Recipients --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-5 sm:p-6 mb-6">
        <div class="flex items-center justify-between gap-3 mb-5">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-rose-50 dark:bg-rose-900/30 border border-rose-200/80 dark:border-rose-800 text-rose-600 dark:text-rose-400 flex items-center justify-center text-sm font-bold shrink-0">
                    1
                </span>
                <div>
                    <h3 class="font-bold text-slate-900 dark:text-white">Tambah Daftar Penerima</h3>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">Ketik nama tamu lalu tekan Enter atau muat dari daftar tamu tersimpan.</p>
                </div>
            </div>
            @if(count($recipients) > 0)
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 shrink-0">
                    {{ count($recipients) }} tamu
                </span>
            @endif
        </div>

        {{-- Search Recipients --}}
        @if(count($recipients) > 5)
            <div class="mb-4 relative">
                <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="searchRecipient"
                    class="w-full pl-10 pr-9 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50/70 dark:bg-slate-800 text-slate-800 dark:text-white placeholder-slate-400 text-sm focus:bg-white dark:focus:bg-slate-900 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500"
                    placeholder="Cari nama penerima..."
                >
                @if($searchRecipient)
                    <button type="button" wire:click="$set('searchRecipient', '')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                @endif
            </div>
        @endif

        {{-- Recipient Tags --}}
        <div class="space-y-4 mb-5">
            @forelse($this->groupedRecipients as $date => $group)
                <div class="rounded-xl bg-slate-50/80 dark:bg-slate-800/50 border border-slate-200/70 dark:border-slate-700/70 p-3.5">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            {{ \Carbon\Carbon::parse($date)->translatedFormat('d M Y') }}
                            <span class="font-normal">({{ count($group) }} penerima)</span>
                        </span>
                        <button
                            type="button"
                            wire:click="removeByDate('{{ $date }}')"
                            wire:confirm="Hapus semua penerima tanggal {{ \Carbon\Carbon::parse($date)->translatedFormat('d M Y') }}?"
                            class="text-xs text-rose-600 dark:text-rose-400 hover:underline font-medium inline-flex items-center gap-1 cursor-pointer"
                        >
                            Hapus grup
                        </button>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($group as $item)
                            <span class="inline-flex items-center gap-2 pl-3.5 pr-2 py-1.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 rounded-full text-sm font-medium shadow-xs">
                                <span>{{ $item['name'] }}</span>
                                @if($this->isExistingGuest($item['name']))
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" title="Sudah ada di daftar tamu">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @endif
                                <button
                                    type="button"
                                    wire:click="removeRecipient({{ $item['index'] }})"
                                    aria-label="Hapus {{ $item['name'] }}"
                                    class="w-5 h-5 rounded-full text-slate-400 hover:bg-rose-50 dark:hover:bg-rose-900/30 hover:text-rose-600 flex items-center justify-center transition-colors cursor-pointer"
                                >
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </span>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 px-4 py-5 text-center text-sm text-slate-500 dark:text-slate-400">
                    Belum ada nama penerima. Ketik nama tamu pertama di kolom bawah.
                </div>
            @endforelse
        </div>

        {{-- Add Input --}}
        <div class="flex flex-col sm:flex-row gap-2.5">
            <input
                type="text"
                wire:model.live="newRecipient"
                wire:keydown.enter="addRecipient"
                class="flex-1 px-4 py-3 border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-50/70 dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-sm focus:bg-white dark:focus:bg-slate-900 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500"
                placeholder="Contoh: Bpk. Budi & Ibu Sari (tekan Enter)"
            >
            <button
                type="button"
                wire:click="addRecipient"
                class="inline-flex items-center justify-center gap-1.5 px-5 py-3 bg-gradient-to-r from-rose-500 to-amber-500 text-white text-sm font-semibold rounded-xl hover:brightness-105 transition-all shadow-sm shadow-rose-500/20 cursor-pointer shrink-0"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah</span>
            </button>
        </div>

        {{-- Load Existing Guests --}}
        @if($invitation->guests()->count() > 0)
            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                <button
                    type="button"
                    wire:click="loadExistingGuests"
                    class="inline-flex items-center gap-2 px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 rounded-xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                >
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>Muat dari Daftar Tamu ({{ $invitation->guests()->count() }} tamu)</span>
                </button>
            </div>
        @endif
    </section>

    {{-- Step 2: Message Template & WhatsApp Bubble Preview --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-5 sm:p-6 mb-6">
        <div class="flex items-center gap-3 mb-5">
            <span class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-900/30 border border-amber-200/80 dark:border-amber-800 text-amber-700 dark:text-amber-300 flex items-center justify-center text-sm font-bold shrink-0">
                2
            </span>
            <div>
                <h3 class="font-bold text-slate-900 dark:text-white">Pilih Gaya Pesan Undangan</h3>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">Teks otomatis menyesuaikan judul dan jadwal acara Anda.</p>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2.5">
            @foreach($this->templates as $template)
                <label class="cursor-pointer" wire:key="template-{{ $template->id }}">
                    <input
                        type="radio"
                        name="selectedTemplate"
                        wire:model.live="selectedTemplateId"
                        value="{{ $template->id }}"
                        class="sr-only peer"
                    >
                    <div class="p-3.5 rounded-xl border transition-all text-center peer-checked:border-rose-500 peer-checked:bg-rose-50/80 dark:peer-checked:bg-rose-900/20 peer-checked:ring-1 peer-checked:ring-rose-500 border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600">
                        <span class="text-xl block mb-1.5">{{ $template->icon }}</span>
                        <span class="text-xs font-semibold text-slate-700 dark:text-slate-200 block truncate">{{ $template->name }}</span>
                    </div>
                </label>
            @endforeach
        </div>

        {{-- WhatsApp Bubble Preview --}}
        @if($this->selectedTemplate)
            <div id="sebar-wa-preview" class="mt-5 rounded-2xl border border-emerald-200/80 dark:border-emerald-900/60 bg-emerald-50/60 dark:bg-emerald-950/30 p-4 sm:p-5">
                <div class="flex items-center justify-between gap-2 mb-2.5">
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Pratinjau Pesan WhatsApp
                    </span>
                    <span class="text-[11px] text-slate-500 dark:text-slate-400">{{ $this->selectedTemplate->name }}</span>
                </div>
                <div class="rounded-2xl rounded-tl-sm bg-white dark:bg-slate-900 border border-emerald-200/70 dark:border-slate-800 p-4 shadow-xs">
                    <pre class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 whitespace-pre-wrap font-sans leading-relaxed">{{ $this->getMessagePreview() }}</pre>
                </div>
            </div>
        @endif
    </section>

    {{-- Step 3: Generate & Save --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-5 sm:p-6 mb-6">
        <div class="flex items-center gap-3 mb-5">
            <span class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200/80 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 flex items-center justify-center text-sm font-bold shrink-0">
                3
            </span>
            <div>
                <h3 class="font-bold text-slate-900 dark:text-white">Generate &amp; Bagikan</h3>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">Hasilkan tautan khusus per tamu lalu kirim via WhatsApp atau salin untuk DM.</p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <button
                type="button"
                id="sebar-generate-btn"
                wire:click="generateLinks"
                class="flex-1 py-3.5 px-5 bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-sm font-semibold rounded-xl hover:brightness-105 transition-all shadow-md shadow-emerald-600/20 inline-flex items-center justify-center gap-2 cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                <span>Generate Link Personal</span>
            </button>
            @if(count($recipients) > 0)
                <button
                    type="button"
                    wire:click="saveToGuestList"
                    class="px-5 py-3.5 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-sm font-semibold rounded-xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors inline-flex items-center justify-center gap-2 cursor-pointer"
                    title="Simpan ke daftar tamu permanen"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    <span>Simpan ke Daftar Tamu</span>
                </button>
            @endif
        </div>
    </section>

    {{-- Generated Personal Links --}}
    @if($linksGenerated && count($recipients) > 0)
        <section id="sebar-generated-links" class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
            <div class="bg-[#121114] text-white px-5 sm:px-6 py-4 flex items-center justify-between gap-3">
                <div>
                    <h3 class="font-bold text-base sm:text-lg">Link Personal Siap Dikirim</h3>
                    <p class="text-stone-400 text-xs sm:text-sm">{{ count($recipients) }} penerima siap dibagikan</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-amber-200 border border-white/15">
                    {{ $invType->label() }}
                </span>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($this->groupedRecipients as $date => $group)
                    <div class="px-5 sm:px-6 py-2.5 bg-slate-50 dark:bg-slate-800/50">
                        <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            {{ \Carbon\Carbon::parse($date)->translatedFormat('d M Y') }} — {{ count($group) }} penerima
                        </span>
                    </div>

                    @foreach($group as $item)
                        @php
                            $rowKey = 'row-'.$item['index'];
                            $personalUrl = $this->getPersonalUrl($item['name']);
                            $personalMessage = $this->getPersonalMessage($item['name']);
                        @endphp
                        <div class="p-4 sm:p-5 hover:bg-slate-50/70 dark:hover:bg-slate-800/30 transition-colors">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="text-[11px] uppercase tracking-wider font-semibold text-slate-400">Kepada</p>
                                    <div class="mt-0.5 flex items-center gap-2 flex-wrap">
                                        <p class="text-base font-bold text-slate-900 dark:text-white">{{ $item['name'] }}</p>
                                        @if($this->isExistingGuest($item['name']))
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-[11px] font-semibold rounded-full border border-emerald-200 dark:border-emerald-800">
                                                Tersimpan
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">{{ $personalUrl }}</p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    <button
                                        type="button"
                                        @click="copyText(@js($personalUrl), @js($rowKey.'-url'), 'Link personal disalin!')"
                                        class="px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors inline-flex items-center gap-1.5 cursor-pointer"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                        <span x-show="copiedKey !== @js($rowKey.'-url')">Salin Link</span>
                                        <span x-show="copiedKey === @js($rowKey.'-url')" x-cloak class="text-emerald-600 dark:text-emerald-400">Tersalin ✓</span>
                                    </button>

                                    <button
                                        type="button"
                                        @click="copyText(@js($personalMessage), @js($rowKey.'-msg'), 'Pesan & link siap di-paste ke DM!')"
                                        class="px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors inline-flex items-center gap-1.5 cursor-pointer"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        <span x-show="copiedKey !== @js($rowKey.'-msg')">Salin Pesan</span>
                                        <span x-show="copiedKey === @js($rowKey.'-msg')" x-cloak class="text-emerald-600 dark:text-emerald-400">Tersalin ✓</span>
                                    </button>

                                    <a
                                        href="{{ $this->getWhatsAppUrl($item['name']) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors inline-flex items-center gap-1.5 shadow-sm shadow-emerald-600/20"
                                    >
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                        </svg>
                                        <span>Kirim WA</span>
                                    </a>

                                    <button
                                        type="button"
                                        @click="shareLink(@js($invitation->title), @js($personalUrl))"
                                        class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                                        title="Bagikan via aplikasi lain"
                                        aria-label="Bagikan tautan {{ $item['name'] }}"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>
        </section>

        <div class="mt-5 p-4 bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-900/60 rounded-2xl text-xs sm:text-sm text-amber-800 dark:text-amber-300">
            <strong>Tips:</strong> Daftar penerima di halaman ini bersifat sementara. Klik <strong>Simpan ke Daftar Tamu</strong> bila ingin menyimpannya permanen.
        </div>
    @endif
</div>
