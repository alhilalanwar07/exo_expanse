@props([
    'active' => 'blog',
])

<header
    x-data="{ mobileMenu: false }"
    class="sticky top-0 z-40 bg-[#121114]/95 backdrop-blur-md border-b border-white/10"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <x-logo variant="full" :white="true" class="shrink-0" />

        {{-- Desktop Navigation --}}
        <nav aria-label="Navigasi publik" class="hidden md:flex items-center gap-7">
            <a href="{{ route('home') }}#event-types" class="text-sm font-medium text-white/75 hover:text-white transition-colors">
                Jenis Acara
            </a>
            <a href="{{ route('home') }}#themes" class="text-sm font-medium text-white/75 hover:text-white transition-colors">
                Koleksi Tema
            </a>
            <a href="{{ route('invitation.demo') }}" class="text-sm font-medium text-white/75 hover:text-white transition-colors">
                Live Demo
            </a>
            <a
                href="{{ route('articles.index') }}"
                @class([
                    'text-sm font-medium transition-colors',
                    'text-amber-200' => $active === 'blog',
                    'text-white/75 hover:text-white' => $active !== 'blog',
                ])
            >
                Blog
            </a>
        </nav>

        {{-- Desktop Auth Actions --}}
        <div class="hidden md:flex items-center gap-3 shrink-0">
            <x-public.theme-toggle variant="dark-nav" />
            @auth
                <a
                    href="{{ route('dashboard') }}"
                    class="px-4 py-2 text-sm font-medium text-white/90 hover:text-white rounded-xl hover:bg-white/10 transition-colors"
                >
                    Dashboard
                </a>
                <a
                    href="{{ route('invitations.new') }}"
                    class="px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 rounded-xl hover:brightness-110 transition-all shadow-md shadow-rose-500/20"
                >
                    Buat Undangan
                </a>
            @else
                <a
                    href="{{ route('login') }}"
                    class="px-4 py-2 text-sm font-medium text-white/85 hover:text-white transition-colors"
                >
                    Masuk
                </a>
                <a
                    href="{{ route('register') }}"
                    class="px-4 py-2 text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 rounded-xl hover:brightness-110 transition-all shadow-md shadow-rose-500/20"
                >
                    Daftar Gratis
                </a>
            @endauth
        </div>

        {{-- Mobile Theme Toggle & Menu Toggle --}}
        <div class="md:hidden flex items-center gap-2">
            <x-public.theme-toggle variant="dark-nav" />
            <button
                type="button"
                @click="mobileMenu = !mobileMenu"
                aria-label="Buka menu navigasi"
                class="p-2 rounded-xl text-white/85 hover:text-white hover:bg-white/10 transition-colors cursor-pointer"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="mobileMenu" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div
        x-show="mobileMenu"
        x-cloak
        x-transition
        class="md:hidden border-t border-white/10 bg-[#1A181D] px-4 py-4 space-y-1"
    >
        <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-white/80 hover:text-white hover:bg-white/10">Beranda</a>
        <a href="{{ route('home') }}#themes" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-white/80 hover:text-white hover:bg-white/10">Koleksi Tema</a>
        <a href="{{ route('invitation.demo') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-white/80 hover:text-white hover:bg-white/10">Live Demo</a>
        <a href="{{ route('articles.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-amber-200 bg-white/[0.06]">Blog</a>

        <div class="pt-3 mt-2 border-t border-white/10 flex gap-2.5">
            @auth
                <a href="{{ route('dashboard') }}" class="flex-1 text-center py-2.5 text-sm font-medium text-white/90 border border-white/20 rounded-xl">Dashboard</a>
                <a href="{{ route('invitations.new') }}" class="flex-1 text-center py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 rounded-xl">Buat Undangan</a>
            @else
                <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 text-sm font-medium text-white/90 border border-white/20 rounded-xl">Masuk</a>
                <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 rounded-xl">Daftar Gratis</a>
            @endauth
        </div>
    </div>
</header>
