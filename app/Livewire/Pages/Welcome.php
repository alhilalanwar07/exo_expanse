<?php

namespace App\Livewire\Pages;

use App\Enums\InvitationType;
use App\Models\Theme;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Undangan Digital Premium & Elegan')]
class Welcome extends Component
{
    public string $themeTypeFilter = 'all';

    public function setThemeTypeFilter(string $type): void
    {
        if ($type === 'all' || InvitationType::tryFrom($type)?->isAvailable()) {
            $this->themeTypeFilter = $type;
        }
    }

    #[Computed]
    public function availableTypeTabs(): array
    {
        return InvitationType::available();
    }

    #[Computed]
    public function themes()
    {
        // Pastikan Model Theme ada, jika tidak, mock
        if (class_exists(Theme::class)) {
            $query = Theme::where('is_active', true);

            if ($this->themeTypeFilter !== 'all') {
                $query->forType($this->themeTypeFilter);
            }

            return $query->limit(8)->get();
        }

        return collect([]);
    }

    public function render()
    {
        return view('livewire.pages.welcome');
    }
}
