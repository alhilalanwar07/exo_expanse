<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Theme;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $articles = Article::where('status', 'published')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->select(['slug', 'updated_at', 'image'])
            ->get();

        // The homepage shows the theme catalogue, so it changes when a theme does
        $themesUpdatedAt = Theme::where('is_active', true)
            ->latest('updated_at')
            ->first(['updated_at'])
            ?->updated_at;

        $content = view('sitemap', [
            'articles' => $articles,
            'themesUpdatedAt' => $themesUpdatedAt,
        ])->render();

        return response($content)
            ->header('Content-Type', 'application/xml');
    }
}
