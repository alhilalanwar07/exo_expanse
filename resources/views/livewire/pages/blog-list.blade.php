<div class="min-h-screen bg-[#FAF8F5] dark:bg-[#0E0D10] text-stone-900 dark:text-stone-100 selection:bg-rose-500/20 selection:text-rose-900 dark:selection:text-rose-200 transition-colors duration-300">
    {{-- CollectionPage Structured Data --}}
    @push('seo')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Blog ExoInvite',
        'description' => 'Artikel terbaru seputar tips undangan digital, inspirasi Pernikahan, Ulang Tahun, Aqiqah, Khitanan, dan Wisuda.',
        'url' => route('articles.index'),
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'ExoInvite',
            'url' => url('/'),
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @endpush

    <x-public.editorial-navbar active="blog" />

    {{-- Editorial Charcoal Hero + Search --}}
    <section class="relative overflow-hidden bg-[#121114] text-white py-16 sm:py-20">
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 65% 55% at 85% 15%, rgba(244, 63, 94, 0.14), transparent 65%), radial-gradient(ellipse 55% 50% at 15% 88%, rgba(217, 119, 6, 0.13), transparent 65%);"
        ></div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-200/85 mb-4">
                Jurnal &amp; Panduan ExoInvite
            </p>
            <h1
                class="text-3xl sm:text-5xl font-semibold text-white tracking-tight leading-[1.14]"
                style="font-family: 'Playfair Display', Georgia, serif;"
            >
                Inspirasi Undangan &amp; Perayaan Keluarga
            </h1>
            <p class="mt-4 text-sm sm:text-base text-stone-300/85 max-w-2xl mx-auto leading-relaxed">
                Temukan panduan praktis, inspirasi susunan acara, hingga tips berbagi undangan digital untuk Pernikahan, Ulang Tahun, Aqiqah, Khitanan, dan Wisuda.
            </p>

            {{-- Live Search Bar --}}
            <div class="mt-8 max-w-xl mx-auto">
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 pl-4 flex items-center text-stone-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input
                        id="blog-search-input"
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari tips aqiqah, inspirasi wisuda, susunan acara..."
                        class="w-full pl-11 pr-20 py-3.5 rounded-2xl bg-white/[0.08] border border-white/15 text-white placeholder-stone-400 text-sm focus:bg-white/[0.12] focus:outline-none focus:ring-2 focus:ring-amber-300/40 focus:border-amber-300/50 transition-all"
                    >
                    @if(trim($search) !== '')
                        <button
                            type="button"
                            id="blog-search-clear"
                            wire:click="clearSearch"
                            class="absolute inset-y-0 right-3 my-auto h-8 px-3 rounded-xl text-xs font-semibold text-stone-300 hover:text-white bg-white/10 hover:bg-white/20 transition-colors cursor-pointer"
                        >
                            Reset
                        </button>
                    @else
                        <div wire:loading wire:target="search" class="absolute inset-y-0 right-4 flex items-center">
                            <svg class="w-4 h-4 text-amber-300 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Articles Content --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        @if($articles->isEmpty())
            <div class="max-w-lg mx-auto rounded-3xl bg-white dark:bg-[#17151B] border border-stone-200/90 dark:border-white/10 p-10 text-center shadow-sm">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-stone-100 dark:bg-white/[0.06] flex items-center justify-center text-stone-400 mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                @if(trim($search) !== '')
                    <h2 class="text-lg font-bold text-stone-900 dark:text-white">Artikel tidak ditemukan</h2>
                    <p class="mt-1.5 text-sm text-stone-600 dark:text-stone-400">
                        Belum ada artikel yang cocok dengan kata kunci <span class="font-semibold text-stone-900 dark:text-white">“{{ $search }}”</span>.
                    </p>
                    <button
                        type="button"
                        wire:click="clearSearch"
                        class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-stone-900 dark:bg-gradient-to-r dark:from-rose-500 dark:to-amber-500 hover:bg-stone-800 transition-colors cursor-pointer"
                    >
                        Tampilkan Semua Artikel
                    </button>
                @else
                    <h2 class="text-lg font-bold text-stone-900 dark:text-white">Belum ada artikel</h2>
                    <p class="mt-1.5 text-sm text-stone-600 dark:text-stone-400">Artikel &amp; panduan terbaru akan segera hadir di sini.</p>
                @endif
            </div>
        @else
            @php
                $showFeatured = trim($search) === '' && $articles->currentPage() === 1 && $articles->count() >= 1;
                $featuredArticle = $showFeatured ? $articles->first() : null;
                $gridArticles = $showFeatured ? $articles->slice(1) : $articles->getCollection();
            @endphp

            {{-- Featured Lead Article (Page 1 without active search) --}}
            @if($featuredArticle)
                <article
                    id="blog-featured-article"
                    class="mb-12 rounded-3xl bg-white dark:bg-[#17151B] border border-stone-200/90 dark:border-white/10 overflow-hidden shadow-sm hover:shadow-xl hover:shadow-stone-900/[0.05] dark:hover:shadow-black/40 transition-all duration-300"
                >
                    <a href="{{ route('articles.show', $featuredArticle->slug) }}" class="group grid lg:grid-cols-12 items-stretch">
                        <div class="lg:col-span-7 aspect-[16/10] lg:aspect-auto lg:min-h-[340px] bg-stone-100 dark:bg-stone-900 overflow-hidden">
                            @if($featuredArticle->image)
                                <img
                                    src="{{ img_url($featuredArticle->image) }}"
                                    alt="{{ $featuredArticle->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                >
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-[#1C1A1F] to-[#2C2629] flex flex-col items-center justify-center text-amber-200/70 p-8 text-center">
                                    <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                    <span class="text-xs uppercase tracking-[0.2em]">Artikel Pilihan</span>
                                </div>
                            @endif
                        </div>

                        <div class="lg:col-span-5 p-7 sm:p-9 flex flex-col justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30">
                                        Terbaru
                                    </span>
                                    @if($featuredArticle->focus_keyword)
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-stone-100 dark:bg-white/[0.07] text-stone-700 dark:text-stone-300">
                                            {{ $featuredArticle->focus_keyword }}
                                        </span>
                                    @endif
                                </div>

                                <h2
                                    class="text-2xl sm:text-3xl font-semibold text-stone-900 dark:text-white group-hover:text-rose-600 dark:group-hover:text-rose-400 transition-colors leading-snug"
                                    style="font-family: 'Playfair Display', Georgia, serif;"
                                >
                                    {{ $featuredArticle->title }}
                                </h2>

                                @if($featuredArticle->excerpt)
                                    <p class="mt-3 text-sm sm:text-base text-stone-600 dark:text-stone-400 leading-relaxed line-clamp-3">
                                        {{ $featuredArticle->excerpt }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-6 pt-5 border-t border-stone-100 dark:border-white/10 flex items-center justify-between gap-3 text-xs text-stone-500 dark:text-stone-400">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-semibold text-stone-800 dark:text-stone-200">{{ $featuredArticle->user->name ?? 'Tim ExoInvite' }}</span>
                                    <span>&bull;</span>
                                    <time datetime="{{ $featuredArticle->published_at->toIso8601String() }}">
                                        {{ $featuredArticle->published_at->translatedFormat('d F Y') }}
                                    </time>
                                    @if($featuredArticle->reading_time)
                                        <span>&bull;</span>
                                        <span>{{ $featuredArticle->reading_time }} mnt baca</span>
                                    @endif
                                </div>
                                <span class="font-semibold text-rose-600 dark:text-rose-400 group-hover:translate-x-0.5 transition-transform shrink-0">
                                    Baca →
                                </span>
                            </div>
                        </div>
                    </a>
                </article>
            @endif

            {{-- Articles Grid --}}
            @if($gridArticles->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($gridArticles as $article)
                        <article class="group flex flex-col bg-white dark:bg-[#17151B] rounded-3xl overflow-hidden border border-stone-200/90 dark:border-white/10 shadow-sm hover:shadow-xl hover:shadow-stone-900/[0.05] dark:hover:shadow-black/40 hover:-translate-y-1 transition-all duration-300">
                            <a href="{{ route('articles.show', $article->slug) }}" class="flex flex-col flex-1">
                                <div class="aspect-video overflow-hidden bg-stone-100 dark:bg-stone-900">
                                    @if($article->image)
                                        <img
                                            src="{{ img_url($article->image) }}"
                                            alt="{{ $article->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-stone-900 to-stone-800 flex items-center justify-center text-amber-200/60">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-6 flex flex-col flex-1 justify-between">
                                    <div>
                                        <div class="flex items-center gap-2 text-xs text-stone-500 dark:text-stone-400 mb-2.5">
                                            <time datetime="{{ $article->published_at->toIso8601String() }}">
                                                {{ $article->published_at->translatedFormat('d F Y') }}
                                            </time>
                                            @if($article->reading_time)
                                                <span>&bull;</span>
                                                <span>{{ $article->reading_time }} menit baca</span>
                                            @endif
                                        </div>

                                        <h2 class="text-lg font-bold text-stone-900 dark:text-white group-hover:text-rose-600 dark:group-hover:text-rose-400 transition-colors leading-snug line-clamp-2">
                                            {{ $article->title }}
                                        </h2>

                                        @if($article->excerpt)
                                            <p class="mt-2.5 text-sm text-stone-600 dark:text-stone-400 leading-relaxed line-clamp-3">
                                                {{ $article->excerpt }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="mt-5 pt-4 border-t border-stone-100 dark:border-white/10 flex items-center justify-between text-xs">
                                        <span class="font-medium text-stone-600 dark:text-stone-400 truncate">{{ $article->user->name ?? 'Tim ExoInvite' }}</span>
                                        <span class="font-semibold text-rose-600 dark:text-rose-400 shrink-0">Baca →</span>
                                    </div>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif

            {{-- Pagination --}}
            @if($articles->hasPages())
                <div class="mt-12">
                    {{ $articles->links() }}
                </div>
            @endif
        @endif

        {{-- Multi-Event Live Demo Conversion Banner --}}
        <section class="mt-16 rounded-3xl bg-[#121114] text-white p-8 sm:p-10 relative overflow-hidden">
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0"
                style="background: radial-gradient(ellipse 65% 60% at 90% 10%, rgba(244, 63, 94, 0.18), transparent 65%), radial-gradient(ellipse 55% 55% at 10% 95%, rgba(217, 119, 6, 0.14), transparent 65%);"
            ></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-amber-200/85 mb-2">
                        Siap Mencoba Sendiri?
                    </p>
                    <h2
                        class="text-2xl sm:text-3xl font-semibold text-white leading-tight"
                        style="font-family: 'Playfair Display', Georgia, serif;"
                    >
                        Jelajahi Live Demo 5 Jenis Undangan Digital
                    </h2>
                    <p class="mt-2 text-sm text-stone-300/85">
                        Lihat langsung tampilan undangan responsif di HP sebelum mulai membuat akun.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach($availableTypes as $eventType)
                        <a
                            href="{{ route('invitation.demo', ['type' => $eventType->value]) }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold bg-white/[0.09] hover:bg-white text-white hover:text-stone-950 border border-white/15 transition-all"
                        >
                            <span aria-hidden="true">{{ $eventType->emoji() }}</span>
                            <span>{{ $eventType->label() }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    {{-- Minimal Editorial Footer --}}
    <footer class="py-10 bg-[#0D0C0F] text-stone-400 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <x-logo variant="full" :white="true" />
            <div class="flex flex-wrap items-center justify-center gap-5">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                <a href="{{ route('invitation.demo') }}" class="hover:text-white transition-colors">Live Demo</a>
                <a href="{{ route('articles.index') }}" class="text-white font-medium">Blog</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="hover:text-white transition-colors">Daftar Gratis</a>
                @endauth
            </div>
            <div>&copy; {{ date('Y') }} ExoInvite</div>
        </div>
    </footer>
</div>
