<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Email — ExoInvite</title>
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
        <header class="w-full max-w-xl mx-auto flex items-center justify-between gap-4">
            <x-logo variant="full" />
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="text-xs sm:text-sm font-medium text-stone-500 dark:text-stone-400 hover:text-stone-900 dark:hover:text-white transition-colors">
                    ← Beranda
                </a>
                <x-public.theme-toggle variant="adaptive" />
            </div>
        </header>

        {{-- Main Card --}}
        <main class="w-full max-w-xl mx-auto my-auto py-8">
            <div class="rounded-3xl bg-white dark:bg-[#17151B] border border-stone-200/90 dark:border-white/10 shadow-xl shadow-stone-900/[0.04] dark:shadow-black/40 overflow-hidden">
                {{-- Editorial Charcoal Top Band --}}
                <div class="relative bg-[#121114] text-white px-7 sm:px-9 py-8 text-center overflow-hidden">
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute inset-0"
                        style="background: radial-gradient(ellipse 70% 60% at 85% 15%, rgba(244, 63, 94, 0.18), transparent 65%), radial-gradient(ellipse 60% 55% at 15% 90%, rgba(217, 119, 6, 0.16), transparent 65%);"
                    ></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-amber-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-200/85">
                            Aktivasi Email
                        </p>
                        <h1
                            class="mt-2 text-2xl sm:text-3xl font-semibold text-white tracking-tight"
                            style="font-family: 'Playfair Display', Georgia, serif;"
                        >
                            Cek Inbox Email Anda
                        </h1>
                    </div>
                </div>

                {{-- Body --}}
                <div class="p-7 sm:p-9">
                    @php $displayEmail = $email ?? session('verification.email') ?? null; @endphp
                    <p class="text-sm sm:text-base text-stone-600 dark:text-stone-300 leading-relaxed">
                        Kami sudah mengirim tautan aktivasi ke
                        <span class="font-semibold text-stone-900 dark:text-white">{{ $displayEmail ?? 'email Anda' }}</span>.
                        Klik tautan tersebut agar akun Anda aktif dan siap digunakan untuk membuat undangan digital.
                    </p>

                    <div class="mt-5 rounded-2xl bg-[#FAF8F5] dark:bg-white/[0.04] border border-stone-200/80 dark:border-white/10 p-4 sm:p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 dark:text-stone-400">Tips Cepat</p>
                        <ul class="mt-2.5 text-sm text-stone-600 dark:text-stone-300 space-y-1.5 list-disc list-inside">
                            <li>Periksa folder kotak masuk utama lalu folder spam atau promosi.</li>
                            <li>Gunakan email yang sama saat login di web maupun aplikasi mobile.</li>
                            <li>Tautan aktivasi berlaku sementara demi keamanan akun Anda.</li>
                        </ul>
                    </div>

                    @if(session('status') === 'verification-link-sent')
                        <div role="status" class="mt-5 rounded-2xl border border-emerald-200 dark:border-emerald-500/30 bg-emerald-50 dark:bg-emerald-950/50 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-200 flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Link aktivasi baru sudah kami kirim. Silakan cek email Anda kembali.</span>
                        </div>
                    @endif

                    <div class="mt-7 flex flex-col sm:flex-row gap-3">
                        @auth
                            <form method="POST" action="{{ route('verification.send') }}" class="flex-1">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full py-3.5 px-5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 hover:brightness-105 transition-all shadow-lg shadow-rose-500/20 cursor-pointer"
                                >
                                    Kirim Ulang Email Aktivasi
                                </button>
                            </form>

                            <form method="POST" action="{{ route('logout') }}" class="sm:w-36">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full py-3.5 px-4 rounded-xl border border-stone-200 dark:border-white/15 text-sm font-semibold text-stone-700 dark:text-stone-200 hover:bg-stone-100 dark:hover:bg-white/[0.08] transition-colors cursor-pointer"
                                >
                                    Keluar
                                </button>
                            </form>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="flex-1 inline-flex items-center justify-center py-3.5 px-5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 hover:brightness-105 transition-all shadow-lg shadow-rose-500/20 text-center"
                            >
                                Kembali ke Halaman Login
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </main>

        <footer class="w-full max-w-xl mx-auto text-center text-xs text-stone-400 dark:text-stone-500">
            &copy; {{ date('Y') }} ExoInvite · Undangan Digital Multi-Acara
        </footer>
    </div>
</body>
</html>
