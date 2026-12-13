<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aktivasi Berhasil — ExoInvite</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700&family=playfair-display:500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (function () {
            const applyTheme = () => {
                const isDark = localStorage.theme === 'dark'
                    || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', isDark);
                return isDark;
            };
            window.__exoToggleTheme = () => {
                const nextDark = !document.documentElement.classList.contains('dark');
                localStorage.theme = nextDark ? 'dark' : 'light';
                document.documentElement.classList.toggle('dark', nextDark);
                return nextDark;
            };
            applyTheme();
        })();
    </script>
</head>
<body class="font-outfit antialiased bg-[#FAF8F5] dark:bg-[#0E0D10] text-stone-900 dark:text-stone-100 transition-colors duration-300">
    <div class="min-h-screen flex flex-col justify-between px-4 sm:px-6 py-8 sm:py-12">
        {{-- Top Bar --}}
        <header class="w-full max-w-lg mx-auto flex items-center justify-between gap-4">
            <x-logo variant="full" />
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="text-xs sm:text-sm font-medium text-stone-500 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white transition-colors">
                    ← Beranda
                </a>
                <x-public.theme-toggle variant="adaptive" />
            </div>
        </header>

        {{-- Main Card --}}
        <main class="w-full max-w-lg mx-auto my-auto py-8">
            <div class="rounded-3xl bg-white dark:bg-[#17151B] border border-stone-200/90 dark:border-white/10 shadow-xl shadow-stone-900/[0.04] dark:shadow-black/40 overflow-hidden">
                {{-- Editorial Charcoal Top Band --}}
                <div class="relative bg-[#121114] text-white px-7 sm:px-9 py-9 text-center overflow-hidden">
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute inset-0"
                        style="background: radial-gradient(ellipse 65% 60% at 85% 15%, rgba(16, 185, 129, 0.2), transparent 65%), radial-gradient(ellipse 60% 55% at 15% 90%, rgba(217, 119, 6, 0.14), transparent 65%);"
                    ></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-500/15 border border-emerald-400/30 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-emerald-300/90">
                            Akun Terverifikasi
                        </p>
                        <h1
                            class="mt-2 text-2xl sm:text-3xl font-semibold text-white tracking-tight"
                            style="font-family: 'Playfair Display', Georgia, serif;"
                        >
                            Aktivasi Berhasil
                        </h1>
                    </div>
                </div>

                {{-- Body --}}
                <div class="p-7 sm:p-9 text-center">
                    <p class="text-sm sm:text-base text-stone-600 dark:text-stone-300 leading-relaxed">
                        Akun ExoInvite Anda sudah aktif. Sekarang Anda bisa masuk dan langsung merancang undangan untuk Pernikahan, Ulang Tahun, Aqiqah, Khitanan, maupun Wisuda.
                    </p>

                    <div class="mt-6 rounded-2xl bg-[#FAF8F5] dark:bg-white/[0.04] border border-stone-200/80 dark:border-white/10 p-4 sm:p-5 text-left">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 dark:text-stone-400">Langkah Selanjutnya</p>
                        <ul class="mt-2.5 text-sm text-stone-600 dark:text-stone-300 space-y-1.5 list-disc list-inside">
                            <li>Masuk menggunakan email yang baru saja diverifikasi.</li>
                            <li>Pilih jenis acara dan tema favorit Anda.</li>
                            <li>Bagikan tautan personal ke tamu lewat WhatsApp.</li>
                        </ul>
                    </div>

                    <div class="mt-7 flex flex-col gap-3">
                        <a
                            href="{{ route('login') }}"
                            class="w-full py-3.5 px-5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 hover:brightness-105 transition-all shadow-lg shadow-rose-500/20"
                        >
                            Lanjut ke Halaman Login
                        </a>
                        <a
                            href="{{ route('home') }}"
                            class="w-full py-3.5 px-5 rounded-xl border border-stone-200 dark:border-white/15 text-sm font-semibold text-stone-700 dark:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/[0.08] transition-colors"
                        >
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </main>

        <footer class="w-full max-w-lg mx-auto text-center text-xs text-stone-400 dark:text-stone-500">
            &copy; {{ date('Y') }} ExoInvite · Undangan Digital Multi-Acara
        </footer>
    </div>
</body>
</html>
