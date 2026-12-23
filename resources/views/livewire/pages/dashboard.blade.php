<div x-data="{
        toast: { show: false, message: '', type: 'success', timer: null },
        showToast(message, type = 'success') {
            clearTimeout(this.toast.timer);
            this.toast.message = message;
            this.toast.type = type;
            this.toast.show = true;
            this.toast.timer = setTimeout(() => { this.toast.show = false; }, 3000);
        },
        async copyShareMessage(message) {
            const normalizedMessage = String(message ?? '').replace(/\r\n?/g, '\n');
            if (!normalizedMessage) {
                this.showToast('Pesan undangan tidak tersedia.', 'error');
                return;
            }
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(normalizedMessage);
                } else {
                    const textarea = document.createElement('textarea');
                    textarea.value = normalizedMessage;
                    textarea.setAttribute('readonly', '');
                    textarea.style.position = 'fixed';
                    textarea.style.left = '-9999px';
                    document.body.appendChild(textarea);
                    textarea.focus();
                    textarea.select();
                    textarea.setSelectionRange(0, textarea.value.length);
                    const copied = document.execCommand('copy');
                    document.body.removeChild(textarea);
                    if (!copied) {
                        throw new Error('Copy command failed');
                    }
                }
                this.showToast('Pesan undangan disalin! Tinggal Paste di DM Instagram.', 'success');
            } catch (e) {
                this.showToast('Gagal menyalin pesan. Silakan salin secara manual.', 'error');
            }
        }
     }"
     x-on:toast.window="showToast($event.detail.message, $event.detail.type || 'success')">

    <x-toast-notification />

    {{-- Header --}}
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Dashboard</h1>
            <p class="text-slate-600 dark:text-slate-400 mt-1">
                Kelola seluruh undangan digital Pernikahan, Ulang Tahun, Aqiqah, Khitanan, dan Wisuda Anda
            </p>
        </div>
        <a
            href="{{ route('invitations.new') }}"
            id="dashboard-create-cta"
            class="w-full md:w-auto inline-flex justify-center items-center gap-2 px-6 py-3 bg-gradient-to-r from-rose-500 to-amber-500 text-white font-semibold rounded-xl hover:brightness-105 transition-all shadow-lg shadow-rose-500/20"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Buat Undangan Baru
        </a>
    </div>

    {{-- Aggregate Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mb-8">
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 bg-rose-50 dark:bg-rose-900/25 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ $stats['total_invitations'] }}</div>
                    <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 truncate">Total Undangan</div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 bg-blue-50 dark:bg-blue-900/25 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ $stats['total_guests'] }}</div>
                    <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 truncate">Total Tamu</div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 bg-emerald-50 dark:bg-emerald-900/25 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ $stats['total_confirmed'] }}</div>
                    <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 truncate">Tamu Hadir</div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 shadow-sm border border-slate-200 dark:border-slate-800">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 bg-amber-50 dark:bg-amber-900/25 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ $stats['total_wishes'] }}</div>
                    <div class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 truncate">Total Ucapan</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick-Access Strip for Available Event Types --}}
    <section id="dashboard-quick-types" aria-label="Akses cepat jenis undangan" class="mb-8">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                Buat Cepat Berdasarkan Jenis Acara
            </h2>
            <a href="{{ route('invitations.new') }}" class="text-xs font-semibold text-rose-600 dark:text-rose-400 hover:underline">
                Lihat semua jenis →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($availableTypes as $eventType)
                @php $tCount = $themeCountsByType[$eventType->value] ?? 0; @endphp
                <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 flex items-center justify-between gap-3 shadow-sm hover:border-slate-300 dark:hover:border-slate-700 transition-colors">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-11 h-11 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-2xl shrink-0">
                            <span aria-hidden="true">{{ $eventType->emoji() }}</span>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $eventType->label() }}</h3>
                                @if($eventType->isNewFeature())
                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 shrink-0">
                                        Baru
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $tCount }} tema aktif</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <a
                            href="{{ route('invitation.demo', ['type' => $eventType->value]) }}"
                            target="_blank"
                            id="dashboard-quick-demo-{{ $eventType->value }}"
                            class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors"
                        >
                            Demo
                        </a>
                        <a
                            href="{{ route('invitations.create', ['type' => $eventType->value]) }}"
                            id="dashboard-quick-create-{{ $eventType->value }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold text-white bg-slate-900 dark:bg-white dark:text-slate-900 hover:bg-rose-600 dark:hover:bg-rose-500 dark:hover:text-white transition-colors"
                        >
                            Buat
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Invitations List --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Undangan Saya</h2>

                @if($stats['total_invitations'] > 0)
                    <div class="relative w-full sm:w-72">
                        <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            id="dashboard-search-input"
                            type="text"
                            wire:model.live.debounce.250ms="search"
                            placeholder="Cari judul atau link undangan..."
                            class="w-full pl-9 pr-8 py-2 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-rose-500/30 focus:border-rose-400"
                        >
                        @if($search !== '')
                            <button
                                type="button"
                                wire:click="$set('search', '')"
                                aria-label="Hapus pencarian"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Event Type Filter Pills --}}
            @if($stats['total_invitations'] > 0)
                <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter undangan berdasarkan jenis acara">
                    <button
                        type="button"
                        id="dashboard-filter-all"
                        wire:click="setTypeFilter('all')"
                        @class([
                            'inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all border cursor-pointer',
                            'bg-slate-900 dark:bg-white text-white dark:text-slate-900 border-slate-900 dark:border-white' => $typeFilter === 'all',
                            'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-slate-300' => $typeFilter !== 'all',
                        ])
                    >
                        <span>Semua</span>
                        <span class="opacity-75">({{ $typeCounts['all'] ?? 0 }})</span>
                    </button>

                    @foreach($availableTypes as $filterType)
                        <button
                            type="button"
                            id="dashboard-filter-{{ $filterType->value }}"
                            wire:click="setTypeFilter('{{ $filterType->value }}')"
                            @class([
                                'inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all border cursor-pointer',
                                'bg-rose-600 text-white border-rose-600' => $typeFilter === $filterType->value,
                                'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-rose-300' => $typeFilter !== $filterType->value,
                            ])
                        >
                            <span aria-hidden="true">{{ $filterType->emoji() }}</span>
                            <span>{{ $filterType->label() }}</span>
                            <span class="opacity-75">({{ $typeCounts[$filterType->value] ?? 0 }})</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        @if($stats['total_invitations'] === 0)
            {{-- Empty Onboarding State --}}
            <div class="p-10 sm:p-12 text-center">
                <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Belum ada undangan</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-6 max-w-md mx-auto">
                    Mulai buat undangan digital pertama Anda — tersedia untuk Pernikahan, Ulang Tahun, Aqiqah, Khitanan, dan Wisuda.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-2.5">
                    @foreach($availableTypes as $emptyType)
                        <a
                            href="{{ route('invitations.create', ['type' => $emptyType->value]) }}"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white hover:border-rose-400 hover:text-rose-600 dark:hover:text-rose-400 transition-colors"
                        >
                            <span>{{ $emptyType->emoji() }}</span>
                            <span>Buat {{ $emptyType->label() }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @elseif($invitations->isEmpty())
            {{-- Empty Filtered State --}}
            <div class="p-10 text-center">
                <p class="text-base font-semibold text-slate-800 dark:text-slate-200 mb-1">
                    Tidak ada undangan yang cocok dengan filter saat ini
                </p>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-5">
                    Coba ubah kata kunci pencarian atau buat undangan baru untuk kategori ini.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-2.5">
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="px-4 py-2 text-sm font-semibold rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                    >
                        Reset Filter
                    </button>
                    @if($typeFilter !== 'all')
                        <a
                            href="{{ route('invitations.create', ['type' => $typeFilter]) }}"
                            class="px-4 py-2 text-sm font-semibold rounded-xl bg-gradient-to-r from-rose-500 to-amber-500 text-white hover:brightness-105 transition-all"
                        >
                            + Buat Undangan {{ \App\Enums\InvitationType::resolve($typeFilter)->label() }}
                        </a>
                    @endif
                </div>
            </div>
        @else
            <div class="divide-y divide-slate-200 dark:divide-slate-800">
                @foreach($invitations as $invitation)
                    @php
                        $invType = $invitation->invitationType();
                        $thumbUrl = $invitation->cover_image
                            ? img_url($invitation->cover_image)
                            : $invitation->theme?->protected_thumbnail;
                    @endphp
                    <div wire:key="dashboard-inv-{{ $invitation->id }}" class="p-5 sm:p-6 hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            {{-- Left: Thumbnail + Info + Per-Card Metrics --}}
                            <div class="flex items-start gap-4 min-w-0 flex-1">
                                <div class="w-16 h-20 rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shrink-0 flex items-center justify-center">
                                    @if($thumbUrl)
                                        <img src="{{ $thumbUrl }}" alt="{{ $invitation->title }}" class="w-full h-full object-cover object-top">
                                    @else
                                        <span class="text-2xl" aria-hidden="true">{{ $invType->emoji() }}</span>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white truncate">
                                            {{ $invitation->title }}
                                        </h3>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $invType->badgeClasses() }}">
                                            <span>{{ $invType->emoji() }}</span>
                                            <span>{{ $invType->label() }}</span>
                                        </span>
                                        @if($invitation->is_published)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Publik
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                                Draft
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                                        <span>{{ $invitation->theme?->name ?? 'Belum pilih tema' }}</span>
                                        <span class="text-slate-300 dark:text-slate-600">•</span>
                                        <span>{{ $invitation->event_date?->translatedFormat('d M Y') ?? 'Tanggal belum diatur' }}</span>
                                    </div>

                                    <a href="{{ route('invitation.show', $invitation->slug) }}" target="_blank" class="text-xs text-rose-600 dark:text-rose-400 hover:underline mt-1 block font-mono truncate">
                                        {{ route('invitation.show', $invitation->slug) }}
                                    </a>

                                    {{-- Per-Invitation Mini Metrics --}}
                                    <div class="flex flex-wrap items-center gap-3 mt-2.5 text-xs text-slate-600 dark:text-slate-400">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800">
                                            <strong class="text-slate-900 dark:text-white">{{ $invitation->guests_count }}</strong> Tamu
                                        </span>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-300">
                                            <strong>{{ $invitation->guests_confirmed_count }}</strong> Hadir
                                        </span>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-50 dark:bg-amber-900/20 text-amber-700 dark:text-amber-300">
                                            <strong>{{ $invitation->wishes_count }}</strong> Ucapan
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Right: Labeled Action Buttons --}}
                            <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100 dark:border-slate-800 lg:border-0 lg:pt-0 lg:justify-end shrink-0">
                                <a
                                    href="{{ route('invitations.sebar', $invitation->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-gradient-to-r from-emerald-500 to-teal-500 text-white text-xs font-semibold rounded-xl hover:brightness-105 shadow-sm shadow-emerald-500/20 transition-all"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                    Sebar
                                </a>

                                <a
                                    href="{{ route('invitations.edit', $invitation->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-blue-50 hover:text-blue-600 dark:hover:bg-blue-900/30 dark:hover:text-blue-300 rounded-xl transition-colors"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Edit
                                </a>

                                <button
                                    type="button"
                                    wire:click="openThemeModal({{ $invitation->id }}, '{{ addslashes($invitation->title) }}', {{ $invitation->theme_id ?? 'null' }})"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-amber-50 hover:text-amber-700 dark:hover:bg-amber-900/30 dark:hover:text-amber-300 rounded-xl transition-colors cursor-pointer"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                                    Tema
                                </button>

                                <button
                                    type="button"
                                    wire:click="openShareModal('{{ addslashes($invitation->title) }}', '{{ $invitation->slug }}')"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-emerald-50 hover:text-emerald-700 dark:hover:bg-emerald-900/30 dark:hover:text-emerald-300 rounded-xl transition-colors cursor-pointer"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                                    Bagikan
                                </button>

                                <a
                                    href="{{ route('invitation.show', $invitation->slug) }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Buka
                                </a>

                                <button
                                    type="button"
                                    wire:click="confirmDeletion({{ $invitation->id }}, '{{ addslashes($invitation->title) }}')"
                                    class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition-colors cursor-pointer"
                                    title="Hapus Undangan"
                                    aria-label="Hapus undangan {{ $invitation->title }}"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal -->
    @if($confirmingInvitationDeletion)
    <div
        class="fixed inset-0 z-[999] flex items-center justify-center min-h-screen px-4 py-6 sm:px-0"
        role="dialog"
        aria-modal="true"
    >
        <div
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
            wire:click="cancelDeletion"
        ></div>

        <div class="relative w-full max-w-sm transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 text-left align-middle shadow-2xl transition-all border border-slate-100 dark:border-slate-800">
            <div class="p-6 text-center">
                <div class="bg-red-50 dark:bg-red-900/20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-5 ring-4 ring-red-50 dark:ring-red-900/10">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>

                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Hapus Undangan?</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 leading-relaxed">
                    Undangan <span class="font-semibold text-slate-800 dark:text-slate-200">"{{ $invitationTitleToDelete }}"</span> akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
                </p>

                <div class="flex flex-col-reverse sm:flex-row gap-3">
                    <button
                        wire:click="cancelDeletion"
                        type="button"
                        class="w-full sm:w-1/2 py-2.5 px-4 text-sm font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors"
                    >
                        Batal
                    </button>

                    <button
                        wire:click="deleteInvitation"
                        type="button"
                        class="w-full sm:w-1/2 py-2.5 px-4 text-sm font-semibold text-white bg-red-500 hover:bg-red-600 rounded-xl shadow-lg shadow-red-500/20 transition-all flex items-center justify-center gap-2"
                        wire:loading.attr="disabled"
                        wire:target="deleteInvitation"
                    >
                        <span wire:loading.remove wire:target="deleteInvitation">Ya, Hapus</span>
                        <span wire:loading wire:target="deleteInvitation" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Proses...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Share Modal -->
    @if($showingShareModal)
    <div
        class="fixed inset-0 z-[999] flex items-center justify-center min-h-screen px-4 py-6 sm:px-0"
        role="dialog"
        aria-modal="true"
    >
        <div
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
            wire:click="closeShareModal"
        ></div>

        <div class="relative w-full max-w-md transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 text-left align-middle shadow-2xl transition-all border border-slate-100 dark:border-slate-800">
            <div class="p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-green-50 dark:bg-green-900/20 w-12 h-12 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Bagikan Undangan</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 truncate">{{ $shareInvitationTitle }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Nama Penerima (opsional)
                    </label>
                    <input
                        type="text"
                        wire:model.live="shareRecipientName"
                        placeholder="Contoh: Bapak Budi"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-green-500 focus:border-transparent"
                    >
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Nama akan muncul di halaman "Kepada" undangan</p>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                        Link Undangan
                    </label>
                    <div class="flex gap-2">
                        <input
                            type="text"
                            value="{{ $this->getShareUrl() }}"
                            readonly
                            class="flex-1 px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-sm"
                        >
                        <button
                            type="button"
                            onclick="navigator.clipboard.writeText('{{ $this->getShareUrl() }}'); this.innerHTML='✓'; setTimeout(() => this.innerHTML='📋', 1000);"
                            class="px-4 py-3 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 rounded-xl transition-colors text-lg cursor-pointer"
                            title="Salin Link"
                        >
                            📋
                        </button>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <a
                        href="{{ $this->getWhatsAppUrl() }}"
                        target="_blank"
                        class="w-full py-3 px-4 text-sm font-semibold text-white bg-green-500 hover:bg-green-600 rounded-xl shadow-lg shadow-green-500/20 transition-all flex items-center justify-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Kirim via WhatsApp
                    </a>
                    <button
                        type="button"
                        data-share-message="{{ $this->getInstagramShareMessage() }}"
                        @click="copyShareMessage($el.dataset.shareMessage)"
                        class="w-full py-3 px-4 text-sm font-semibold text-white bg-gradient-to-r from-rose-500 via-pink-500 to-amber-500 hover:brightness-105 rounded-xl shadow-lg shadow-rose-500/20 transition-all flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                        Kirim via Instagram
                    </button>
                    <button
                        type="button"
                        data-share-message="{{ $this->getInstagramTextOnlyMessage() }}"
                        @click="copyShareMessage($el.dataset.shareMessage)"
                        class="w-full py-2.5 px-4 text-xs font-medium text-rose-600 dark:text-rose-300 bg-rose-50 dark:bg-rose-900/20 hover:bg-rose-100 dark:hover:bg-rose-900/40 border border-rose-200 dark:border-rose-800 rounded-xl transition-all flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        Salin Pengantar Saja (Tanpa Link — Solusi iPhone)
                    </button>
                    <button
                        wire:click="closeShareModal"
                        type="button"
                        class="w-full py-3 px-4 text-sm font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Change Theme Modal -->
    @if($showingThemeModal)
    <div
        class="fixed inset-0 z-[999] flex items-center justify-center min-h-screen px-4 py-6 sm:px-0"
        role="dialog"
        aria-modal="true"
    >
        <div
            class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity"
            wire:click="closeThemeModal"
        ></div>

        <div class="relative w-full max-w-4xl transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 text-left align-middle shadow-2xl transition-all border border-slate-100 dark:border-slate-800 flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center gap-3 shrink-0">
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white">Ganti Tema</h3>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $themeModalType->badgeClasses() }}">
                            <span>{{ $themeModalType->emoji() }}</span>
                            <span>Khusus {{ $themeModalType->label() }}</span>
                        </span>
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400 truncate mt-0.5">
                        Pilih tema untuk "{{ $invitationTitleToChangeTheme }}"
                    </p>
                </div>
                <button wire:click="closeThemeModal" type="button" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Theme Grid (Scrollable) -->
            <div class="p-6 overflow-y-auto grow">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
                    @foreach($themes as $theme)
                        @php $modalThemeType = $theme->invitationType(); @endphp
                        <div
                            wire:click="$set('selectedThemeId', {{ $theme->id }})"
                            class="relative cursor-pointer rounded-2xl overflow-hidden border-2 transition-all duration-300 {{ $selectedThemeId === $theme->id ? 'border-amber-500 shadow-lg shadow-amber-500/20' : 'border-slate-200 dark:border-slate-700 hover:border-amber-300' }} group bg-white dark:bg-slate-800"
                        >
                            <div class="aspect-[3/4] bg-slate-100 dark:bg-slate-800 relative overflow-hidden">
                                @if($theme->protected_thumbnail)
                                    <img src="{{ $theme->protected_thumbnail }}" alt="{{ $theme->name }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div
                                        class="w-full h-full flex flex-col items-center justify-center p-4 text-center"
                                        style="background: radial-gradient(circle at 30% 20%, {{ $theme->background_color ?? '#faf7f2' }}, {{ ($theme->primary_color ?? '#d97706').'25' }});"
                                    >
                                        <span class="text-5xl mb-2">{{ $modalThemeType->emoji() }}</span>
                                        <span class="text-xs font-semibold uppercase tracking-widest text-slate-600">{{ $modalThemeType->label() }}</span>
                                    </div>
                                @endif

                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent p-4">
                                    <div class="flex items-end justify-between gap-2">
                                        <div class="min-w-0">
                                            <h4 class="text-white font-semibold text-base leading-tight truncate">{{ $theme->name }}</h4>
                                            <span class="text-[11px] text-white/75">{{ $theme->is_premium ? 'Premium' : 'Gratis' }}</span>
                                        </div>
                                        <a
                                            href="{{ route('invitation.demo', ['type' => $modalThemeType->value, 'theme' => $theme->slug]) }}"
                                            target="_blank"
                                            @click.stop
                                            class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white/90 hover:bg-white text-slate-900 transition-colors shrink-0"
                                        >
                                            Demo
                                        </a>
                                    </div>
                                </div>

                                @if($selectedThemeId === $theme->id)
                                    <div class="absolute top-3 right-3 bg-amber-500 text-white rounded-full p-1.5 shadow-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex justify-end gap-3 shrink-0 bg-slate-50 dark:bg-slate-800/50">
                <button
                    wire:click="closeThemeModal"
                    type="button"
                    class="py-2.5 px-6 text-sm font-semibold text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-xl transition-colors"
                >
                    Batal
                </button>
                <button
                    wire:click="updateTheme"
                    type="button"
                    class="py-2.5 px-6 text-sm font-semibold text-white bg-gradient-to-r from-amber-500 to-orange-500 hover:brightness-105 rounded-xl shadow-lg transition-all flex items-center gap-2 {{ !$selectedThemeId ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer' }}"
                    {{ !$selectedThemeId ? 'disabled' : '' }}
                >
                    <span wire:loading.remove wire:target="updateTheme">Simpan Tema</span>
                    <span wire:loading wire:target="updateTheme" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Menyimpan...
                    </span>
                </button>
            </div>
        </div>
    </div>
    @endif
</div>