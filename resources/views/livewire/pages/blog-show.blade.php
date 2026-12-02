<div
    x-data="{
        progress: 0,
        copied: false,
        updateProgress() {
            const doc = document.documentElement;
            const total = doc.scrollHeight - doc.clientHeight;
            this.progress = total > 0 ? Math.min(100, Math.max(0, Math.round((window.scrollY / total) * 100))) : 0;
        },
        async copyUrl() {
            try {
                await navigator.clipboard.writeText(window.location.href);
                this.copied = true;
                setTimeout(() => this.copied = false, 2200);
            } catch (e) {}
        }
    }"
    x-init="updateProgress(); window.addEventListener('scroll', () => updateProgress(), { passive: true })"
    class="min-h-screen bg-[#FAF8F5] text-stone-900 selection:bg-rose-500/20 selection:text-rose-900"
>
    {{-- Reading Progress Hairline --}}
    <div id="blog-reading-progress" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 h-0.5 bg-transparent pointer-events-none">
        <div
            class="h-full bg-gradient-to-r from-rose-500 to-amber-500 transition-[width] duration-150"
            :style="'width: ' + progress + '%'"
        ></div>
    </div>

    {{-- JSON-LD Article Structured Data --}}
    @push('seo')
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article->title,
        'description' => $article->getEffectiveMetaDescription(),
        'image' => $article->image ? og_img_url($article->image) : null,
        'author' => [
            '@type' => 'Person',
            'name' => $article->user->name ?? 'Admin',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'ExoInvite',
            'url' => url('/'),
        ],
        'datePublished' => $article->published_at?->toIso8601String(),
        'dateModified' => $article->updated_at?->toIso8601String(),
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => route('articles.show', $article->slug),
        ],
        'wordCount' => str_word_count(strip_tags($article->content)),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    {{-- BreadcrumbList Structured Data --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('articles.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $article->title],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @endpush

    <x-public.editorial-navbar active="blog" />

    {{-- Editorial Article Header --}}
    <header class="relative overflow-hidden bg-[#121114] text-white py-14 sm:py-20">
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 65% 55% at 85% 15%, rgba(244, 63, 94, 0.14), transparent 65%), radial-gradient(ellipse 55% 50% at 15% 88%, rgba(217, 119, 6, 0.13), transparent 65%);"
        ></div>

        <div class="relative z-10 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="mb-6">
                <ol class="flex items-center gap-2 text-xs text-stone-400 flex-wrap">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                    <li>/</li>
                    <li><a href="{{ route('articles.index') }}" class="hover:text-white transition-colors">Blog</a></li>
                    <li>/</li>
                    <li class="text-stone-200 truncate max-w-[220px] sm:max-w-xs">{{ $article->title }}</li>
                </ol>
            </nav>

            @if($article->focus_keyword)
                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-[0.16em] bg-amber-300/15 text-amber-200 border border-amber-300/25 mb-4">
                    {{ $article->focus_keyword }}
                </span>
            @endif

            <h1
                class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-white leading-[1.16] tracking-tight"
                style="font-family: 'Playfair Display', Georgia, serif;"
            >
                {{ $article->title }}
            </h1>

            @php
                $authorName = $article->user->name ?? 'Tim ExoInvite';
            @endphp
            <div class="mt-6 flex flex-wrap items-center gap-3 text-xs sm:text-sm text-stone-300">
                <div class="w-8 h-8 rounded-full bg-white/10 border border-white/15 text-amber-200 flex items-center justify-center font-semibold text-xs">
                    {{ strtoupper(substr($authorName, 0, 1)) }}
                </div>
                <span class="font-medium text-white">{{ $authorName }}</span>
                <span class="text-stone-500">&bull;</span>
                <time datetime="{{ $article->published_at?->toIso8601String() }}">
                    {{ $article->published_at?->translatedFormat('d F Y') }}
                </time>
                @if($article->reading_time)
                    <span class="text-stone-500">&bull;</span>
                    <span>{{ $article->reading_time }} menit baca</span>
                @endif
            </div>
        </div>
    </header>

    {{-- Reading Surface --}}
    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        @if($article->image)
            <figure class="rounded-3xl overflow-hidden mb-10 border border-stone-200/80 shadow-xl shadow-stone-900/[0.06] bg-white">
                <img
                    src="{{ img_url($article->image) }}"
                    alt="{{ $article->title }}"
                    class="w-full h-auto max-h-[520px] object-cover"
                    loading="eager"
                >
            </figure>
        @endif

        <div class="rounded-3xl bg-white border border-stone-200/90 p-6 sm:p-10 shadow-sm">
            <article class="prose prose-lg prose-stone max-w-none
                prose-headings:font-semibold prose-headings:text-stone-900 prose-headings:tracking-tight
                prose-p:text-stone-700 prose-p:leading-relaxed
                prose-a:text-rose-600 prose-a:no-underline hover:prose-a:underline
                prose-blockquote:border-rose-400 prose-blockquote:bg-stone-50 prose-blockquote:py-1 prose-blockquote:px-4 prose-blockquote:rounded-r-xl
                prose-img:rounded-2xl prose-img:shadow-md">
                @php
                    $rawContent = $article->content ?? '';
                    $hasHtmlTags = $rawContent !== strip_tags($rawContent);
                @endphp

                @if($hasHtmlTags)
                    {!! strip_tags($rawContent, '<p><br><h2><h3><h4><strong><em><ul><ol><li><blockquote><a><img>') !!}
                @else
                    {!! nl2br(e($rawContent)) !!}
                @endif
            </article>

            {{-- Share & Back Bar --}}
            <div class="mt-10 pt-7 border-t border-stone-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 mb-2.5">
                        Bagikan Artikel
                    </p>
                    <div class="flex flex-wrap items-center gap-2">
                        <a
                            href="https://wa.me/?text={{ urlencode($article->title.' '.route('articles.show', $article->slug)) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors"
                            aria-label="Bagikan ke WhatsApp"
                        >
                            WhatsApp
                        </a>
                        <a
                            href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(route('articles.show', $article->slug)) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold transition-colors"
                            aria-label="Bagikan ke X"
                        >
                            X / Twitter
                        </a>
                        <a
                            href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('articles.show', $article->slug)) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition-colors"
                            aria-label="Bagikan ke Facebook"
                        >
                            Facebook
                        </a>
                        <button
                            type="button"
                            id="blog-copy-link-btn"
                            @click="copyUrl()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-stone-200 bg-stone-50 hover:bg-stone-100 text-stone-700 text-xs font-semibold transition-colors cursor-pointer"
                        >
                            <span x-show="!copied">Salin Link</span>
                            <span x-show="copied" x-cloak class="text-emerald-700">Tersalin ✓</span>
                        </button>
                    </div>
                </div>

                <a
                    href="{{ route('articles.index') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-stone-600 hover:text-rose-600 transition-colors shrink-0"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali ke Blog</span>
                </a>
            </div>
        </div>

        {{-- Related Articles --}}
        @if($relatedArticles->isNotEmpty())
            <section id="blog-related-articles" class="mt-14">
                <div class="flex items-center justify-between mb-6">
                    <h2
                        class="text-2xl font-semibold text-stone-900"
                        style="font-family: 'Playfair Display', Georgia, serif;"
                    >
                        Artikel Lainnya
                    </h2>
                    <a href="{{ route('articles.index') }}" class="text-xs font-semibold text-rose-600 hover:underline">
                        Semua artikel →
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    @foreach($relatedArticles as $related)
                        <a
                            href="{{ route('articles.show', $related->slug) }}"
                            class="group rounded-2xl bg-white border border-stone-200/90 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex flex-col justify-between"
                        >
                            <div>
                                <time class="text-[11px] text-stone-400 font-medium" datetime="{{ $related->published_at?->toIso8601String() }}">
                                    {{ $related->published_at?->translatedFormat('d M Y') }}
                                </time>
                                <h3 class="mt-2 text-sm font-bold text-stone-900 group-hover:text-rose-600 transition-colors line-clamp-2 leading-snug">
                                    {{ $related->title }}
                                </h3>
                            </div>
                            <span class="mt-4 text-xs font-semibold text-rose-600">Baca →</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Bottom Multi-Event CTA --}}
        <section class="mt-14 rounded-3xl bg-[#121114] text-white p-8 relative overflow-hidden">
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0"
                style="background: radial-gradient(ellipse 70% 60% at 90% 10%, rgba(244, 63, 94, 0.18), transparent 65%), radial-gradient(ellipse 60% 55% at 10% 95%, rgba(217, 119, 6, 0.14), transparent 65%);"
            ></div>
            <div class="relative z-10 text-center">
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-200/85 mb-2">
                    ExoInvite Multi-Acara
                </p>
                <h2
                    class="text-2xl sm:text-3xl font-semibold text-white"
                    style="font-family: 'Playfair Display', Georgia, serif;"
                >
                    Buat Undangan Digital Anda Sekarang
                </h2>
                <p class="mt-2 text-sm text-stone-300/85 max-w-lg mx-auto">
                    Tersedia untuk Pernikahan, Ulang Tahun, Aqiqah, Khitanan, dan Wisuda — lengkap dengan RSVP dan tautan personal WhatsApp.
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5">
                    @auth
                        <a href="{{ route('invitations.new') }}" class="px-6 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 hover:brightness-110 transition-all shadow-lg shadow-rose-500/20">
                            Buat Undangan Sekarang
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-6 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-rose-500 to-amber-500 hover:brightness-110 transition-all shadow-lg shadow-rose-500/20">
                            Daftar &amp; Mulai Gratis
                        </a>
                    @endauth
                    <a href="{{ route('invitation.demo') }}" class="px-5 py-3 rounded-xl text-sm font-semibold text-white bg-white/10 hover:bg-white/15 border border-white/15 transition-colors">
                        Lihat Live Demo
                    </a>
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
