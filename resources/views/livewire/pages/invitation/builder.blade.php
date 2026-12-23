@php
    $tabKeys = array_keys($tabs);
    $currentStepIndex = array_search($tab, $tabKeys, true);
    $currentStepNumber = $currentStepIndex !== false ? $currentStepIndex + 1 : 1;
    $totalSteps = max(1, count($tabKeys));
    $progressPercent = (int) round(($currentStepNumber / $totalSteps) * 100);
    $prevTabKey = ($currentStepIndex !== false && $currentStepIndex > 0) ? $tabKeys[$currentStepIndex - 1] : null;
    $nextTabKey = ($currentStepIndex !== false && $currentStepIndex < $totalSteps - 1) ? $tabKeys[$currentStepIndex + 1] : null;

    $coverPlaceholders = match ($invitationType->value) {
        'birthday' => [
            'title' => 'Sweet 17th Aurelia Putri',
            'slug' => 'sweet-17-aurelia',
            'subtitle' => 'Sweet 17th Celebration',
            'cover_title' => 'Aurelia Putri',
        ],
        'graduation' => [
            'title' => 'Syukuran Wisuda Nadia Azzahra',
            'slug' => 'wisuda-nadia-azzahra',
            'subtitle' => 'Graduation Celebration',
            'cover_title' => 'Nadia Azzahra, S.Kom',
        ],
        'aqiqah' => [
            'title' => 'Tasyakuran Aqiqah Muhammad Rayyan',
            'slug' => 'aqiqah-muhammad-rayyan',
            'subtitle' => 'Tasyakuran Aqiqah',
            'cover_title' => 'Muhammad Rayyan',
        ],
        'khitan' => [
            'title' => 'Walimatul Khitan Arkanza Pratama',
            'slug' => 'khitanan-arkanza',
            'subtitle' => 'Walimatul Khitan',
            'cover_title' => 'Arkanza Pratama',
        ],
        default => [
            'title' => 'Pernikahan Andi & Rina',
            'slug' => 'pernikahan-andi-rina',
            'subtitle' => 'The Wedding of',
            'cover_title' => 'Andi & Rina',
        ],
    };
@endphp

<div
    x-data="{ toast: { show: false, message: '', type: 'success' }, toastTimer: null }"
    x-on:toast.window="clearTimeout(toastTimer); toast.message = $event.detail.message; toast.type = $event.detail.type; toast.show = true; toastTimer = setTimeout(() => toast.show = false, 3500)"
