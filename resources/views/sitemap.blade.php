{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">

    {{-- Homepage --}}
    <url>
        <loc>{{ url('/') }}</loc>
        @if($themesUpdatedAt)
        <lastmod>{{ $themesUpdatedAt->toW3cString() }}</lastmod>
        @endif
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>

    {{-- Blog Index --}}
    <url>
        <loc>{{ route('articles.index') }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>

    {{-- Info Pages --}}
    @foreach(['about', 'contact', 'terms', 'privacy'] as $page)
    <url>
        <loc>{{ route($page) }}</loc>
        <lastmod>{{ config('site.pages_updated_at') }}</lastmod>
        <changefreq>yearly</changefreq>
        <priority>0.4</priority>
    </url>
    @endforeach

    {{-- Articles --}}
    @foreach($articles as $article)
    <url>
        <loc>{{ route('articles.show', $article->slug) }}</loc>
        <lastmod>{{ $article->updated_at->toW3cString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
        @if($article->image)
        <image:image>
            <image:loc>{{ img_url($article->image) }}</image:loc>
        </image:image>
        @endif
    </url>
    @endforeach

</urlset>
