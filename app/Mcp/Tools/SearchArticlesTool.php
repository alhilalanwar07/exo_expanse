<?php

namespace App\Mcp\Tools;

use App\Models\Article;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Database\Eloquent\Builder;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('search_articles')]
#[Title('Search blog articles')]
#[Description('Search the ExoInvite blog for guides on digital invitations and event planning. Without a query it returns the newest articles.')]
#[IsReadOnly]
class SearchArticlesTool extends Tool
{
    private const MAX_RESULTS = 20;

    public function handle(Request $request): ResponseFactory
    {
        $input = $request->validate([
            'query' => ['nullable', 'string', 'max:100'],
            'limit' => ['nullable', 'integer', 'between:1,'.self::MAX_RESULTS],
        ]);

        $keyword = trim($input['query'] ?? '');

        $articles = Article::published()
            ->when($keyword !== '', fn (Builder $query) => $query->where(fn (Builder $nested) => $nested
                ->where('title', 'like', "%{$keyword}%")
                ->orWhere('excerpt', 'like', "%{$keyword}%")
                ->orWhere('focus_keyword', 'like', "%{$keyword}%")))
            ->orderByDesc('published_at')
            ->limit($input['limit'] ?? 10)
            ->get();

        return Response::structured([
            'count' => $articles->count(),
            'articles' => $articles->map(fn (Article $article): array => [
                'title' => $article->title,
                'summary' => $article->getEffectiveMetaDescription(),
                'url' => site_url(route('articles.show', $article->slug, false)),
                'published_at' => $article->published_at->toDateString(),
                'reading_minutes' => $article->reading_time,
            ])->all(),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()
                ->max(100)
                ->description('Keyword matched against article title, excerpt, and focus keyword, in Indonesian.'),
            'limit' => $schema->integer()
                ->min(1)
                ->max(self::MAX_RESULTS)
                ->default(10)
                ->description('Maximum number of articles to return.'),
        ];
    }
}