>
    <x-toast-notification />

    {{-- Sticky Workspace Toolbar (Anchored below main app navbar) --}}
    <header
        id="builder-workspace-bar"
        class="sticky top-[4.5rem] z-30 mb-6 rounded-2xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border border-slate-200/90 dark:border-slate-800 shadow-sm px-4 sm:px-5 py-3.5"
    >
        <div class="flex items-center justify-between gap-3">
            {{-- Left: Back + Title + Event Type Badge --}}
            <div class="flex items-center gap-3 flex-1 min-w-0">
                <a
                    href="{{ route('dashboard') }}"
                    title="Kembali ke Dashboard"
                    aria-label="Kembali ke Dashboard"
                    class="shrink-0 w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="font-bold text-slate-900 dark:text-white text-sm sm:text-base truncate leading-tight">
                            {{ $invitationId ? 'Edit Undangan' : 'Buat Undangan Baru' }}
                        </h1>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $invitationType->badgeClasses() }}">
                            <span aria-hidden="true">{{ $invitationType->emoji() }}</span>
                            <span>{{ $invitationType->label() }}</span>
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">
                        {{ $this->title ?: 'Draft Undangan' }}
                    </p>
                </div>
            </div>

            {{-- Right: Clean SVG Workspace Actions --}}
            <div class="flex items-center gap-2 shrink-0">
                @if($invitationId && $slug)
                    <a
                        href="{{ route('invitation.show', $slug) }}"
                        target="_blank"
                        id="builder-preview-link"
                        class="px-3 py-2 text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl border border-slate-200 dark:border-slate-700 transition-colors inline-flex items-center gap-1.5"
                        title="Lihat Undangan"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span class="hidden md:inline">Lihat</span>
                    </a>

                    <a
                        href="{{ route('invitations.sebar', $invitationId) }}"
                        id="builder-sebar-link"
                        class="px-3 py-2 text-xs sm:text-sm font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-900/25 hover:bg-emerald-100 dark:hover:bg-emerald-900/40 rounded-xl border border-emerald-200 dark:border-emerald-800 transition-colors inline-flex items-center gap-1.5"
                        title="Sebar Undangan"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                        <span class="hidden lg:inline">Sebar</span>
                    </a>
                @endif

                {{-- Save Button --}}
                <button
                    type="button"
                    wire:click="save"
                    wire:loading.attr="disabled"
                    class="px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-xl border border-slate-200 dark:border-slate-700 transition-colors inline-flex items-center gap-1.5 cursor-pointer disabled:opacity-60"
                >
                    <svg wire:loading.remove wire:target="save" class="w-4 h-4 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                    <svg wire:loading wire:target="save" class="animate-spin w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
                    </svg>
                    <span class="hidden sm:inline">Simpan</span>
                </button>

                {{-- Publish Button --}}
                <button
                    type="button"
                    wire:click="publish"
                    wire:loading.attr="disabled"
                    class="px-4 py-2 text-xs sm:text-sm bg-gradient-to-r from-rose-500 to-amber-500 text-white font-semibold rounded-xl hover:brightness-105 shadow-sm shadow-rose-500/20 transition-all inline-flex items-center gap-1.5 cursor-pointer disabled:opacity-60"
                >
                    <svg wire:loading.remove wire:target="publish" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <svg wire:loading wire:target="publish" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    <span>Publish</span>
                </button>
            </div>
        </div>
    </header>

    {{-- Stepper Navigation + Progress Bar --}}
    <div class="mb-6">
        <div
            id="builder-tab-stepper"
            x-data="{
                scrollLeft: 0,
                maxScroll: 0,
                init() {
                    this.updateScroll();
                    window.addEventListener('resize', () => this.updateScroll());
                },
                updateScroll() {
                    const el = this.$refs.tabContainer;
                    if (el) {
                        this.scrollLeft = el.scrollLeft;
                        this.maxScroll = el.scrollWidth - el.clientWidth;
                    }
                },
                scroll(direction) {
                    const el = this.$refs.tabContainer;
                    const amount = el.clientWidth / 2;
                    el.scrollBy({ left: direction * amount, behavior: 'smooth' });
                }
            }"
            class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 flex items-center p-1.5 gap-1"
        >
            {{-- Left Arrow --}}
            <button
                x-show="scrollLeft > 0"
                x-transition
                @click="scroll(-1)"
                type="button"
                aria-label="Geser tab ke kiri"
                class="shrink-0 w-8 h-8 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center text-slate-500 hover:text-rose-500 transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>

            {{-- Scroll Container --}}
            <div
                x-ref="tabContainer"
                @scroll.debounce.10ms="updateScroll()"
                class="flex-1 overflow-x-auto scrollbar-hide snap-x scroll-smooth flex items-center gap-1.5 px-1"
            >
                @foreach($tabs as $key => $tabInfo)
                    @php $stepNum = $loop->iteration; @endphp
                    <button
                        wire:click="setTab('{{ $key }}')"
                        type="button"
                        @class([
                            'snap-start shrink-0 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold transition-all flex items-center gap-2 whitespace-nowrap outline-none cursor-pointer',
                            'lg:flex-1 lg:justify-center',
                            'bg-slate-900 text-white dark:bg-white dark:text-slate-900 shadow-xs' => $tab === $key,
                            'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-100' => $tab !== $key,
                        ])
                    >
                        <span @class([
                            'w-5 h-5 rounded-full text-[11px] font-bold flex items-center justify-center shrink-0',
                            'bg-white/20 text-white dark:bg-slate-900/15 dark:text-slate-900' => $tab === $key,
                            'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400' => $tab !== $key,
                        ])>{{ $stepNum }}</span>
                        <span>{{ $tabInfo['label'] }}</span>
                    </button>
                @endforeach
            </div>

            {{-- Right Arrow --}}
            <button
                x-show="maxScroll > 0 && scrollLeft < maxScroll - 5"
                x-transition
                @click="scroll(1)"
                type="button"
                aria-label="Geser tab ke kanan"
                class="shrink-0 w-8 h-8 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center text-slate-500 hover:text-rose-500 transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

        {{-- Step Progress Hairline --}}
        <div id="builder-step-progress" class="mt-2.5 px-1 flex items-center justify-between gap-4">
            <div class="flex-1 h-1.5 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                <div
                    class="h-full rounded-full bg-gradient-to-r from-rose-500 to-amber-500 transition-all duration-300"
                    style="width: {{ $progressPercent }}%;"
                ></div>
            </div>
            <span class="text-xs font-medium text-slate-500 dark:text-slate-400 shrink-0">
                Langkah {{ $currentStepNumber }} dari {{ $totalSteps }}
            </span>
        </div>
    </div>

    {{-- Tab Form Container --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-5 sm:p-7">
        {{-- TAB: COVER --}}
        @if($tab === 'cover')
            <div class="space-y-6">
                <div class="border-b border-slate-200 dark:border-slate-800 pb-4 mb-6">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        🎨 Data Cover
                    </h2>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Atur judul, tautan unik, dan foto sampul undangan Anda.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Judul Undangan *</label>
                    <input wire:model.blur="title" type="text" class="w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all" placeholder="{{ $coverPlaceholders['title'] }}">
                    @error('title') <span class="text-rose-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">URL / Slug Undangan *</label>
                    <div class="flex items-center gap-2">
                        <span class="text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-3 py-3 rounded-xl border border-slate-200 dark:border-slate-700 hidden sm:inline-block">{{ url('/i') }}/</span>
                        <input wire:model.blur="slug" type="text" class="flex-1 px-4 py-3 border-2 border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all" placeholder="{{ $coverPlaceholders['slug'] }}">
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Link undangan: {{ url('/i') }}/<span class="font-medium text-slate-700 dark:text-slate-300">{{ $slug }}</span></p>
                    @error('slug') <span class="text-rose-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Teks Kecil Atas</label>
                        <input wire:model.blur="cover_subtitle" type="text" class="w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all" placeholder="{{ $coverPlaceholders['subtitle'] }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Teks Judul Cover</label>
                        <input wire:model.blur="cover_title" type="text" class="w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all" placeholder="{{ $coverPlaceholders['cover_title'] }}">
                    </div>
                </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Foto Cover</label>
                                @if($this->cover_photo)
                                    <div class="inline-flex flex-col items-start gap-2">
                                        <img src="{{ img_url($this->cover_photo) }}" alt="Cover" class="w-40 h-40 object-cover rounded-xl">
                                        <x-builder.delete-button method="removeCoverPhoto" title="Hapus foto cover?" :image="img_url($this->cover_photo)" label="Hapus Foto Cover" />
                                    </div>
                                @else
                                    <label class="block w-full border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl p-8 text-center cursor-pointer hover:border-rose-400 transition-all">
                                        <input type="file" wire:model="coverPhotoUpload" accept="image/*" class="hidden">
                                        <div class="text-4xl mb-2">📷</div>
                                        <p class="text-slate-500 dark:text-slate-400">Klik untuk upload foto cover</p>
                                        <p class="text-xs text-slate-400 mt-1">Max 10MB (JPG, PNG)</p>
                                    </label>
                                @endif
                                @php
                                    $coverCropSources = $this->photoCropSources('cover');
                                    $coverCurrentSources = array_values(array_filter($coverCropSources, fn ($item) => $item['key'] === 'current'));
                                @endphp
                                @if(count($existingPhotos) > 0 || count($coverCurrentSources) > 0)
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @if(count($existingPhotos) > 0)
                                            <button type="button" x-on:click="$dispatch('open-mempelai-cropper', { target: 'cover', title: 'Foto Cover', sources: @js($coverCropSources), ratios: [{ label: 'Potret 2:3', value: 2 / 3 }, { label: '3:4', value: 3 / 4 }, { label: 'Kotak 1:1', value: 1 }, { label: 'Lanskap 4:3', value: 4 / 3 }] })" class="px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer">🖼️ Pilih dari Galeri</button>
                                        @endif
                                        @if(count($coverCurrentSources) > 0)
                                            <button type="button" x-on:click="$dispatch('open-mempelai-cropper', { target: 'cover', title: 'Foto Cover', sources: @js($coverCurrentSources), ratios: [{ label: 'Potret 2:3', value: 2 / 3 }, { label: '3:4', value: 3 / 4 }, { label: 'Kotak 1:1', value: 1 }, { label: 'Lanskap 4:3', value: 4 / 3 }] })" class="px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer">✂️ Atur Crop</button>
                                        @endif
                                    </div>
                                @endif
                                <div wire:loading wire:target="coverPhotoUpload" class="mt-2 text-rose-500">Mengupload...</div>
                                @error('coverPhotoUpload') <span class="block text-rose-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    @endif

                    {{-- TAB: MEMPELAI / PROFIL --}}
                    @if($tab === 'mempelai')
                        @if($typeDefinition->profileTabView())
                            @include($typeDefinition->profileTabView())
                        @else
                        <div class="space-y-6">
                            <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
                                <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
                                    💑 Data Mempelai
                                </h2>
                                <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Informasi kedua mempelai</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Urutan Nama</label>
                                <select wire:model.live="name_order" class="w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-700 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all">
                                    <option value="groom_first">🤵 Pria & 👰 Wanita</option>
                                    <option value="bride_first">👰 Wanita & 🤵 Pria</option>
                                </select>
                            </div>

                            <!-- Mempelai Pria -->
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4 md:p-5 space-y-4">
                                <h3 class="font-bold text-blue-800 dark:text-blue-200 flex items-center gap-2">
                                    <span class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center text-white">🤵</span>
                                    Mempelai Pria
                                </h3>
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Nama Panggilan *</label>
                                        <input wire:model.blur="groom_nickname" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500" placeholder="Andi">
                                        @error('groom_nickname') <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Nama Lengkap</label>
                                        <input wire:model.blur="groom_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Andi Prasetyo, S.Kom">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Ayah Pria</label>
                                        <input wire:model.blur="groom_father" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Bpk. Budiman">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Ibu Pria</label>
                                        <input wire:model.blur="groom_mother" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Ibu Siti">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Instagram</label>
                                        <div class="relative">
                                            <span class="absolute left-3 top-2.5 text-slate-400">@</span>
                                            <input wire:model.blur="groom_instagram" type="text" class="w-full pl-8 pr-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="username">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Keterangan Anak (Putra ke-)</label>
                                        <input wire:model.blur="groom_child_order" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Putra Pertama Dari">
                                        <p class="text-xs text-slate-400 mt-1">Contoh: Putra Pertama Dari, Putra Kedua Dari, Putra Bungsu Dari</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Mempelai Wanita -->
                            <div class="bg-pink-50 dark:bg-pink-900/20 rounded-xl p-4 md:p-5 space-y-4">
                                <h3 class="font-bold text-pink-800 dark:text-pink-200 flex items-center gap-2">
                                    <span class="w-8 h-8 bg-pink-500 rounded-lg flex items-center justify-center text-white">👰</span>
                                    Mempelai Wanita
                                </h3>
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Nama Panggilan *</label>
                                        <input wire:model.blur="bride_nickname" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 focus:ring-2 focus:ring-pink-500/20 focus:border-pink-500" placeholder="Rina">
                                        @error('bride_nickname') <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Nama Lengkap</label>
                                        <input wire:model.blur="bride_name" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Rina Wulandari, S.Pd">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Ayah Wanita</label>
                                        <input wire:model.blur="bride_father" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Bpk. Ahmad">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Ibu Wanita</label>
                                        <input wire:model.blur="bride_mother" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Ibu Dewi">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Instagram</label>
                                        <div class="relative">
                                            <span class="absolute left-3 top-2.5 text-slate-400">@</span>
                                            <input wire:model.blur="bride_instagram" type="text" class="w-full pl-8 pr-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="username">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Keterangan Anak (Putri ke-)</label>
                                        <input wire:model.blur="bride_child_order" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Putri Pertama Dari">
                                        <p class="text-xs text-slate-400 mt-1">Contoh: Putri Pertama Dari, Putri Kedua Dari, Putri Bungsu Dari</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endif

                    {{-- TAB: ACARA --}}
                    @if($tab === 'acara')
                        @if($typeDefinition->eventTabView())
                            @include($typeDefinition->eventTabView())
                        @else
                        <div class="space-y-6">
                            <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
                                <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
                                    📅 Data Acara
                                </h2>
                                <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Detail waktu dan tempat acara</p>
                            </div>

                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Tanggal Utama *</label>
                                    <input wire:model.blur="event_date" type="date" class="w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-700 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500">
                                    @error('event_date') <span class="text-rose-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Jenis Acara</label>
                                    <select wire:model.live="event_type" class="w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-700 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500">
                                        <option value="both">💒 Akad & 🍽️ Resepsi</option>
                                        <option value="akad_only">💒 Akad Saja</option>
                                        <option value="resepsi_only">🍽️ Resepsi Saja</option>
                                    </select>
                                </div>
                            </div>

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
                                                'px-4 py-2.5 rounded-xl border-2 text-left transition-all flex items-center justify-between gap-2',
                                                'border-rose-500 bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-200 dark:border-rose-500 shadow-sm' => $this->timezone === $tzCode,
                                                'border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-200 hover:border-rose-300' => $this->timezone !== $tzCode,
                                            ])
                                        >
                                            <div>
                                                <div class="font-bold text-sm">{{ $tzCode }}</div>
                                                <div class="text-xs opacity-80">{{ $tzDesc }}</div>
                                            </div>
                                            @if($this->timezone === $tzCode)
                                                <span class="text-rose-500 font-bold text-sm">✓</span>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                                @error('timezone') <span class="text-rose-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Akad -->
                            @if(in_array($this->event_type, ['akad_only', 'both']))
                            <div class="bg-amber-50 dark:bg-amber-900/20 rounded-xl p-4 md:p-5 space-y-4">
                                <h3 class="font-bold text-amber-800 dark:text-amber-200 flex items-center gap-2">
                                    <span class="w-8 h-8 bg-amber-500 rounded-lg flex items-center justify-center text-white">💒</span>
                                    Akad Nikah
                                </h3>
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Tanggal</label>
                                        <input wire:model.blur="akad_date" type="date" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Waktu ({{ $this->timezone }})</label>
                                        <div class="flex items-center gap-2">
                                            <input wire:model.blur="akad_time" type="time" class="flex-1 px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700">
                                            <span class="shrink-0 px-3 py-2.5 rounded-lg bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-200 text-xs font-bold border border-amber-300 dark:border-amber-700">{{ $this->timezone }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Nama Tempat</label>
                                        <input wire:model.blur="akad_venue" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Masjid Al-Ikhlas">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Alamat</label>
                                        <input wire:model.blur="akad_address" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Jl. Merdeka No. 123">
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Resepsi -->
                            @if(in_array($this->event_type, ['resepsi_only', 'both']))
                            <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-xl p-4 md:p-5 space-y-4">
                                <h3 class="font-bold text-emerald-800 dark:text-emerald-200 flex items-center gap-2">
                                    <span class="w-8 h-8 bg-emerald-500 rounded-lg flex items-center justify-center text-white">🍽️</span>
                                    Resepsi
                                </h3>
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Tanggal</label>
                                        <input wire:model.blur="resepsi_date" type="date" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Waktu ({{ $this->timezone }})</label>
                                        <div class="flex items-center gap-2">
                                            <input wire:model.blur="resepsi_time" type="time" class="flex-1 px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700">
                                            <span class="shrink-0 px-3 py-2.5 rounded-lg bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-200 text-xs font-bold border border-emerald-300 dark:border-emerald-700">{{ $this->timezone }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Nama Tempat</label>
                                        <input wire:model.blur="resepsi_venue" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Gedung Serbaguna">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Alamat</label>
                                        <input wire:model.blur="resepsi_address" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="Jl. Mawar No. 456">
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Maps -->
                            <div class="grid md:grid-cols-2 gap-4">
                                @if(in_array($this->event_type, ['akad_only', 'both']))
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Maps Akad</label>
                                    <input wire:model.blur="akad_maps_link" type="url" class="w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-700" placeholder="https://maps.google.com/...">
                                </div>
                                @endif
                                @if(in_array($this->event_type, ['resepsi_only', 'both']))
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Maps Resepsi</label>
                                    <input wire:model.blur="resepsi_maps_link" type="url" class="w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-700" placeholder="https://maps.google.com/...">
                                </div>
                                @endif
                            </div>
                            <p class="text-xs text-slate-400 mt-1">Tamu bisa langsung buka lokasi di Maps</p>

                            <!-- Love Story -->
                            <div class="border-t border-slate-200 dark:border-slate-700 pt-6 mt-6">
                                <h4 class="font-medium text-slate-700 dark:text-slate-300 flex items-center gap-2 mb-4">
                                    📖 Kisah Cinta
                                </h4>
                                
                                <div class="space-y-4">
                                    @foreach($this->love_story as $index => $story)
                                        <div class="bg-slate-50 dark:bg-slate-700/50 p-4 rounded-xl space-y-3 relative group border border-slate-200 dark:border-slate-600">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Momen {{ $index + 1 }}</span>
                                                <x-builder.delete-button method="removeLoveStory" :params="[$index]" :title="'Hapus momen '.(($story['title'] ?? '') !== '' ? '“'.$story['title'].'”' : ($index + 1)).'?'" message="Judul, cerita, dan foto momen ini akan dihapus dari Kisah Cinta." label="Hapus Momen" compact />
                                            </div>
                                            
                                            <div class="grid grid-cols-4 gap-3">
                                                <div class="col-span-1">
                                                    <label class="block text-xs text-slate-500 mb-1">Waktu</label>
                                                    <input wire:model.blur="love_story.{{ $index }}.date" type="text" placeholder="2020" class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm">
                                                </div>
                                                <div class="col-span-3">
                                                    <label class="block text-xs text-slate-500 mb-1">Judul Momen</label>
                                                    <input wire:model.blur="love_story.{{ $index }}.title" type="text" placeholder="Pertama Bertemu" class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm font-medium">
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-xs text-slate-500 mb-1">Cerita Singkat</label>
                                                <textarea wire:model.blur="love_story.{{ $index }}.description" rows="2" placeholder="Ceritakan sedikit tentang momen ini..." class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm resize-none"></textarea>
                                            </div>
                                            <div>
                                                <label class="block text-xs text-slate-500 mb-1">Foto Momen (opsional)</label>
                                                @php $storyImage = $story['image'] ?? null; @endphp
                                                @if(! empty($storyImage))
                                                    <div class="flex items-center gap-3">
                                                        <img src="{{ (str_starts_with($storyImage, 'http') || str_starts_with($storyImage, '/')) ? $storyImage : img_url($storyImage) }}" alt="Foto {{ $story['title'] ?? 'momen' }}" class="w-20 h-20 object-cover rounded-lg border border-slate-200 dark:border-slate-600">
                                                        <div class="flex flex-col gap-1.5">
                                                            <label class="px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer text-center">
                                                                Ganti Foto
                                                                <input type="file" wire:model="loveStoryPhotoUploads.{{ $index }}" accept="image/*" class="hidden">
                                                            </label>
                                                            <x-builder.delete-button method="removeLoveStoryPhoto" :params="[$index]" title="Hapus foto momen ini?" :image="(str_starts_with($storyImage, 'http') || str_starts_with($storyImage, '/')) ? $storyImage : img_url($storyImage)" label="Hapus Foto" />
                                                        </div>
                                                    </div>
                                                @else
                                                    <label class="flex items-center gap-2 w-full border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-lg px-3 py-2.5 cursor-pointer hover:border-rose-400 transition-all bg-white/70 dark:bg-slate-800/50 text-sm text-slate-600 dark:text-slate-300">
                                                        <span>📷</span> Upload foto untuk momen ini
                                                        <input type="file" wire:model="loveStoryPhotoUploads.{{ $index }}" accept="image/*" class="hidden">
                                                    </label>
                                                    <p class="text-[11px] text-slate-400 mt-1">Kalau kosong, tema memakai foto dari galeri. Max 10MB.</p>
                                                @endif
                                                @php
                                                    $storyCropSources = $this->photoCropSources('story:'.$index);
                                                    $storyCurrentSources = array_values(array_filter($storyCropSources, fn ($item) => $item['key'] === 'current'));
                                                    $storyCropTitle = 'Foto '.(trim((string) ($story['title'] ?? '')) ?: 'Momen');
                                                @endphp
                                                @if(count($existingPhotos) > 0 || count($storyCurrentSources) > 0)
                                                    <div class="mt-2 flex flex-wrap gap-2">
                                                        @if(count($existingPhotos) > 0)
                                                            <button type="button" x-on:click="$dispatch('open-mempelai-cropper', { target: 'story:{{ $index }}', title: @js($storyCropTitle), sources: @js($storyCropSources), ratios: [{ label: 'Lanskap 4:3', value: 4 / 3 }, { label: '3:2', value: 3 / 2 }, { label: 'Kotak 1:1', value: 1 }, { label: 'Potret 3:4', value: 3 / 4 }] })" class="px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer">🖼️ Pilih dari Galeri</button>
                                                        @endif
                                                        @if(count($storyCurrentSources) > 0)
                                                            <button type="button" x-on:click="$dispatch('open-mempelai-cropper', { target: 'story:{{ $index }}', title: @js($storyCropTitle), sources: @js($storyCurrentSources), ratios: [{ label: 'Lanskap 4:3', value: 4 / 3 }, { label: '3:2', value: 3 / 2 }, { label: 'Kotak 1:1', value: 1 }, { label: 'Potret 3:4', value: 3 / 4 }] })" class="px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer">✂️ Atur Crop</button>
                                                        @endif
                                                    </div>
                                                @endif
                                                <div wire:loading wire:target="loveStoryPhotoUploads.{{ $index }}" class="mt-1 text-xs text-rose-500">Mengupload foto...</div>
                                                @error('loveStoryPhotoUploads.'.$index) <span class="block text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    @endforeach
                                    
                                    <button wire:click="addLoveStory" type="button" class="text-rose-500 font-medium text-sm hover:text-rose-600 flex items-center gap-1">
                                        <span>+ Tambah Cerita</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endif

                    {{-- TAB: GALLERY --}}
                    @if($tab === 'gallery')
                        <div class="space-y-8">
                            <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
                                <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
                                    📸 Foto & Galeri
                                </h2>
                                <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
                                    {{ $invitationType->isWedding() ? 'Upload foto mempelai dan galeri pernikahan' : 'Upload foto-foto momen spesial untuk galeri undangan' }}
                                </p>
                            </div>

                            @if($invitationType->isWedding())
                            @php
                                $groomCropSources = $this->photoCropSources('groom');
                                $brideCropSources = $this->photoCropSources('bride');
                                $groomCurrentSources = array_values(array_filter($groomCropSources, fn ($item) => $item['key'] === 'current'));
                                $brideCurrentSources = array_values(array_filter($brideCropSources, fn ($item) => $item['key'] === 'current'));
                            @endphp
                            {{-- Foto Mempelai --}}
                            <p class="text-xs text-slate-500 dark:text-slate-400 -mt-2 mb-4">Foto mempelai bisa diupload baru atau dipilih dari foto galeri yang sudah tersimpan, lalu atur crop-nya (geser & zoom).</p>
                            <div class="grid md:grid-cols-2 gap-6">
                                {{-- Mempelai Pria --}}
                                <div class="bg-slate-50 dark:bg-slate-700/50 rounded-2xl p-4 md:p-6">
                                    <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-4 flex items-center gap-2">
                                        🤵 Foto Mempelai Pria
                                    </h4>
                                    <div class="flex flex-col items-center">
                                        @if($this->groom_photo)
                                            <img src="{{ img_url($this->groom_photo) }}" alt="Groom" class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg">
                                        @else
                                            <div class="w-32 h-32 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-5xl font-bold shadow-lg">
                                                {{ strtoupper(substr($this->groom_nickname ?: 'P', 0, 1)) }}
                                            </div>
                                        @endif
                                        <p class="mt-3 text-sm font-medium text-slate-700 dark:text-slate-300">{{ $this->groom_nickname ?: 'Pria' }}</p>
                                        <label class="mt-4 px-4 py-2 bg-white dark:bg-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-300 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-500 transition-all border border-slate-200 dark:border-slate-500">
                                            <input type="file" wire:model="groomPhotoUpload" accept="image/*" class="hidden">
                                            📷 {{ $this->groom_photo ? 'Ganti Foto' : 'Upload Foto' }}
                                        </label>
                                        <div wire:loading wire:target="groomPhotoUpload" class="mt-2 text-xs text-rose-500">Mengupload...</div>
                                        <div class="mt-3 flex flex-wrap justify-center gap-2">
                                            @if(count($existingPhotos) > 0)
                                                <button type="button" x-on:click="$dispatch('open-mempelai-cropper', { target: 'groom', title: 'Foto Mempelai Pria', sources: @js($groomCropSources) })" class="px-3 py-1.5 bg-white dark:bg-slate-600 rounded-lg text-xs text-slate-600 dark:text-slate-200 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-500 transition-all border border-slate-200 dark:border-slate-500">🖼️ Pilih dari Galeri</button>
                                            @endif
                                            @if($this->groom_photo && count($groomCurrentSources) > 0)
                                                <button type="button" x-on:click="$dispatch('open-mempelai-cropper', { target: 'groom', title: 'Foto Mempelai Pria', sources: @js($groomCurrentSources) })" class="px-3 py-1.5 bg-white dark:bg-slate-600 rounded-lg text-xs text-slate-600 dark:text-slate-200 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-500 transition-all border border-slate-200 dark:border-slate-500">✂️ Atur Crop</button>
                                            @endif
                                            @if($this->groom_photo)
                                                <x-builder.delete-button method="removeGroomPhoto" title="Hapus foto mempelai pria?" :image="img_url($this->groom_photo)" label="Hapus Foto" />
                                            @endif
                                        </div>
                                        @error('groom_photo') <span class="mt-2 text-rose-500 text-xs block text-center">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                {{-- Mempelai Wanita --}}
                                <div class="bg-slate-50 dark:bg-slate-700/50 rounded-2xl p-4 md:p-6">
                                    <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-4 flex items-center gap-2">
                                        👰 Foto Mempelai Wanita
                                    </h4>
                                    <div class="flex flex-col items-center">
                                        @if($this->bride_photo)
                                            <img src="{{ img_url($this->bride_photo) }}" alt="Bride" class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg">
                                        @else
                                            <div class="w-32 h-32 rounded-full bg-gradient-to-br from-rose-500 to-pink-500 flex items-center justify-center text-white text-5xl font-bold shadow-lg">
                                                {{ strtoupper(substr($this->bride_nickname ?: 'W', 0, 1)) }}
                                            </div>
                                        @endif
                                        <p class="mt-3 text-sm font-medium text-slate-700 dark:text-slate-300">{{ $this->bride_nickname ?: 'Wanita' }}</p>
                                        <label class="mt-4 px-4 py-2 bg-white dark:bg-slate-600 rounded-lg text-sm text-slate-600 dark:text-slate-300 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-500 transition-all border border-slate-200 dark:border-slate-500">
                                            <input type="file" wire:model="bridePhotoUpload" accept="image/*" class="hidden">
                                            📷 {{ $this->bride_photo ? 'Ganti Foto' : 'Upload Foto' }}
                                        </label>
                                        <div wire:loading wire:target="bridePhotoUpload" class="mt-2 text-xs text-rose-500">Mengupload...</div>
                                        <div class="mt-3 flex flex-wrap justify-center gap-2">
                                            @if(count($existingPhotos) > 0)
                                                <button type="button" x-on:click="$dispatch('open-mempelai-cropper', { target: 'bride', title: 'Foto Mempelai Wanita', sources: @js($brideCropSources) })" class="px-3 py-1.5 bg-white dark:bg-slate-600 rounded-lg text-xs text-slate-600 dark:text-slate-200 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-500 transition-all border border-slate-200 dark:border-slate-500">🖼️ Pilih dari Galeri</button>
                                            @endif
                                            @if($this->bride_photo && count($brideCurrentSources) > 0)
                                                <button type="button" x-on:click="$dispatch('open-mempelai-cropper', { target: 'bride', title: 'Foto Mempelai Wanita', sources: @js($brideCurrentSources) })" class="px-3 py-1.5 bg-white dark:bg-slate-600 rounded-lg text-xs text-slate-600 dark:text-slate-200 cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-500 transition-all border border-slate-200 dark:border-slate-500">✂️ Atur Crop</button>
                                            @endif
                                            @if($this->bride_photo)
                                                <x-builder.delete-button method="removeBridePhoto" title="Hapus foto mempelai wanita?" :image="img_url($this->bride_photo)" label="Hapus Foto" />
                                            @endif
                                        </div>
                                        @error('bride_photo') <span class="mt-2 text-rose-500 text-xs block text-center">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            @endif

                            {{-- Galeri Foto --}}
                            <div class="{{ $invitationType->isWedding() ? 'border-t border-slate-200 dark:border-slate-700 pt-6' : '' }}">
                                <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                                    🖼️ Galeri Foto
                                </h3>
                                <p class="text-slate-500 dark:text-slate-400 text-sm mb-4">
                                    {{ $invitationType->isWedding() ? 'Upload foto-foto prewedding atau momen spesial lainnya' : 'Upload foto-foto momen spesial acara Anda' }}
                                </p>

                                <!-- Existing Photos -->
                                @if(count($existingPhotos) > 0)
                                    <div class="mb-6">
                                        <h4 class="text-sm font-medium text-slate-600 dark:text-slate-400 mb-1">Foto Tersimpan</h4>
                                        <p class="text-xs text-slate-400 mb-3">Urutan di sini sama dengan urutan di undangan. Tahan foto sebentar lalu geser ke posisi baru untuk menyusun ulang (misal: gaun, adat, lalu casual). Di komputer cukup klik dan seret. Tombol ◀ ▶ juga bisa dipakai.</p>
                                        <div x-ref="grid" class="grid grid-cols-2 md:grid-cols-4 gap-3"
                                            x-data="{
                                                pressed: null, pointerType: 'mouse', pressTimer: null, startX: 0, startY: 0,
                                                drag: null, raf: null, scroller: null,
                                                items() { return [...this.$refs.grid.querySelectorAll('[data-photo-id]')]; },
                                                ids() { return this.items().map(el => Number(el.dataset.photoId)); },
                                                down(event) {
                                                    const item = event.target.closest('[data-photo-id]');
                                                    if (!item || this.drag || event.target.closest('button') || (event.pointerType === 'mouse' && event.button !== 0)) return;
                                                    this.pressed = item; this.pointerType = event.pointerType;
                                                    this.startX = event.clientX; this.startY = event.clientY;
                                                    clearTimeout(this.pressTimer);
                                                    if (event.pointerType !== 'mouse') {
                                                        item.style.transform = 'scale(0.95)';
                                                        this.pressTimer = setTimeout(() => { this.pressTimer = null; this.start(this.startX, this.startY); }, 280);
                                                    }
                                                },
                                                start(x, y) {
                                                    const item = this.pressed;
                                                    if (!item || !item.isConnected) return;
                                                    item.style.transform = '';
                                                    const rect = item.getBoundingClientRect();
                                                    const ghost = document.createElement('div');
                                                    const img = item.querySelector('img').cloneNode();
                                                    img.style.cssText = 'width:100%;height:100%;object-fit:cover;display:block;';
                                                    ghost.appendChild(img);
                                                    Object.assign(ghost.style, { position: 'fixed', left: rect.left + 'px', top: rect.top + 'px', width: rect.width + 'px', height: rect.height + 'px', borderRadius: '14px', overflow: 'hidden', zIndex: 9999, pointerEvents: 'none', boxShadow: '0 20px 45px rgba(15,23,42,.35)', outline: '3px solid #f43f5e', willChange: 'transform' });
                                                    document.body.appendChild(ghost);
                                                    this.drag = { item, ghost, left: rect.left, top: rect.top, dx: x - rect.left, dy: y - rect.top, x, y, before: this.ids().join(',') };
                                                    this.place();
                                                    ghost.animate([{ transform: 'scale(1)' }, { transform: ghost.style.transform }], { duration: 160, easing: 'ease-out' });
                                                    Object.assign(item.style, { opacity: '0.35', outline: '2px dashed #f43f5e', outlineOffset: '-2px' });
                                                    document.body.style.userSelect = 'none';
                                                    if (navigator.vibrate) navigator.vibrate(20);
                                                    this.scroller = this.scrollParent();
                                                    this.loop();
                                                },
                                                place() { const d = this.drag; d.ghost.style.transform = `translate3d(${d.x - d.dx - d.left}px, ${d.y - d.dy - d.top}px, 0) scale(1.06) rotate(1.5deg)`; },
                                                move(event) {
                                                    if (!this.drag) {
                                                        if (!this.pressed) return;
                                                        const dist = Math.hypot(event.clientX - this.startX, event.clientY - this.startY);
                                                        if (this.pointerType === 'mouse') { if ((event.buttons & 1) && dist > 6) this.start(event.clientX, event.clientY); else return; }
                                                        else { if (this.pressTimer && dist > 10) this.release(); return; }
                                                    }
                                                    event.preventDefault();
                                                    this.drag.x = event.clientX; this.drag.y = event.clientY;
                                                    this.place();
                                                },
                                                hitTest() {
                                                    const d = this.drag;
                                                    const el = document.elementFromPoint(d.x, d.y);
                                                    const target = el ? el.closest('[data-photo-id]') : null;
                                                    if (!target || target === d.item || !this.$refs.grid.contains(target) || target.getAnimations().length) return;
                                                    const items = this.items();
                                                    const from = items.indexOf(d.item), to = items.indexOf(target);
                                                    const first = new Map(items.map(el => [el, el.getBoundingClientRect()]));
                                                    if (from < to) target.after(d.item); else target.before(d.item);
                                                    items.forEach(el => {
                                                        const a = first.get(el), b = el.getBoundingClientRect();
                                                        const dx = a.left - b.left, dy = a.top - b.top;
                                                        if (dx || dy) el.animate([{ transform: `translate(${dx}px, ${dy}px)` }, { transform: 'translate(0, 0)' }], { duration: 220, easing: 'cubic-bezier(.2, .8, .2, 1)' });
                                                    });
                                                    this.renumber();
                                                },
                                                renumber() { this.items().forEach((el, i) => { const badge = el.querySelector('[data-photo-number]'); if (badge) badge.textContent = i + 1; }); },
                                                scrollParent() {
                                                    let el = this.$refs.grid.parentElement;
                                                    while (el && el !== document.body) { if (/(auto|scroll)/.test(getComputedStyle(el).overflowY) && el.scrollHeight > el.clientHeight) return el; el = el.parentElement; }
                                                    return null;
                                                },
                                                loop() {
                                                    cancelAnimationFrame(this.raf);
                                                    const step = () => {
                                                        if (!this.drag) return;
                                                        const box = this.scroller ? this.scroller.getBoundingClientRect() : { top: 0, bottom: window.innerHeight };
                                                        const top = Math.max(box.top, 0), bottom = Math.min(box.bottom, window.innerHeight), edge = 90, y = this.drag.y;
                                                        let speed = 0;
                                                        if (y < top + edge) speed = -Math.min(22, Math.ceil((top + edge - y) / edge * 22));
                                                        else if (y > bottom - edge) speed = Math.min(22, Math.ceil((y - bottom + edge) / edge * 22));
                                                        if (speed) (this.scroller || window).scrollBy(0, speed);
                                                        this.hitTest();
                                                        this.raf = requestAnimationFrame(step);
                                                    };
                                                    this.raf = requestAnimationFrame(step);
                                                },
                                                release() {
                                                    clearTimeout(this.pressTimer); this.pressTimer = null;
                                                    if (this.pressed) this.pressed.style.transform = '';
                                                    this.pressed = null;
                                                },
                                                finish() {
                                                    const d = this.drag;
                                                    this.release();
                                                    if (!d) return;
                                                    this.drag = null;
                                                    cancelAnimationFrame(this.raf);
                                                    document.body.style.userSelect = '';
                                                    const rect = d.item.getBoundingClientRect();
                                                    const landing = d.ghost.animate([{ transform: d.ghost.style.transform }, { transform: `translate3d(${rect.left - d.left}px, ${rect.top - d.top}px, 0) scale(1)` }], { duration: 180, easing: 'ease-out', fill: 'forwards' });
                                                    landing.onfinish = () => { d.ghost.remove(); d.item.style.opacity = ''; d.item.style.outline = ''; d.item.style.outlineOffset = ''; };
                                                    const ids = this.ids();
                                                    if (ids.join(',') !== d.before) $wire.reorderExistingPhotos(ids);
                                                },
                                            }"
                                            x-on:pointerdown="down($event)" x-on:pointermove.window="move($event)" x-on:pointerup.window="finish()" x-on:pointercancel.window="finish()"
                                            x-on:touchmove="if (drag) $event.preventDefault()"
                                            x-on:contextmenu="if (drag || pressTimer) $event.preventDefault()">
                                            @foreach($existingPhotos as $photoIndex => $photo)
                                                <div wire:key="existing-photo-{{ $photo['id'] }}" data-photo-id="{{ $photo['id'] }}"
                                                    class="relative aspect-square rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-700 transition-transform duration-150 select-none cursor-grab active:cursor-grabbing" style="-webkit-touch-callout: none;">
                                                    <img src="{{ $photo['url'] }}" alt="Foto {{ $photoIndex + 1 }}" draggable="false" class="w-full h-full object-cover pointer-events-none">
                                                    <span data-photo-number class="absolute top-2 left-2 min-w-6 h-6 px-1.5 flex items-center justify-center bg-black/60 text-white text-xs font-semibold rounded-full">{{ $photoIndex + 1 }}</span>
                                                    <x-builder.delete-button method="removeExistingPhoto" :params="[$photo['id']]" title="Hapus foto galeri ini?" message="Foto akan dihapus permanen dari galeri dan undangan." :image="$photo['url']" label="Hapus" compact class="absolute top-2 right-2" />
                                                    <div class="absolute bottom-2 inset-x-2 flex items-center justify-between gap-2">
                                                        <button wire:click="moveExistingPhoto({{ $photo['id'] }}, 'up')" type="button" title="Geser ke kiri / lebih awal" @disabled($photoIndex === 0) class="w-8 h-8 flex items-center justify-center bg-white/90 text-slate-700 rounded-full shadow disabled:opacity-30 disabled:cursor-not-allowed hover:bg-white">◀</button>
                                                        <button wire:click="moveExistingPhoto({{ $photo['id'] }}, 'down')" type="button" title="Geser ke kanan / lebih akhir" @disabled($photoIndex === count($existingPhotos) - 1) class="w-8 h-8 flex items-center justify-center bg-white/90 text-slate-700 rounded-full shadow disabled:opacity-30 disabled:cursor-not-allowed hover:bg-white">▶</button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Upload New -->
                                <div>
                                    <label class="block w-full border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl p-8 text-center cursor-pointer hover:border-rose-400 transition-all">
                                        <input type="file" wire:model="photos" accept="image/*" multiple class="hidden">
                                        <div class="text-5xl mb-3">📷</div>
                                        <p class="text-slate-600 dark:text-slate-300 font-medium">Klik untuk upload foto galeri</p>
                                        <p class="text-xs text-slate-400 mt-1">Bisa pilih beberapa foto sekaligus (max 10MB per foto). Untuk hasil HD, upload file foto asli, bukan foto yang sudah dikirim lewat WhatsApp.</p>
                                    </label>
                                    <div wire:loading wire:target="photos" class="mt-3 text-center text-rose-500">
                                        <svg class="animate-spin w-6 h-6 mx-auto" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                        <p class="mt-2">Mengupload...</p>
                                    </div>
                                </div>

                                <!-- New Photo Previews -->
                                @if(count($photos) > 0)
                                    <div class="mt-6">
                                        <h4 class="text-sm font-medium text-slate-600 dark:text-slate-400 mb-3">Foto Baru (belum disimpan)</h4>
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                            @foreach($photos as $index => $photo)
                                                @if($photo)
                                                    <div class="relative group aspect-square rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-700 ring-2 ring-rose-500">
                                                        <img src="{{ $photo->temporaryUrl() }}" alt="Preview" class="w-full h-full object-cover">
                                                        <span class="absolute top-2 left-2 px-2 py-1 bg-rose-500 text-white text-xs rounded-full">Baru</span>
                                                        <button wire:click="removePhoto({{ $index }})" type="button" title="Batalkan foto ini" class="absolute top-2 right-2 px-2 py-1 text-[11px] font-semibold rounded-lg bg-white/95 text-slate-700 shadow hover:bg-white">✕ Batal</button>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- TAB: TAMU --}}
                    @if($tab === 'tamu')
                        <div class="space-y-6">
                            <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
                                <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
                                    👥 Daftar Tamu
                                </h2>
                                <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Kelola tamu undangan dan kirim link personal via WhatsApp</p>
                            </div>

                            @if(!$invitationId)
                                <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl p-4 flex items-center gap-3">
                                    <span class="text-2xl">⚠️</span>
                                    <p class="text-amber-700 dark:text-amber-300">Simpan undangan terlebih dahulu untuk menambahkan tamu.</p>
                                </div>
                            @else
                                <!-- Quick Add via Text -->
                                <div class="bg-slate-50 dark:bg-slate-700/50 rounded-xl p-4 md:p-5">
                                    <h4 class="font-medium text-slate-700 dark:text-slate-200 mb-3 flex items-center gap-2">
                                        ✏️ Tambah Cepat
                                    </h4>
                                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-3">Pisahkan nama tamu dengan koma atau enter</p>
                                    <textarea 
                                        wire:model="guestInput" 
                                        rows="3" 
                                        class="w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-700 resize-none text-slate-800 dark:text-white"
                                        placeholder="Bapak Budi, Ibu Siti, Pak Ahmad, Bu Rina"
                                    ></textarea>
                                    <button 
                                        wire:click="addGuestsFromText"
                                        wire:loading.attr="disabled"
                                        class="mt-3 px-5 py-2.5 bg-rose-500 text-white font-medium rounded-lg hover:bg-rose-600 transition-all flex items-center gap-2"
                                    >
                                        <span wire:loading.remove wire:target="addGuestsFromText">+ Tambah Tamu</span>
                                        <span wire:loading wire:target="addGuestsFromText">Menambahkan...</span>
                                    </button>
                                </div>

                                <!-- Upload CSV/Excel -->
                                <div class="bg-slate-50 dark:bg-slate-700/50 rounded-xl p-4 md:p-5">
                                    <h4 class="font-medium text-slate-700 dark:text-slate-200 mb-3 flex items-center gap-2">
                                        📁 Import dari File
                                    </h4>
                                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-3">Upload file CSV dengan kolom: nama, telepon (opsional)</p>
                                    
                                    <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                                        <div class="flex-1">
                                            <input 
                                                type="file" 
                                                wire:model="guestFile"
                                                accept=".csv,.txt,.xlsx,.xls"
                                                class="w-full px-4 py-2.5 border-2 border-slate-200 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm"
                                            >
                                        </div>
                                        <button 
                                            wire:click="importGuestsFromFile"
                                            wire:loading.attr="disabled"
                                            class="px-5 py-2.5 bg-emerald-500 text-white font-medium rounded-lg hover:bg-emerald-600 transition-all"
                                        >
                                            <span wire:loading.remove wire:target="importGuestsFromFile">📥 <span class="inline sm:hidden">Import File</span><span class="hidden sm:inline">Import</span></span>
                                            <span wire:loading wire:target="importGuestsFromFile">Importing...</span>
                                        </button>
                                    </div>
                                    @error('guestFile') <span class="text-rose-500 text-sm mt-2 block">{{ $message }}</span> @enderror
                                </div>

                                <!-- Guest List -->
                                @if(count($guests) > 0)
                                    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                                        <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                                            <h4 class="font-medium text-slate-700 dark:text-slate-200">
                                                Daftar Tamu ({{ count($guests) }})
                                            </h4>
                                        </div>
                                        
                                        <div class="overflow-x-auto">
                                            <table class="w-full text-sm">
                                                <thead class="bg-slate-50 dark:bg-slate-700/50">
                                                    <tr>
                                                        <th class="px-4 py-3 text-left font-medium text-slate-600 dark:text-slate-300">#</th>
                                                        <th class="px-4 py-3 text-left font-medium text-slate-600 dark:text-slate-300">Nama</th>
                                                        <th class="px-4 py-3 text-left font-medium text-slate-600 dark:text-slate-300">Status</th>
                                                        <th class="px-4 py-3 text-center font-medium text-slate-600 dark:text-slate-300">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                                                    @foreach($guests as $index => $guest)
                                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30">
                                                        <td class="px-4 py-3 text-slate-500">{{ $index + 1 }}</td>
                                                        <td class="px-4 py-3 font-medium text-slate-800 dark:text-white">{{ $guest['name'] }}</td>
                                                        <td class="px-4 py-3">
                                                            @if($guest['status'] === 'confirmed')
                                                                <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-medium">✓ Hadir</span>
                                                            @elseif($guest['status'] === 'declined')
                                                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">✗ Tidak Hadir</span>
                                                            @else
                                                                <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded-full text-xs font-medium">Pending</span>
                                                            @endif
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <div class="flex items-center justify-center gap-2">
                                                                <!-- Copy Link -->
                                                                <button 
                                                                    onclick="navigator.clipboard.writeText('{{ $this->getGuestShareUrl($guest['name']) }}'); this.innerHTML='✓'; setTimeout(() => this.innerHTML='🔗', 1000);"
                                                                    class="w-8 h-8 bg-slate-100 dark:bg-slate-600 rounded-lg flex items-center justify-center hover:bg-slate-200 dark:hover:bg-slate-500 transition-colors"
                                                                    title="Salin Link"
                                                                >🔗</button>
                                                                
                                                                <!-- WhatsApp -->
                                                                <a 
                                                                    href="{{ $this->getGuestWhatsAppUrl($guest['name'], $guest['phone_number'] ?? null) }}"
                                                                    target="_blank"
                                                                    class="w-8 h-8 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center hover:bg-green-200 dark:hover:bg-green-800/50 transition-colors"
                                                                    title="Kirim WhatsApp"
                                                                >📱</a>
                                                                
                                                                <!-- Delete -->
                                                                <button 
                                                                    wire:click="deleteGuest({{ $guest['id'] }})"
                                                                    wire:confirm="Hapus tamu '{{ $guest['name'] }}'?"
                                                                    class="w-8 h-8 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center hover:bg-red-200 dark:hover:bg-red-800/50 transition-colors"
                                                                    title="Hapus"
                                                                >🗑️</button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-slate-50 dark:bg-slate-700/50 rounded-xl p-8 text-center">
                                        <div class="w-16 h-16 bg-slate-200 dark:bg-slate-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <span class="text-3xl">👥</span>
                                        </div>
                                        <p class="text-slate-500 dark:text-slate-400">Belum ada tamu ditambahkan</p>
                                        <p class="text-slate-400 dark:text-slate-500 text-sm mt-1">Tambahkan tamu menggunakan form di atas</p>
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endif

                    {{-- TAB: SETTINGS --}}
                    @if($tab === 'settings')
                        <div class="space-y-6">
                            <div class="border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
                                <h2 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
                                    ⚙️ Pengaturan
                                </h2>
                                <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Tema, musik, dan fitur lainnya</p>
                            </div>

                            <!-- Theme Selection -->
                            <div x-data="{ showAll: !@js(old('theme_id', $this->theme_id)) }">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 gap-2">
                                    <div>
                                        <label class="block text-base font-bold text-slate-800 dark:text-slate-200">Katalog Tema *</label>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Pilih desain dari puluhan template eksklusif</p>
                                    </div>
                                    <span class="inline-flex items-center justify-center px-3 py-1 bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-300 text-xs font-bold rounded-full border border-rose-200 dark:border-rose-800 shrink-0 self-start sm:self-auto w-fit">
                                        {{ count($this->themes) }} Kombinasi Tersedia
                                    </span>
                                </div>
                                
                                <!-- Selected Theme View -->
                                @if($this->theme_id)
                                    @php $selectedTheme = $this->themes->firstWhere('id', $this->theme_id); @endphp
                                    @if($selectedTheme)
                                        <div x-show="!showAll" x-collapse>
                                            <div class="flex flex-col sm:flex-row gap-6 bg-white dark:bg-slate-800 p-5 rounded-2xl border-2 border-rose-500 shadow-xl shadow-rose-500/10 mb-6 relative overflow-hidden">
                                                <div class="absolute inset-0 bg-gradient-to-br from-rose-50 to-transparent dark:from-rose-900/20 dark:to-transparent pointer-events-none"></div>
                                                
                                                <div class="w-32 sm:w-40 shrink-0 aspect-[4/5] rounded-xl overflow-hidden relative shadow-md ring-1 ring-slate-200 dark:ring-slate-700 z-10">
                                                    @if($selectedTheme->protected_thumbnail)
                                                        <img src="{{ $selectedTheme->protected_thumbnail }}" class="w-full h-full object-cover">
                                                    @else
                                                        <div class="absolute inset-0 opacity-80 mix-blend-multiply bg-gradient-to-br from-white to-black"></div>
                                                        <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, {{ $selectedTheme->background_color ?? '#f8fafc' }} 0%, {{ $selectedTheme->secondary_color ?? '#e2e8f0' }} 100%);">
                                                            <span class="text-5xl opacity-80 drop-shadow-lg">
                                                                {{ $selectedTheme->invitationType()->emoji() }}
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>
                                                
                                                <div class="flex-1 flex flex-col justify-center z-10">
                                                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300 rounded-lg text-xs font-bold w-fit mb-3">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                        Tema Aktif Saat Ini
                                                    </div>
                                                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $selectedTheme->name }}</h3>
                                                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 mb-6 max-w-sm relative">
                                                        Tema ini akan diterapkan pada undangan Anda. Semua layout dan pengaturan visual telah disesuaikan dengan template otomatis.
                                                    </p>
                                                    
                                                    <div class="flex flex-wrap items-center gap-2.5">
                                                        <button @click="showAll = true" type="button" class="w-full sm:w-auto px-5 py-2.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 font-semibold rounded-xl transition-colors border border-slate-200 dark:border-slate-600 flex items-center justify-center gap-2">
                                                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                                            Ganti Tema
                                                        </button>
                                                        <a
                                                            href="{{ route('invitation.demo', ['type' => $selectedTheme->invitationType()->value, 'theme' => $selectedTheme->slug]) }}"
                                                            target="_blank"
                                                            class="w-full sm:w-auto px-4 py-2.5 bg-white dark:bg-slate-800 hover:bg-rose-50 dark:hover:bg-slate-700 text-rose-600 dark:text-rose-400 font-semibold rounded-xl transition-colors border border-rose-200 dark:border-slate-600 flex items-center justify-center gap-1.5 text-sm"
                                                        >
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                            Preview Demo
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif

                                <div x-show="showAll" x-collapse>
                                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5">
                                        @foreach($this->themes as $theme)
                                            <label class="relative cursor-pointer group select-none">
                                                <input type="radio" wire:model.live="theme_id" value="{{ $theme->id }}" @click="setTimeout(() => showAll = false, 400)" class="sr-only peer">
                                                
                                                <!-- Card Container -->
                                                <div class="bg-white dark:bg-slate-800 rounded-2xl overflow-hidden ring-1 ring-slate-200 dark:ring-slate-700/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-rose-500/10 hover:ring-rose-300 peer-checked:ring-4 peer-checked:ring-rose-500 peer-checked:shadow-xl peer-checked:shadow-rose-500/20">
                                                    
                                                    <!-- Image Container -->
                                                    <div class="aspect-[4/5] relative bg-slate-100 dark:bg-slate-900 overflow-hidden">
                                                        @if($theme->protected_thumbnail)
                                                            <img src="{{ $theme->protected_thumbnail }}" alt="{{ $theme->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                                        @else
                                                            <div class="absolute inset-0 opacity-80 mix-blend-multiply bg-gradient-to-br from-white to-black"></div>
                                                            <div class="w-full h-full transition-transform duration-700 group-hover:scale-110 flex items-center justify-center" style="background: linear-gradient(135deg, {{ $theme->background_color ?? '#f8fafc' }} 0%, {{ $theme->secondary_color ?? '#e2e8f0' }} 100%);">
                                                                <span class="text-6xl drop-shadow-lg opacity-80">
                                                                    {{ $theme->invitationType()->emoji() }}
                                                                </span>
                                                            </div>
                                                        @endif
    
                                                        <!-- Gradient Overlay for Contrast -->
                                                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent opacity-80"></div>
    
                                                        <!-- Premium Badge -->
                                                        @if($theme->is_premium)
                                                            <div class="absolute top-3 left-3 px-2 py-1 bg-gradient-to-r from-amber-400 to-amber-600 text-white text-[10px] font-bold tracking-wider uppercase rounded-full shadow-lg backdrop-blur-md flex items-center gap-1 border border-amber-300/30">
                                                                <span>👑</span> Pro
                                                            </div>
                                                        @endif
    
                                                        <!-- Selected Checkmark Top Right -->
                                                        <div class="absolute top-3 right-3 w-8 h-8 rounded-full bg-rose-500 text-white flex items-center justify-center shadow-lg transform scale-0 peer-checked:scale-100 transition-transform duration-300 ease-out z-10 ring-4 ring-white/20">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                        </div>
    
                                                        <!-- Color Info overlay bottom -->
                                                        <div class="absolute bottom-0 left-0 right-0 p-4 transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                                            <div class="flex items-center justify-between gap-2">
                                                                <h4 class="font-bold text-white text-base truncate drop-shadow-md">{{ $theme->name }}</h4>
                                                                <a
                                                                    href="{{ route('invitation.demo', ['type' => $theme->invitationType()->value, 'theme' => $theme->slug]) }}"
                                                                    target="_blank"
                                                                    @click.stop
                                                                    class="px-2 py-0.5 rounded-md bg-white/90 hover:bg-white text-slate-900 text-[10px] font-semibold transition-colors shrink-0"
                                                                >
                                                                    Demo
                                                                </a>
                                                            </div>
                                                            
                                                            <div class="flex items-center gap-2 mt-2 opacity-100 group-hover:opacity-100 transition-opacity">
                                                                <div class="flex -space-x-1">
                                                                    <div class="w-5 h-5 rounded-full border-2 border-slate-900 shadow-sm relative z-30" style="background-color: {{ $theme->primary_color ?? '#d97706' }}"></div>
                                                                    <div class="w-5 h-5 rounded-full border-2 border-slate-900 shadow-sm relative z-20" style="background-color: {{ $theme->accent_color ?? '#f59e0b' }}"></div>
                                                                    <div class="w-5 h-5 rounded-full border-2 border-slate-900 shadow-sm relative z-10" style="background-color: {{ $theme->background_color ?? '#ffffff' }}"></div>
                                                                </div>
                                                                <span class="text-[10px] text-slate-300 font-medium truncate flex-1 uppercase tracking-wider">{{ $theme->heading_font ?? 'Modern' }}</span>
                                                            </div>
                                                        </div>
    
                                                        <!-- Overlay on Checked -->
                                                        <div class="absolute inset-0 bg-rose-500/10 pointer-events-none opacity-0 peer-checked:opacity-100 transition-opacity duration-300"></div>
                                                    </div>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                    
                                    @if($this->theme_id)
                                        <div class="mt-4 flex justify-end">
                                            <button @click="showAll = false" type="button" class="px-4 py-2 text-sm text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200">
                                                Batal, tetap pakai {{ $this->themes->firstWhere('id', $this->theme_id)?->name }}
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                
                                @error('theme_id') 
                                    <div class="mt-3 flex items-center gap-2 text-rose-500 bg-rose-50 dark:bg-rose-900/20 px-3 py-2 rounded-lg text-sm border border-rose-200 dark:border-rose-800">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $message }}
                                    </div> 
                                @enderror
                            </div>

                            <!-- Personalization -->
                            <div class="space-y-4 border-t border-slate-200 dark:border-slate-700 pt-6">
                                <h4 class="font-medium text-slate-700 dark:text-slate-300 flex items-center gap-2">
                                    🖌️ Personalisasi Tampilan
                                </h4>
                                
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-2">Warna Utama</label>
                                        <div class="flex items-center gap-3">
                                            <input 
                                                wire:model.live="settings.primary_color" 
                                                type="color" 
                                                class="h-10 w-20 p-1 rounded cursor-pointer bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600"
                                            >
                                            <span class="text-sm font-mono text-slate-500 bg-slate-100 dark:bg-slate-800 px-2 py-1 rounded">
                                                {{ $this->settings['primary_color'] ?? '#d97706' }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    {{-- Future: Font Selection --}}
                                </div>

                                @if($this->type === 'wedding')
                                    @php $selectedThemeSlug = optional($this->themes->firstWhere('id', $this->theme_id))->slug; @endphp
                                    @if($selectedThemeSlug && str_contains($selectedThemeSlug, 'silent-haven'))
                                        <p class="text-xs text-amber-700 bg-amber-50 dark:bg-amber-900/30 dark:text-amber-200 px-3 py-2 rounded-lg">
                                            Tema 3D Naungan Hening tidak memakai Warna Utama. Untuk mengganti warna tulisan, gunakan <strong>Warna Tulisan</strong> di bawah ini.
                                        </p>
                                    @endif
                                    <!-- Warna Tulisan (Opsional) -->
                                    <div id="builder-text-color" class="p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl space-y-3">
                                        <div class="flex items-center gap-3">
                                            <span class="text-2xl">🎨</span>
                                            <div>
                                                <p class="font-medium text-slate-700 dark:text-slate-200">Warna Tulisan</p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">Ganti warna semua tulisan di undangan (aktif di tema 3D Naungan Hening). Pilih "Bawaan Tema" untuk kembali ke warna asli.</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-2 sm:ml-12">
                                            <button wire:click="applyTextColorPreset('')" type="button" @class([
                                                'px-3 py-1.5 text-xs font-medium rounded-lg border transition-colors',
                                                'border-rose-500 bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-200' => $this->text_color === '',
                                                'border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700' => $this->text_color !== '',
                                            ])>Bawaan Tema</button>
                                            @foreach(['#800000' => 'Maroon', '#5C1A1B' => 'Maroon Tua', '#3B2A20' => 'Cokelat Tua', '#1F1F1F' => 'Hitam'] as $presetHex => $presetLabel)
                                                <button wire:click="applyTextColorPreset('{{ $presetHex }}')" type="button" @class([
                                                    'px-3 py-1.5 text-xs font-medium rounded-lg border flex items-center gap-1.5 transition-colors',
                                                    'border-rose-500 bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-200' => strtoupper($this->text_color) === $presetHex,
                                                    'border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700' => strtoupper($this->text_color) !== $presetHex,
                                                ])>
                                                    <span class="w-3.5 h-3.5 rounded-full border border-black/10" style="background-color: {{ $presetHex }}"></span>{{ $presetLabel }}
                                                </button>
                                            @endforeach
                                            <label class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-300">
                                                Lainnya
                                                <input wire:model.live="text_color" type="color" value="{{ $this->text_color !== '' ? $this->text_color : '#800000' }}" class="h-8 w-12 p-0.5 rounded cursor-pointer bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600">
                                            </label>
                                            @if($this->text_color !== '')
                                                <span class="text-xs font-mono text-slate-500 bg-white dark:bg-slate-800 px-2 py-1 rounded">{{ strtoupper($this->text_color) }}</span>
                                            @endif
                                        </div>
                                        @error('text_color') <span class="text-rose-500 text-xs block sm:ml-12">{{ $message }}</span> @enderror
                                    </div>

                                @endif
                            </div>

                            <!-- Feature Toggles -->
                            <div class="space-y-4">
                                <h4 class="font-medium text-slate-700 dark:text-slate-300">Fitur</h4>
                                
                                <label class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl">⏰</span>
                                        <div>
                                            <p class="font-medium text-slate-700 dark:text-slate-200">Countdown Timer</p>
                                            <p class="text-xs text-slate-500">Tampilkan hitung mundur ke hari H</p>
                                        </div>
                                    </div>
                                    <input type="checkbox" wire:model.live="countdown_enabled" class="w-5 h-5 rounded text-rose-500 focus:ring-rose-500">
                                </label>

                                <label class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl">💬</span>
                                        <div>
                                            <p class="font-medium text-slate-700 dark:text-slate-200">RSVP & Ucapan</p>
                                            <p class="text-xs text-slate-500">Tamu bisa konfirmasi kehadiran & kirim ucapan</p>
                                        </div>
                                    </div>
                                    <input type="checkbox" wire:model.live="rsvp_wishes_enabled" class="w-5 h-5 rounded text-rose-500 focus:ring-rose-500">
                                </label>

                                <label class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl">📸</span>
                                        <div>
                                            <p class="font-medium text-slate-700 dark:text-slate-200">Galeri Foto</p>
                                            <p class="text-xs text-slate-500">Tampilkan foto-foto di undangan</p>
                                        </div>
                                    </div>
                                    <input type="checkbox" wire:model.live="gallery_enabled" class="w-5 h-5 rounded text-rose-500 focus:ring-rose-500">
                                </label>

                                <label class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl">🎵</span>
                                        <div>
                                            <p class="font-medium text-slate-700 dark:text-slate-200">Background Music</p>
                                            <p class="text-xs text-slate-500">Putar musik di undangan</p>
                                        </div>
                                    </div>
                                    <input type="checkbox" wire:model.live="music_enabled" class="w-5 h-5 rounded text-rose-500 focus:ring-rose-500">
                                </label>

                                @if($this->music_enabled)
                                    <div class="ml-12 border border-slate-200 dark:border-slate-700 p-4 rounded-xl">
                                        <label class="block text-sm text-slate-600 dark:text-slate-400 mb-3 font-medium">Pilihan Latar Belakang Musik</label>
                                        <div class="space-y-3 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                                            @foreach($this->backgroundMusics as $music)
                                            <div class="flex items-start gap-3 p-3 border {{ $this->music_id == $music->id ? 'border-rose-500 bg-rose-50 dark:bg-rose-900/20' : 'border-slate-200 dark:border-slate-600' }} rounded-lg hover:border-rose-400 transition-colors">
                                                <input type="radio" wire:model.live="music_id" value="{{ $music->id }}" id="music-{{ $music->id }}" class="w-4 h-4 text-rose-500 focus:ring-rose-500 mt-1 cursor-pointer">
                                                <div class="flex-1 min-w-0">
                                                    <label for="music-{{ $music->id }}" class="block cursor-pointer">
                                                        <div class="font-medium text-slate-800 dark:text-white">{{ $music->title }}</div>
                                                        <div class="text-xs text-slate-500 mb-2">{{ $music->artist ?: 'Unknown Artist' }}</div>
                                                    </label>
                                                    <audio controls wire:key="builder-music-{{ $music->id }}-{{ md5((string) $music->file_path) }}" src="{{ $music->url }}" class="h-8 w-full max-w-[240px]" preload="none"></audio>
                                                </div>
                                            </div>
                                            @endforeach
                                            <div class="flex gap-3 p-3 border {{ empty($this->music_id) ? 'border-amber-500 bg-amber-50 dark:bg-amber-900/20' : 'border-slate-200 dark:border-slate-600' }} rounded-lg cursor-pointer hover:border-amber-400 transition-colors">
                                                <input type="radio" wire:model.live="music_id" value="" id="music-none" class="w-4 h-4 text-amber-500 focus:ring-amber-500 mt-1">
                                                <label for="music-none" class="flex-1 cursor-pointer">
                                                    <div class="font-medium text-slate-800 dark:text-white">Gunakan Musik Lama / Manual URL</div>
                                                    <div class="text-xs text-slate-500">Pilih ini jika menggunakan URL audio eksternal.</div>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        @if(empty($this->music_id))
                                            <div class="mt-4 pt-4 border-t border-slate-200 dark:border-slate-700 space-y-3">
                                                <div>
                                                    <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Upload File Musik Custom (MP3/WAV/M4A/OGG/AAC/WEBM, Max 10MB)</label>
                                                    <input type="file" wire:model="musicUpload" accept=".mp3,.wav,.m4a,.ogg,.aac,.webm,audio/*"
                                                        class="block w-full text-sm text-slate-500 dark:text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 p-1 cursor-pointer">
                                                    <div wire:loading wire:target="musicUpload" class="text-xs text-rose-600 mt-1">Mengunggah file musik...</div>
                                                    @error('musicUpload') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                                </div>

                                                @if(!empty($this->music_url))
                                                    @php
                                                        $customMusicPreviewUrl = str_starts_with($this->music_url, 'http')
                                                            ? $this->music_url
                                                            : img_url(preg_replace('#^/?storage/#', '', ltrim((string) $this->music_url, '/')));
                                                    @endphp
                                                    <div class="flex flex-col sm:flex-row sm:items-center gap-2 p-2.5 bg-slate-50 dark:bg-slate-700/50 rounded-lg">
                                                        <audio controls wire:key="custom-music-{{ md5((string) $this->music_url) }}" src="{{ $customMusicPreviewUrl }}" class="h-8 flex-1 max-w-full" preload="none"></audio>
                                                        <x-builder.delete-button method="removeMusic" title="Hapus musik?" message="Lagu latar akan dihapus dari undangan." label="Hapus Musik" class="self-start sm:self-center" />
                                                    </div>
                                                @endif

                                                <div>
                                                    <label class="block text-sm text-slate-600 dark:text-slate-400 mb-1">Atau URL Musik Eksternal (opsional)</label>
                                                    <input wire:model.blur="music_url" type="text" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700" placeholder="https://example.com/music.mp3">
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                <label class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl">🎁</span>
                                        <div>
                                            <p class="font-medium text-slate-700 dark:text-slate-200">Gift / Angpao Digital</p>
                                            <p class="text-xs text-slate-500">Tampilkan rekening untuk transfer</p>
                                        </div>
                                    </div>
                                    <input type="checkbox" wire:model.live="gift_enabled" class="w-5 h-5 rounded text-rose-500 focus:ring-rose-500">
                                </label>

                                @if($this->gift_enabled)
                                    <div class="ml-12 space-y-3">
                                        @foreach($this->bank_accounts as $index => $account)
                                            <div class="flex gap-2 items-start">
                                                <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                                                    <input wire:model.blur="bank_accounts.{{ $index }}.bank" type="text" class="px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm" placeholder="Bank">
                                                    <input wire:model.blur="bank_accounts.{{ $index }}.account_number" type="text" class="px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm" placeholder="No. Rekening">
                                                    <input wire:model.blur="bank_accounts.{{ $index }}.account_name" type="text" class="px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm" placeholder="Atas Nama">
                                                </div>
                                                <x-builder.delete-button method="removeGiftAccount" :params="[$index]" title="Hapus rekening ini?" message="Data bank, nomor, dan nama pemilik rekening ini akan dihapus." label="Hapus" class="mt-0.5 sm:mt-0 h-9" />
                                            </div>
                                        @endforeach
                                        <button wire:click="addGiftAccount" type="button" class="text-rose-500 text-sm font-medium hover:text-rose-600">+ Tambah Rekening</button>

                                        @if($this->type === 'wedding')
                                            @php
                                                $defaultGiftRecipient = \App\Domain\Invitations\Definitions\WeddingTypeDefinition::defaultGiftRecipient($this->groom_nickname, $this->bride_nickname, $this->name_order);
                                                $defaultGiftAddress = \App\Domain\Invitations\Definitions\WeddingTypeDefinition::defaultGiftAddress($this->event_type, $this->akad_address, $this->akad_venue, $this->resepsi_address, $this->resepsi_venue);
                                            @endphp
                                            <div id="builder-gift-address" class="border border-slate-200 dark:border-slate-700 p-4 rounded-xl bg-white dark:bg-slate-800/60 space-y-3">
                                                <label class="flex items-center justify-between gap-3 cursor-pointer">
                                                    <span>
                                                        <span class="block text-sm font-medium text-slate-700 dark:text-slate-200">📦 Kirim Kado (alamat fisik)</span>
                                                        <span class="block text-xs text-slate-500 dark:text-slate-400">Tampilkan kartu nama & alamat penerima kado di undangan</span>
                                                    </span>
                                                    <input type="checkbox" wire:model.live="gift_address_enabled" class="w-5 h-5 rounded text-rose-500 focus:ring-rose-500">
                                                </label>
                                                @if($this->gift_address_enabled)
                                                    <div class="space-y-1.5">
                                                        <div class="flex items-center justify-between gap-2">
                                                            <label for="builder-gift-recipient" class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama Penerima</label>
                                                            <button wire:click="resetGiftRecipientDefault" type="button" class="px-2.5 py-1 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer">Reset Default</button>
                                                        </div>
                                                        <input id="builder-gift-recipient" wire:model.blur="gift_recipient" type="text" maxlength="150" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500" placeholder="{{ $defaultGiftRecipient ?: 'Nama penerima kado' }}">
                                                        @error('gift_recipient') <span class="text-rose-500 text-xs block">{{ $message }}</span> @enderror
                                                    </div>
                                                    <div class="space-y-1.5">
                                                        <div class="flex items-center justify-between gap-2">
                                                            <label for="builder-gift-address-input" class="text-sm font-medium text-slate-700 dark:text-slate-300">Alamat Penerima</label>
                                                            <button wire:click="resetGiftAddressDefault" type="button" class="px-2.5 py-1 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer">Reset Default</button>
                                                        </div>
                                                        <textarea id="builder-gift-address-input" wire:model.blur="gift_address" rows="3" maxlength="500" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500" placeholder="{{ $defaultGiftAddress ?: 'Alamat lengkap pengiriman kado' }}"></textarea>
                                                        @error('gift_address') <span class="text-rose-500 text-xs block">{{ $message }}</span> @enderror
                                                    </div>
                                                    <p class="text-xs text-slate-500 dark:text-slate-400">Default: nama panggilan mempelai dan alamat acara. Kosongkan atau tekan Reset Default untuk kembali ke nilai default.</p>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                @if($this->type === 'wedding')
                                    <!-- Hashtag Pernikahan (Opsional) -->
                                    <label id="builder-hashtag-toggle" class="flex items-center justify-between gap-3 p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl cursor-pointer">
                                        <div class="flex items-center gap-3">
                                            <span class="text-2xl">🏷️</span>
                                            <div>
                                                <p class="font-medium text-slate-700 dark:text-slate-200">Hashtag Pernikahan</p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">Pilih Ada atau Tiada untuk menampilkan hashtag khusus (aktif di tema percontohan 3D Naungan Hening)</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2.5 shrink-0">
                                            <span @class([
                                                'px-2.5 py-0.5 rounded-full text-[11px] font-semibold',
                                                'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300' => $this->hashtag_enabled,
                                                'bg-slate-200 text-slate-600 dark:bg-slate-600 dark:text-slate-300' => ! $this->hashtag_enabled,
                                            ])>
                                                {{ $this->hashtag_enabled ? 'Ada' : 'Tiada' }}
                                            </span>
                                            <input type="checkbox" wire:model.live="hashtag_enabled" class="w-5 h-5 rounded text-rose-500 focus:ring-rose-500">
                                        </div>
                                    </label>

                                    @if($this->hashtag_enabled)
                                        <div class="ml-0 sm:ml-12 border border-slate-200 dark:border-slate-700 p-4 rounded-xl bg-white dark:bg-slate-800/60 space-y-2.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <label for="builder-hashtag-input" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Teks Hashtag</label>
                                                <button wire:click="resetHashtagDefault" type="button" class="px-2.5 py-1 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer">
                                                    Reset Default
                                                </button>
                                            </div>
                                            <input id="builder-hashtag-input" wire:model.blur="hashtag" type="text" maxlength="80" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500" placeholder="#AndiRina">
                                            <p class="text-xs text-slate-500 dark:text-slate-400">Default otomatis diambil dari nama panggilan mempelai dan bebas Anda ubah (contoh: <span class="font-mono">#AndiRina2026</span>).</p>
                                            @error('hashtag') <span class="text-rose-500 text-xs block">{{ $message }}</span> @enderror
                                        </div>
                                    @endif

                                    <!-- Turut Mengundang (Opsional) -->
                                    <label id="builder-turut-mengundang-toggle" class="flex items-center justify-between gap-3 p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl cursor-pointer">
                                        <div class="flex items-center gap-3">
                                            <span class="text-2xl">🤝</span>
                                            <div>
                                                <p class="font-medium text-slate-700 dark:text-slate-200">Bagian Turut Mengundang</p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">Pilih Ada atau Tiada untuk menampilkan daftar keluarga/pihak turut mengundang (aktif di tema percontohan 3D Naungan Hening)</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2.5 shrink-0">
                                            <span @class([
                                                'px-2.5 py-0.5 rounded-full text-[11px] font-semibold',
                                                'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300' => $this->turut_mengundang_enabled,
                                                'bg-slate-200 text-slate-600 dark:bg-slate-600 dark:text-slate-300' => ! $this->turut_mengundang_enabled,
                                            ])>
                                                {{ $this->turut_mengundang_enabled ? 'Ada' : 'Tiada' }}
                                            </span>
                                            <input type="checkbox" wire:model.live="turut_mengundang_enabled" class="w-5 h-5 rounded text-rose-500 focus:ring-rose-500">
                                        </div>
                                    </label>

                                    @if($this->turut_mengundang_enabled)
                                        <div class="ml-0 sm:ml-12 border border-slate-200 dark:border-slate-700 p-4 rounded-xl bg-white dark:bg-slate-800/60 space-y-2.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <label for="builder-turut-mengundang-input" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Daftar Turut Mengundang</label>
                                                <button wire:click="resetTurutMengundangDefault" type="button" class="px-2.5 py-1 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer">
                                                    Reset Default
                                                </button>
                                            </div>
                                            <textarea id="builder-turut-mengundang-input" wire:model.blur="turut_mengundang" rows="5" class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-sm resize-y focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500" placeholder="Keluarga Besar Mempelai Pria&#10;Bpk. Budiman &amp; Ibu Siti&#10;&#10;Keluarga Besar Mempelai Wanita&#10;Bpk. Ahmad &amp; Ibu Dewi"></textarea>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">Default otomatis diambil dari data orang tua mempelai. Gunakan baris baru untuk memisahkan setiap nama atau keluarga besar.</p>
                                            @error('turut_mengundang') <span class="text-rose-500 text-xs block">{{ $message }}</span> @enderror
                                        </div>
                                    @endif

                                    <!-- Photobooth tamu -->
                                    <label id="builder-photobooth-toggle" class="flex items-center justify-between gap-3 p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl cursor-pointer">
                                        <div class="flex items-center gap-3">
                                            <span class="text-2xl">📸</span>
                                            <div>
                                                <p class="font-medium text-slate-700 dark:text-slate-200">Photobooth Tamu</p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">Tamu bisa berfoto dengan bingkai undangan (nama & tanggal) lewat tombol kamera, lalu menyimpan atau membagikan hasilnya (aktif di tema 3D Naungan Hening)</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2.5 shrink-0">
                                            <span @class([
                                                'px-2.5 py-0.5 rounded-full text-[11px] font-semibold',
                                                'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300' => $this->photobooth_enabled,
                                                'bg-slate-200 text-slate-600 dark:bg-slate-600 dark:text-slate-300' => ! $this->photobooth_enabled,
                                            ])>
                                                {{ $this->photobooth_enabled ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                            <input type="checkbox" wire:model.live="photobooth_enabled" class="w-5 h-5 rounded text-rose-500 focus:ring-rose-500">
                                        </div>
                                    </label>

                                    @if($this->photobooth_enabled)
                                        <!-- Bingkai Photobooth Sendiri (Opsional) -->
                                        <div id="builder-photobooth-frame" class="p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl space-y-3">
                                            <div class="flex items-center gap-3">
                                                <span class="text-2xl">🖼️</span>
                                                <div>
                                                    <p class="font-medium text-slate-700 dark:text-slate-200">Bingkai Photobooth Sendiri <span class="text-xs font-normal text-slate-400">(opsional)</span></p>
                                                    <p class="text-xs text-slate-500 dark:text-slate-400">Upload bingkai buatan sendiri (PNG transparan, 1080x1920). Bingkai ini jadi pilihan utama tamu, bingkai bawaan tema tetap bisa dipilih. Kosongkan untuk memakai bingkai bawaan saja.</p>
                                                </div>
                                            </div>
                                            <div class="sm:ml-12 space-y-3">
                                                @if($this->photobooth_frame)
                                                    <div class="flex flex-wrap items-end gap-4">
                                                        <div class="relative w-28 aspect-[9/16] rounded-xl overflow-hidden border border-slate-200 dark:border-slate-600 shadow-sm bg-gradient-to-br from-rose-200 via-amber-100 to-sky-200" title="Pratinjau bingkai">
                                                            <img src="{{ img_url($this->photobooth_frame) }}" alt="Bingkai photobooth" class="absolute inset-0 w-full h-full object-cover">
                                                        </div>
                                                        <div class="flex flex-col items-start gap-2">
                                                            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer transition-colors">
                                                                <input type="file" wire:model="photoboothFrameUpload" accept="image/png,image/webp" class="hidden">
                                                                Ganti Bingkai
                                                            </label>
                                                            <x-builder.delete-button method="removePhotoboothFrame" title="Hapus bingkai photobooth?" message="Tamu akan kembali memakai bingkai bawaan tema." :image="img_url($this->photobooth_frame)" label="Hapus Bingkai" />
                                                        </div>
                                                    </div>
                                                @else
                                                    <label class="block w-full border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl p-5 text-center cursor-pointer hover:border-rose-400 transition-all bg-white/70 dark:bg-slate-800/50">
                                                        <input type="file" wire:model="photoboothFrameUpload" accept="image/png,image/webp" class="hidden">
                                                        <div class="text-3xl mb-1.5">✨</div>
                                                        <p class="text-sm font-medium text-slate-600 dark:text-slate-300">Klik untuk upload bingkai</p>
                                                        <p class="text-xs text-slate-400 mt-1">PNG dengan bagian tengah transparan, ukuran 1080x1920 (9:16). Max 8MB</p>
                                                    </label>
                                                @endif
                                                <div wire:loading wire:target="photoboothFrameUpload" class="text-sm text-rose-500">Mengupload bingkai...</div>
                                                @error('photoboothFrameUpload') <span class="block text-rose-500 text-sm">{{ $message }}</span> @enderror
                                                <a href="{{ asset('assets/photobooth-template-1080x1920.png') }}" download class="inline-flex items-center gap-1.5 text-xs font-medium text-rose-600 dark:text-rose-400 hover:underline">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"/></svg>
                                                    Download template ukuran bingkai (1080x1920)
                                                </a>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Foto Background (Opsional) -->
                                    <div id="builder-background-photo" class="p-4 bg-slate-50 dark:bg-slate-700/50 rounded-xl space-y-3">
                                        <div class="flex items-center gap-3">
                                            <span class="text-2xl">🌄</span>
                                            <div>
                                                <p class="font-medium text-slate-700 dark:text-slate-200">Foto Background</p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">Foto yang tampil di latar belakang undangan, di belakang semua bagian (aktif di tema 3D Naungan Hening). Kosongkan untuk memakai latar bawaan tema.</p>
                                            </div>
                                        </div>
                                        <div class="sm:ml-12">
                                            @if($this->background_photo)
                                                <div class="inline-flex flex-col items-start gap-2">
                                                    <img src="{{ img_url($this->background_photo) }}" alt="Foto Background" class="w-28 h-44 object-cover rounded-xl border border-slate-200 dark:border-slate-600 shadow-sm">
                                                    <x-builder.delete-button method="removeBackgroundPhoto" title="Hapus foto background?" message="Undangan akan kembali memakai latar bawaan tema." :image="img_url($this->background_photo)" label="Hapus Background" />
                                                </div>
                                            @else
                                                <label class="block w-full border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl p-5 text-center cursor-pointer hover:border-rose-400 transition-all bg-white/70 dark:bg-slate-800/50">
                                                    <input type="file" wire:model="backgroundPhotoUpload" accept="image/*" class="hidden">
                                                    <div class="text-3xl mb-1.5">🖼️</div>
                                                    <p class="text-sm font-medium text-slate-600 dark:text-slate-300">Klik untuk upload foto background</p>
                                                    <p class="text-xs text-slate-400 mt-1">Disarankan foto potret (vertikal). Max 10MB (JPG, PNG)</p>
                                                </label>
                                            @endif
                                            <div wire:loading wire:target="backgroundPhotoUpload" class="mt-2 text-sm text-rose-500">Mengupload foto background...</div>
                                            @error('backgroundPhotoUpload') <span class="block text-rose-500 text-sm mt-1">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Bagian Kutipan / Ayat -->
                            <div class="p-5 bg-slate-50 dark:bg-slate-700/40 border border-slate-200 dark:border-slate-700 rounded-2xl space-y-4">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <h3 class="text-base font-semibold text-slate-800 dark:text-white flex items-center gap-2">
                                            📖 Bagian Kutipan / Ayat
                                        </h3>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Ubah judul, kutipan, sumber ayat, dan foto opsional pada bagian kutipan.</p>
                                    </div>
                                    <button wire:click="resetQuoteDefaults" type="button" class="px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors shrink-0">
                                        Reset Default
                                    </button>
                                </div>

                                <!-- Foto Kutipan (Opsional) -->
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Foto Kutipan (Opsional)</label>
                                    @if($this->quote_photo)
                                        <div class="inline-flex flex-col items-start gap-2">
                                            <img src="{{ img_url($this->quote_photo) }}" alt="Foto Kutipan" class="w-40 h-40 object-cover rounded-xl border border-slate-200 dark:border-slate-600 shadow-sm">
                                            <x-builder.delete-button method="removeQuotePhoto" title="Hapus foto kutipan?" :image="img_url($this->quote_photo)" label="Hapus Foto Kutipan" />
                                        </div>
                                    @else
                                        <label class="block w-full border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl p-6 text-center cursor-pointer hover:border-rose-400 transition-all bg-white/70 dark:bg-slate-800/50">
                                            <input type="file" wire:model="quotePhotoUpload" accept="image/*" class="hidden">
                                            <div class="text-3xl mb-1.5">📷</div>
                                            <p class="text-sm font-medium text-slate-600 dark:text-slate-300">Klik untuk upload foto kutipan (opsional)</p>
                                            <p class="text-xs text-slate-400 mt-1">Opsional — kosongkan jika tidak ingin menampilkan foto pada bagian kutipan. Max 10MB (JPG, PNG)</p>
                                        </label>
                                    @endif
                                    @php
                                        $quoteCropSources = $this->photoCropSources('quote');
                                        $quoteCurrentSources = array_values(array_filter($quoteCropSources, fn ($item) => $item['key'] === 'current'));
                                    @endphp
                                    @if(count($existingPhotos) > 0 || count($quoteCurrentSources) > 0)
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @if(count($existingPhotos) > 0)
                                                <button type="button" x-on:click="$dispatch('open-mempelai-cropper', { target: 'quote', title: 'Foto Kutipan', sources: @js($quoteCropSources), ratios: [{ label: 'Potret 2:3', value: 2 / 3 }, { label: '3:4', value: 3 / 4 }, { label: 'Kotak 1:1', value: 1 }, { label: 'Lanskap 4:3', value: 4 / 3 }] })" class="px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer">🖼️ Pilih dari Galeri</button>
                                            @endif
                                            @if(count($quoteCurrentSources) > 0)
                                                <button type="button" x-on:click="$dispatch('open-mempelai-cropper', { target: 'quote', title: 'Foto Kutipan', sources: @js($quoteCurrentSources), ratios: [{ label: 'Potret 2:3', value: 2 / 3 }, { label: '3:4', value: 3 / 4 }, { label: 'Kotak 1:1', value: 1 }, { label: 'Lanskap 4:3', value: 4 / 3 }] })" class="px-3 py-1.5 text-xs font-medium rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer">✂️ Atur Crop</button>
                                            @endif
                                        </div>
                                    @endif
                                    <div wire:loading wire:target="quotePhotoUpload" class="mt-2 text-sm text-rose-500">Mengupload foto kutipan...</div>
                                    @error('quotePhotoUpload') <span class="block text-rose-500 text-sm mt-1">{{ $message }}</span> @enderror
                                </div>

                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Judul Kutipan</label>
                                        <input wire:model.blur="quote_title" type="text" class="w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-700 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all" placeholder="WE FOUND LOVE">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Sumber / Referensi Ayat (Opsional)</label>
                                        <input wire:model.blur="quran_ref" type="text" class="w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-700 focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all" placeholder="Q.S Ar-Rum : 21">
                                        <p class="text-xs text-slate-400 mt-1">Kosongkan jika tidak ingin menampilkan baris sumber di bawah kutipan.</p>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Isi Ayat / Kutipan</label>
                                    <textarea wire:model.blur="quran_verse" rows="3" class="w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-700 resize-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all" placeholder="Dan di antara tanda-tanda (kebesaran)-Nya..."></textarea>
                                </div>
                            </div>
                        </div>
                    @endif

        {{-- Bottom Step Navigation Bar --}}
        <div
            id="builder-step-footer"
            class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3"
        >
            <div>
                @if($prevTabKey)
                    <button
                        type="button"
                        wire:click="setTab('{{ $prevTabKey }}')"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span>{{ $tabs[$prevTabKey]['label'] ?? 'Sebelumnya' }}</span>
                    </button>
                @endif
            </div>

            <div class="flex items-center gap-2.5 ml-auto">
                <button
                    type="button"
                    wire:click="save"
                    wire:loading.attr="disabled"
                    class="px-4 py-2.5 rounded-xl text-sm font-semibold border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer disabled:opacity-60"
                >
                    Simpan Draft
                </button>

                @if($nextTabKey)
                    <button
                        type="button"
                        wire:click="setTab('{{ $nextTabKey }}')"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-slate-900 dark:bg-white text-white dark:text-slate-900 hover:opacity-90 transition-opacity cursor-pointer"
                    >
                        <span>Lanjut: {{ $tabs[$nextTabKey]['label'] ?? 'Berikutnya' }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                @else
                    <button
                        type="button"
                        wire:click="publish"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-gradient-to-r from-rose-500 to-amber-500 text-white hover:brightness-105 shadow-sm shadow-rose-500/20 transition-all cursor-pointer disabled:opacity-60"
                    >
                        <span>Publish Undangan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                @endif
            </div>
        </div>
    </div>
    {{-- Photo picker & cropper (mempelai + love story) --}}
    <div x-data="{
                isOpen: false, target: 'groom', title: '', sources: [], source: null, src: null, srcW: 0, srcH: 0,
                ratio: 2 / 3, nw: 0, nh: 0, fw: 0, fh: 0, zoom: 1, ox: 0, oy: 0, drag: null, saving: false,
                ratios: [], defaultRatios: [{ label: 'Potret 2:3', value: 2 / 3 }, { label: '3:4', value: 3 / 4 }, { label: 'Kotak 1:1', value: 1 }],
                open(detail) {
                    this.target = detail.target;
                    this.title = detail.title || 'Foto';
                    this.ratios = detail.ratios || this.defaultRatios;
                    this.ratio = this.ratios[0].value;
                    this.sources = detail.sources || [];
                    this.source = null; this.src = null; this.nw = 0;
                    this.isOpen = true;
                    if (this.sources.length === 1) this.pick(this.sources[0]);
                },
                close() { if (!this.saving) { this.isOpen = false; this.drag = null; } },
                pick(item) { this.nw = 0; this.source = item.key; this.src = item.url; this.srcW = item.w || 0; this.srcH = item.h || 0; },
                outSize() {
                    if (!this.nw || !this.fw) return null;
                    const s = this.scale();
                    const fullW = this.srcW || this.nw, fullH = this.srcH || this.nh;
                    return { w: Math.round(this.fw / s / this.nw * fullW), h: Math.round(this.fh / s / this.nh * fullH) };
                },
                isLowRes() { const o = this.outSize(); return !!o && Math.max(o.w, o.h) < 900; },
                onLoad(event) {
                    this.nw = event.target.naturalWidth; this.nh = event.target.naturalHeight;
                    this.$nextTick(() => this.reset());
                },
                setRatio(value) { this.ratio = value; this.$nextTick(() => this.reset()); },
                measure() {
                    const rect = this.$refs.frame.getBoundingClientRect();
                    this.fw = rect.width; this.fh = rect.height;
                },
                scale() { return Math.max(this.fw / this.nw, this.fh / this.nh) * this.zoom; },
                reset() {
                    if (!this.nw || !this.$refs.frame) return;
                    this.measure(); this.zoom = 1;
                    const s = this.scale();
                    this.ox = (this.fw - this.nw * s) / 2;
                    this.oy = (this.fh - this.nh * s) * 0.3;
                    this.clamp();
                },
                clamp() {
                    const s = this.scale();
                    this.ox = Math.min(0, Math.max(this.fw - this.nw * s, this.ox));
                    this.oy = Math.min(0, Math.max(this.fh - this.nh * s, this.oy));
                },
                setZoom(value) {
                    const before = this.scale();
                    const cx = (this.fw / 2 - this.ox) / before, cy = (this.fh / 2 - this.oy) / before;
                    this.zoom = Math.min(4, Math.max(1, Number(value)));
                    const after = this.scale();
                    this.ox = this.fw / 2 - cx * after; this.oy = this.fh / 2 - cy * after;
                    this.clamp();
                },
                start(event) {
                    this.drag = { x: event.clientX, y: event.clientY, ox: this.ox, oy: this.oy };
                    event.currentTarget.setPointerCapture && event.currentTarget.setPointerCapture(event.pointerId);
                },
                move(event) {
                    if (!this.drag) return;
                    this.ox = this.drag.ox + event.clientX - this.drag.x;
                    this.oy = this.drag.oy + event.clientY - this.drag.y;
                    this.clamp();
                },
                end() { this.drag = null; },
                imgStyle() {
                    if (!this.nw) return 'opacity:0;';
                    const s = this.scale();
                    return `width:${this.nw * s}px;height:${this.nh * s}px;max-width:none;transform:translate(${this.ox}px,${this.oy}px);`;
                },
                async save() {
                    if (!this.nw || this.saving) return;
                    const s = this.scale();
                    const crop = { x: -this.ox / s / this.nw, y: -this.oy / s / this.nh, w: this.fw / s / this.nw, h: this.fh / s / this.nh };
                    this.saving = true;
                    try {
                        await this.$wire.applyPhotoCrop(this.target, this.source, crop);
                        this.isOpen = false;
                    } finally {
                        this.saving = false;
                    }
                }
    }" x-on:open-mempelai-cropper.window="open($event.detail)" x-on:keydown.escape.window="close()" x-on:resize.window.debounce.150ms="reset()">
        <div x-show="isOpen" x-cloak style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" x-on:click.self="close()">
            <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto bg-white dark:bg-slate-800 rounded-2xl shadow-xl p-5 space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <h4 class="font-semibold text-slate-800 dark:text-white" x-text="title + (source ? ' · Atur Crop' : ' · Pilih Foto')"></h4>
                    <button type="button" x-on:click="close()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-500">✕</button>
                </div>

                <template x-if="!source">
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">Pilih foto yang sudah diupload di undangan ini.</p>
                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                            <template x-for="item in sources" :key="item.key">
                                <button type="button" x-on:click="pick(item)" class="relative aspect-square rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-700 ring-rose-500 hover:ring-2 focus:ring-2">
                                    <img :src="item.url" alt="" class="w-full h-full object-cover" loading="lazy">
                                    <span x-show="item.key === 'current'" class="absolute bottom-1 left-1 px-1.5 py-0.5 rounded bg-black/60 text-white text-[10px]">Foto saat ini</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-if="source">
                    <div class="space-y-3">
                        <div class="flex flex-wrap gap-2">
                            <template x-for="option in ratios" :key="option.label">
                                <button type="button" x-on:click="setRatio(option.value)" x-text="option.label"
                                    :class="ratio === option.value ? 'bg-rose-500 text-white border-rose-500' : 'bg-white dark:bg-slate-700 text-slate-600 dark:text-slate-200 border-slate-200 dark:border-slate-600'"
                                    class="px-3 py-1 rounded-full text-xs border"></button>
                            </template>
                        </div>
                        <div x-ref="frame" class="relative mx-auto overflow-hidden rounded-xl bg-slate-900 select-none cursor-move"
                            :style="`width: min(100%, ${ratio >= 1 ? 420 : 300}px); aspect-ratio: ${ratio}; touch-action: none;`"
                            x-on:pointerdown.prevent="start($event)" x-on:pointermove="move($event)" x-on:pointerup="end()" x-on:pointercancel="end()"
                            x-on:wheel.prevent="setZoom(zoom - $event.deltaY * 0.002)">
                            <img :src="src" x-on:load="onLoad($event)" alt="" draggable="false" class="absolute left-0 top-0 pointer-events-none" :style="imgStyle()">
                            <div class="absolute inset-0 pointer-events-none border-2 border-white/70 rounded-xl"></div>
                        </div>
                        <label class="flex items-center gap-3 text-xs text-slate-600 dark:text-slate-300">
                            <span>Zoom</span>
                            <input type="range" min="1" max="4" step="0.01" :value="zoom" x-on:input="setZoom($event.target.value)" class="flex-1 accent-rose-500">
                        </label>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Geser foto untuk mengatur posisi, gunakan zoom untuk memperbesar. Foto asli tidak diubah.</p>
                            <p x-show="outSize()" class="text-xs" :class="isLowRes() ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400'">
                                <span x-text="outSize() ? 'Resolusi hasil: ' + outSize().w + ' × ' + outSize().h + ' px' : ''"></span>
                                <span x-show="isLowRes()"> · detail foto sumber terbatas. Hasil akan otomatis diperbesar &amp; dipertajam, tapi untuk hasil paling tajam kurangi zoom atau upload foto asli beresolusi tinggi.</span>
                                <span x-show="!isLowRes()"> · tajam</span>
                            </p>
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <button type="button" x-show="sources.length > 1" x-on:click="source = null" class="px-3 py-2 text-sm rounded-lg border border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-200">← Pilih foto lain</button>
                            <div class="flex gap-2 ml-auto">
                                <button type="button" x-on:click="close()" class="px-4 py-2 text-sm rounded-lg border border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-200">Batal</button>
                                <button type="button" x-on:click="save()" :disabled="saving || !nw" class="px-4 py-2 text-sm font-medium rounded-lg bg-rose-500 text-white hover:bg-rose-600 disabled:opacity-50" x-text="saving ? 'Menyimpan...' : 'Pakai Foto Ini'"></button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- Konfirmasi hapus: dipakai oleh semua tombol <x-builder.delete-button> --}}
    <div x-data="{
            open: false, busy: false, title: '', message: '', image: null, method: null, params: [],
            show(detail) {
                Object.assign(this, { title: detail.title, message: detail.message, image: detail.image || null, method: detail.method, params: detail.params || [], busy: false, open: true });
                this.$nextTick(() => this.$refs.cancel.focus());
            },
            async confirm() {
                if (this.busy || !this.method) return;
                this.busy = true;
                try { await $wire.$call(this.method, ...this.params); } finally { this.busy = false; this.open = false; }
            },
        }"
        x-on:confirm-delete.window="show($event.detail)"
        x-on:keydown.escape.window="if (open && !busy) open = false"
        x-show="open" x-cloak x-transition.opacity.duration.150ms
        x-on:click.self="if (!busy) open = false"
        class="fixed inset-0 flex items-end sm:items-center justify-center p-4 bg-slate-900/60" style="z-index: 1090;"
        role="dialog" aria-modal="true">
        <div class="w-full max-w-sm bg-white dark:bg-slate-800 rounded-2xl shadow-2xl p-5 text-center">
            <template x-if="image">
                <img :src="image" alt="" class="w-28 h-28 mx-auto mb-3 object-cover rounded-xl ring-4 ring-red-100 dark:ring-red-900/40">
            </template>
            <template x-if="!image">
                <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-red-100 dark:bg-red-900/40 flex items-center justify-center text-2xl">🗑️</div>
            </template>
            <h3 class="text-base font-bold text-slate-800 dark:text-white" x-text="title"></h3>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400" x-text="message"></p>
            <div class="mt-5 grid grid-cols-2 gap-3">
                <button x-ref="cancel" type="button" x-on:click="open = false" :disabled="busy" class="px-4 py-2.5 text-sm font-semibold rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-700 hover:bg-slate-100 dark:hover:bg-slate-600 disabled:opacity-50">Batal</button>
                <button type="button" x-on:click="confirm()" :disabled="busy" class="px-4 py-2.5 text-sm font-semibold rounded-xl bg-red-600 text-white hover:bg-red-700 disabled:opacity-60" x-text="busy ? 'Menghapus...' : 'Ya, Hapus'"></button>
            </div>
        </div>
    </div>
</div>
