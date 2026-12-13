<x-auth.editorial-shell
    eyebrow="Mulai Gratis"
    heading="Buat Akun Baru"
    subtitle="Siapkan undangan digital elegan Anda dalam hitungan menit — tanpa perlu keahlian desain."
    side-heading="Satu Akun untuk Semua Perayaan Keluarga"
    side-subtitle="Mulai dari Pernikahan, Ulang Tahun, Aqiqah, Khitanan, hingga Wisuda — semuanya siap pakai dan responsif di layar HP."
    :intended-type-enum="$this->intendedTypeEnum"
    :intended-theme-name="$this->intendedThemeName"
    :available-event-types="$this->availableEventTypes"
>
    @if($errors->any())
        <div role="alert" class="mb-6 rounded-2xl border border-rose-200 dark:border-rose-500/30 bg-rose-50 dark:bg-rose-950/50 px-4 py-3.5 text-sm text-rose-800 dark:text-rose-200">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0"/>
                </svg>
                <div>
                    <p class="font-semibold text-rose-900 dark:text-rose-100">Registrasi belum berhasil</p>
                    <ul class="mt-1 space-y-0.5 text-rose-700 dark:text-rose-300 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form wire:submit="register" class="space-y-4" x-data="{ showPassword: false, showConfirm: false }">
        <div>
            <label for="name" class="block text-sm font-semibold text-stone-800 dark:text-stone-200 mb-1.5">Nama Lengkap</label>
            <input
                wire:model="name"
                type="text"
                id="name"
                autocomplete="name"
                placeholder="Contoh: Putri Maharani"
                class="w-full px-4 py-3 rounded-xl bg-stone-50/70 dark:bg-white/[0.04] border {{ $errors->has('name') ? 'border-rose-400 dark:border-rose-500/70 focus:ring-rose-500/20 focus:border-rose-500' : 'border-stone-200 dark:border-white/15 focus:ring-stone-900/10 dark:focus:ring-amber-400/15 focus:border-stone-900 dark:focus:border-amber-400/70' }} text-stone-900 dark:text-white placeholder-stone-400 dark:placeholder-stone-500 text-sm focus:bg-white dark:focus:bg-white/[0.07] focus:outline-none focus:ring-4 transition-all"
            >
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-stone-800 dark:text-stone-200 mb-1.5">Email</label>
            <input
                wire:model="email"
                type="email"
                id="email"
                autocomplete="email"
                placeholder="nama@email.com"
                class="w-full px-4 py-3 rounded-xl bg-stone-50/70 dark:bg-white/[0.04] border {{ $errors->has('email') ? 'border-rose-400 dark:border-rose-500/70 focus:ring-rose-500/20 focus:border-rose-500' : 'border-stone-200 dark:border-white/15 focus:ring-stone-900/10 dark:focus:ring-amber-400/15 focus:border-stone-900 dark:focus:border-amber-400/70' }} text-stone-900 dark:text-white placeholder-stone-400 dark:placeholder-stone-500 text-sm focus:bg-white dark:focus:bg-white/[0.07] focus:outline-none focus:ring-4 transition-all"
            >
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-stone-800 dark:text-stone-200 mb-1.5">Password</label>
            <div class="relative">
                <input
                    wire:model="password"
                    :type="showPassword ? 'text' : 'password'"
                    id="password"
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="w-full pl-4 pr-11 py-3 rounded-xl bg-stone-50/70 dark:bg-white/[0.04] border {{ $errors->has('password') ? 'border-rose-400 dark:border-rose-500/70 focus:ring-rose-500/20 focus:border-rose-500' : 'border-stone-200 dark:border-white/15 focus:ring-stone-900/10 dark:focus:ring-amber-400/15 focus:border-stone-900 dark:focus:border-amber-400/70' }} text-stone-900 dark:text-white placeholder-stone-400 dark:placeholder-stone-500 text-sm focus:bg-white dark:focus:bg-white/[0.07] focus:outline-none focus:ring-4 transition-all"
                >
                <button
                    type="button"
                    id="register-toggle-password"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'"
                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-stone-400 dark:text-stone-500 hover:text-stone-700 dark:hover:text-stone-200 transition-colors cursor-pointer"
                >
                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
            <p class="mt-1.5 text-xs text-stone-500 dark:text-stone-400">Minimal 8 karakter — gunakan kombinasi huruf dan angka.</p>
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-stone-800 dark:text-stone-200 mb-1.5">Konfirmasi Password</label>
            <div class="relative">
                <input
                    wire:model="password_confirmation"
                    :type="showConfirm ? 'text' : 'password'"
                    id="password_confirmation"
                    autocomplete="new-password"
                    placeholder="Ulangi password Anda"
                    class="w-full pl-4 pr-11 py-3 rounded-xl bg-stone-50/70 dark:bg-white/[0.04] border {{ $errors->has('password_confirmation') ? 'border-rose-400 dark:border-rose-500/70 focus:ring-rose-500/20 focus:border-rose-500' : 'border-stone-200 dark:border-white/15 focus:ring-stone-900/10 dark:focus:ring-amber-400/15 focus:border-stone-900 dark:focus:border-amber-400/70' }} text-stone-900 dark:text-white placeholder-stone-400 dark:placeholder-stone-500 text-sm focus:bg-white dark:focus:bg-white/[0.07] focus:outline-none focus:ring-4 transition-all"
                >
                <button
                    type="button"
                    id="register-toggle-confirm"
                    @click="showConfirm = !showConfirm"
                    :aria-label="showConfirm ? 'Sembunyikan konfirmasi password' : 'Lihat konfirmasi password'"
                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-stone-400 dark:text-stone-500 hover:text-stone-700 dark:hover:text-stone-200 transition-colors cursor-pointer"
                >
                    <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="showConfirm" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>

        <button
            type="submit"
            id="register-submit-btn"
            class="w-full py-3.5 px-5 mt-2 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 hover:brightness-105 active:scale-[0.99] transition-all shadow-lg shadow-rose-500/20 disabled:opacity-65 disabled:cursor-not-allowed cursor-pointer"
            wire:loading.attr="disabled"
            wire:target="register"
        >
            <span wire:loading.remove wire:target="register" class="inline-flex items-center justify-center gap-2">
                <span>Daftar Sekarang</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </span>
            <span wire:loading wire:target="register" class="inline-flex items-center justify-center gap-2">
                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Menyiapkan Akun...</span>
            </span>
        </button>
    </form>

    <div class="mt-6 pt-6 border-t border-stone-100 dark:border-white/10 text-center text-sm text-stone-600 dark:text-stone-400">
        Sudah punya akun?
        <a href="{{ $this->loginLinkUrl() }}" id="register-to-login-link" class="font-semibold text-rose-600 dark:text-rose-400 hover:text-rose-700 dark:hover:text-rose-300 transition-colors">
            Masuk di sini
        </a>
    </div>
</x-auth.editorial-shell>
