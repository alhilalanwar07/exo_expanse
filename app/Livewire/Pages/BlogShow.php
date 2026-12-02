<?php

namespace App\Livewire\Pages;

use App\Enums\InvitationType;
use App\Models\Article;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class BlogShow extends Component
{
    public Article $article;

    public function mount(string $slug): void
    {
        $this->article = Article::with('user')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();
    }

    public function render()
    {
        $ogImage = $this->article->image
            ? og_img_url($this->article->image)
            : null;

        $relatedArticles = Article::where('status', 'published')
            ->whereNotNull('published_at')
            ->whereKeyNot($this->article->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('livewire.pages.blog-show', [
            'relatedArticles' => $relatedArticles,
            'availableTypes' => InvitationType::available(),
        ])
            ->title($this->article->title.' — ExoInvite Blog')
            ->layoutData([
                'metaDescription' => $this->article->getEffectiveMetaDescription(),
                'metaKeywords' => $this->article->meta_keywords,
                'canonicalUrl' => route('articles.show', $this->article->slug),
                'ogType' => 'article',
                'ogImage' => $ogImage,
            ]);
    }
}
