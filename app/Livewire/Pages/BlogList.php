<?php

namespace App\Livewire\Pages;

use App\Enums\InvitationType;
use App\Models\Article;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.guest')]
#[Title('Blog — Inspirasi & Panduan Undangan Digital | ExoInvite')]
class BlogList extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    public function render()
    {
        $keyword = trim($this->search);

        $articles = Article::with('user')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->when($keyword !== '', function ($query) use ($keyword): void {
                $query->where(function ($nested) use ($keyword): void {
                    $nested->where('title', 'like', '%'.$keyword.'%')
                        ->orWhere('excerpt', 'like', '%'.$keyword.'%')
                        ->orWhere('focus_keyword', 'like', '%'.$keyword.'%');
                });
            })
            ->orderByDesc('published_at')
            ->paginate(12);

        return view('livewire.pages.blog-list', [
            'articles' => $articles,
            'availableTypes' => InvitationType::available(),
        ])->layoutData([
            'metaDescription' => 'Baca artikel terbaru seputar tips undangan digital, inspirasi Pernikahan, Ulang Tahun, Aqiqah, Khitanan, dan Wisuda di ExoInvite.',
            'canonicalUrl' => route('articles.index'),
        ]);
    }
}
