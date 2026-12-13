<div x-data="{ toast: { show: false, message: '', type: 'success' } }"
     x-on:toast.window="toast.message = $event.detail.message; toast.type = $event.detail.type; toast.show = true; setTimeout(() => toast.show = false, 3500)">

    <x-toast-notification />

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Pengaturan Sistem</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola konfigurasi dasar aplikasi, akses situs, dan migrasi database secara aman.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar Menu Pengaturan -->
        <div class="lg:col-span-1 space-y-1">
            <nav class="flex flex-col gap-1.5" aria-label="Menu pengaturan">
                <button
                    type="button"
                    wire:click="setTab('general')"
                    class="w-full text-left px-4 py-2.5 text-sm font-medium rounded-xl transition-colors flex items-center justify-between gap-3 cursor-pointer {{ $tab === 'general' ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                >
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Informasi &amp; Akses
                    </span>
                </button>

                <button
                    type="button"
                    wire:click="setTab('database')"
                    class="w-full text-left px-4 py-2.5 text-sm font-medium rounded-xl transition-colors flex items-center justify-between gap-3 cursor-pointer {{ $tab === 'database' ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                >
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                        Database &amp; Migrasi
                    </span>
                    @if($migrationStatus['pending_count'] > 0)
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 border border-amber-200 dark:border-amber-700/60">
                            {{ $migrationStatus['pending_count'] }} Pending
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">
                            Sinkron
                        </span>
                    @endif
                </button>
            </nav>
        </div>

        <!-- Konten Utama -->
        <div class="lg:col-span-2 space-y-6">
            @if($tab === 'general')
                <form wire:submit="saveSettings" class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                    <div class="p-6 sm:p-8 space-y-8">

                        <!-- Area Identitas Situs -->
                        <div>
                            <h3 class="text-base font-semibold text-slate-900 dark:text-white mb-4">Profil Aplikasi</h3>
                            <div class="space-y-5">
                                <div>
                                    <label for="appName" class="block text-sm font-medium text-slate-700 dark:text-slate-300 flex items-center gap-2 mb-1.5">
                                        Nama Aplikasi / Web
                                    </label>
                                    <input type="text" id="appName" wire:model="appName" class="block w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl leading-5 bg-slate-50 dark:bg-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 sm:text-sm transition-colors text-slate-800 dark:text-slate-200" placeholder="Cth: ExoInvite">
                                    @error('appName') <span class="text-xs text-rose-500 mt-1.5 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="supportEmail" class="block text-sm font-medium text-slate-700 dark:text-slate-300 flex items-center gap-2 mb-1.5">
                                        Email Bantuan (Support)
                                    </label>
                                    <input type="email" id="supportEmail" wire:model="supportEmail" class="block w-full px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl leading-5 bg-slate-50 dark:bg-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 sm:text-sm transition-colors text-slate-800 dark:text-slate-200" placeholder="Cth: halo@exoinvite.com">
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">Alamat email yang ditampilkan kepada tamu atau pengguna jika butuh bantuan teknis.</p>
                                    @error('supportEmail') <span class="text-xs text-rose-500 mt-1.5 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="border-slate-200 dark:border-slate-700">

                        <!-- Area Sistem Otorisasi -->
                        <div>
                            <h3 class="text-base font-semibold text-slate-900 dark:text-white mb-4">Pengaturan Sistem &amp; Akses</h3>
                            <ul class="space-y-4">
                                <!-- Switch 1: Pendaftaran -->
                                <li class="flex items-center justify-between p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-slate-900 dark:text-white">Buka Registrasi Publik</span>
                                        <span class="text-sm text-slate-500 dark:text-slate-400 mt-1">Izinkan tamu membuat akun baru melalui halaman Register.</span>
                                    </div>
                                    <button type="button" wire:click="$toggle('enableRegistration')" class="{{ $enableRegistration ? 'bg-indigo-600' : 'bg-slate-300 dark:bg-slate-600' }} relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 dark:focus:ring-offset-slate-900" role="switch" aria-checked="{{ $enableRegistration ? 'true' : 'false' }}">
                                        <span class="sr-only">Toggle Registration</span>
                                        <span class="{{ $enableRegistration ? 'translate-x-5' : 'translate-x-0' }} pointer-events-none relative inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                    </button>
                                </li>

                                <!-- Switch 2: Maintenance Mode -->
                                <li class="flex items-center justify-between p-4 rounded-xl border border-rose-100 dark:border-rose-900/30 bg-rose-50/30 dark:bg-rose-900/10">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-medium text-rose-900 dark:text-rose-400">Mode Perawatan (Maintenance)</span>
                                        <span class="text-sm text-rose-600 dark:text-rose-500/70 mt-1">Matikan situs untuk publik saat Anda melakukan pemeliharaan database.</span>
                                    </div>
                                    <button type="button" wire:click="$toggle('maintenanceMode')" class="{{ $maintenanceMode ? 'bg-rose-600' : 'bg-slate-300 dark:bg-slate-600' }} relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-rose-600 focus:ring-offset-2 dark:focus:ring-offset-slate-900" role="switch" aria-checked="{{ $maintenanceMode ? 'true' : 'false' }}">
                                        <span class="sr-only">Toggle Maintenance</span>
                                        <span class="{{ $maintenanceMode ? 'translate-x-5' : 'translate-x-0' }} pointer-events-none relative inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                    </button>
                                </li>
                            </ul>
                        </div>

                    </div>

                    <!-- Footer Aksi -->
                    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 flex items-center justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/20 transition-all cursor-pointer">
                            <svg wire:loading wire:target="saveSettings" class="w-4 h-4 animate-spin -ml-1 mr-2" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            @else
                <!-- Panel Database & Migrasi Aman -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                    <div class="p-6 sm:p-8 space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                            <div>
                                <h3 class="text-base font-semibold text-slate-900 dark:text-white">Migrasi Database Aman</h3>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                    Jalankan perubahan skema database baru langsung dari panel admin tanpa perlu akses SSH.
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold shrink-0 {{ $migrationStatus['pending_count'] > 0 ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 border border-amber-200 dark:border-amber-700/60' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/60' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $migrationStatus['pending_count'] > 0 ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                                {{ $migrationStatus['pending_count'] > 0 ? $migrationStatus['pending_count'].' Migrasi Tertunda' : 'Database Sudah Terbaru' }}
                            </span>
                        </div>

                        <!-- Info Keamanan Non-Destruktif -->
                        <div class="rounded-xl border border-emerald-200 dark:border-emerald-800/60 bg-emerald-50/70 dark:bg-emerald-900/20 p-4 text-xs sm:text-sm text-emerald-900 dark:text-emerald-200">
                            <p class="font-semibold mb-1">Mode Non-Destruktif (<code class="font-mono text-xs">artisan migrate --force</code>)</p>
                            <p class="text-emerald-800 dark:text-emerald-300/90 leading-relaxed">
                                Fitur ini hanya menjalankan file migrasi baru yang belum tercatat di tabel <code class="font-mono text-xs">migrations</code>. Tidak pernah menjalankan reset, fresh, rollback, atau menghapus data pengguna, undangan, tamu, maupun tema yang sudah ada.
                            </p>
                        </div>

                        <!-- Ringkasan Status -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50 p-4">
                                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Koneksi Database</p>
                                <p class="text-sm font-bold text-slate-900 dark:text-white mt-1 truncate">
                                    {{ strtoupper($migrationStatus['driver']) }} · {{ basename($migrationStatus['database']) }}
                                </p>
                            </div>
                            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50 p-4">
                                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Migrasi Terpasang</p>
                                <p class="text-lg font-bold text-emerald-600 dark:text-emerald-400 mt-1">
                                    {{ $migrationStatus['ran_count'] }} <span class="text-xs font-normal text-slate-500 dark:text-slate-400">/ {{ $migrationStatus['total_files'] }}</span>
                                </p>
                            </div>
                            <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50 p-4">
                                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Migrasi Tertunda</p>
                                <p class="text-lg font-bold {{ $migrationStatus['pending_count'] > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-900 dark:text-white' }} mt-1">
                                    {{ $migrationStatus['pending_count'] }}
                                </p>
                            </div>
                        </div>

                        <!-- Flash Hasil Migrasi -->
                        @if(session('migration_result'))
                            @php $result = session('migration_result'); @endphp
                            <div role="status" class="rounded-xl border p-4 text-sm {{ $result['success'] ? 'border-emerald-200 dark:border-emerald-800/60 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-900 dark:text-emerald-200' : 'border-rose-200 dark:border-rose-800/60 bg-rose-50 dark:bg-rose-950/40 text-rose-900 dark:text-rose-200' }}">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <p class="font-semibold">{{ $result['message'] }}</p>
                                    <span class="text-xs opacity-75 shrink-0">{{ $result['ran_at'] ?? '' }}</span>
                                </div>
                                @if(! empty($result['output']))
                                    <pre class="mt-2 p-3 rounded-lg bg-slate-900 text-slate-100 text-xs font-mono overflow-x-auto whitespace-pre-wrap">{{ $result['output'] }}</pre>
                                @endif
                            </div>
                        @endif

                        <!-- Flash Pratinjau SQL (Dry-Run) -->
                        @if(session('migration_preview'))
                            @php $preview = session('migration_preview'); @endphp
                            <div role="status" class="rounded-xl border p-4 text-sm {{ $preview['success'] ? 'border-indigo-200 dark:border-indigo-800/60 bg-indigo-50/70 dark:bg-indigo-950/30 text-indigo-900 dark:text-indigo-200' : 'border-rose-200 dark:border-rose-800/60 bg-rose-50 dark:bg-rose-950/40 text-rose-900 dark:text-rose-200' }}">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <p class="font-semibold">{{ $preview['message'] }}</p>
                                    <span class="text-xs opacity-75 shrink-0">{{ $preview['checked_at'] ?? '' }}</span>
                                </div>
                                @if(! empty($preview['output']))
                                    <pre class="mt-2 p-3 rounded-lg bg-slate-900 text-amber-200 text-xs font-mono overflow-x-auto whitespace-pre-wrap">{{ $preview['output'] }}</pre>
                                @endif
                            </div>
                        @endif

                        <!-- Tombol Aksi Migrasi (POST CSRF-Protected Routes) -->
                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            <form method="POST" action="{{ route('admin.settings.database.migrate') }}">
                                @csrf
                                <button
                                    type="submit"
                                    id="admin-run-safe-migrate-btn"
                                    @disabled($migrationStatus['pending_count'] === 0)
                                    class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-xl shadow-sm focus:outline-none focus:ring-4 focus:ring-indigo-500/20 transition-all cursor-pointer"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    Jalankan Migrasi Aman ({{ $migrationStatus['pending_count'] }})
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.settings.database.pretend') }}">
                                @csrf
                                <button
                                    type="submit"
                                    id="admin-preview-migrate-btn"
                                    @disabled($migrationStatus['pending_count'] === 0)
                                    class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-xl transition-all cursor-pointer"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Pratinjau SQL (Dry-Run)
                                </button>
                            </form>

                            <a
                                href="{{ route('admin.settings.database') }}"
                                class="inline-flex items-center gap-1.5 px-3 py-2.5 text-xs font-medium text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white transition-colors"
                            >
                                Muat Ulang Status
                            </a>
                        </div>

                        <!-- Daftar Migrasi Tertunda -->
                        <div class="pt-2 border-t border-slate-200 dark:border-slate-700">
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-white mb-3">Daftar Migrasi Tertunda</h4>
                            @if($migrationStatus['pending_count'] > 0)
                                <div class="divide-y divide-slate-200 dark:divide-slate-700 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                                    @foreach($migrationStatus['pending'] as $pending)
                                        <div class="px-4 py-3 bg-amber-50/40 dark:bg-amber-900/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                            <div class="min-w-0">
                                                <p class="text-xs sm:text-sm font-mono font-medium text-slate-800 dark:text-slate-200 break-all">{{ $pending['name'] }}</p>
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $pending['relative_path'] }}</p>
                                            </div>
                                            <form method="POST" action="{{ route('admin.settings.database.migrate') }}" class="shrink-0">
                                                @csrf
                                                <input type="hidden" name="migration" value="{{ $pending['name'] }}">
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold border border-indigo-200 dark:border-indigo-700/60 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50 transition-colors cursor-pointer"
                                                >
                                                    Jalankan File Ini
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-900/40 px-4 py-5 text-center text-sm text-slate-500 dark:text-slate-400">
                                    Semua file migrasi sudah terpasang pada database.
                                </div>
                            @endif
                        </div>

                        <!-- Riwayat Migrasi Terpasang -->
                        <div class="pt-2 border-t border-slate-200 dark:border-slate-700">
                            <h4 class="text-sm font-semibold text-slate-900 dark:text-white mb-3">
                                Riwayat Migrasi Terbaru ({{ $migrationStatus['ran_count'] }} total)
                            </h4>
                            <div class="max-h-64 overflow-y-auto rounded-xl border border-slate-200 dark:border-slate-700 divide-y divide-slate-200 dark:divide-slate-700">
                                @forelse($migrationStatus['ran'] as $ran)
                                    <div class="px-4 py-2.5 flex items-center justify-between gap-3 text-xs bg-white dark:bg-slate-900/40">
                                        <span class="font-mono text-slate-700 dark:text-slate-300 break-all">{{ $ran['migration'] }}</span>
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-semibold shrink-0">
                                            Batch {{ $ran['batch'] }}
                                        </span>
                                    </div>
                                @empty
                                    <div class="px-4 py-4 text-center text-xs text-slate-500 dark:text-slate-400">
                                        Belum ada riwayat migrasi tercatat.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Route pintasan: <code class="font-mono text-slate-700 dark:text-slate-300">/admin/settings/database</code> · Endpoint eksekusi (POST + CSRF + Admin): <code class="font-mono text-slate-700 dark:text-slate-300">/admin/settings/database/migrate</code>
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
