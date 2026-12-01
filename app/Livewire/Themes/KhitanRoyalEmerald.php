<?php

namespace App\Livewire\Themes;

use App\Livewire\Themes\Concerns\InteractsWithThemeInvitation;
use Livewire\Component;

class KhitanRoyalEmerald extends Component
{
    use InteractsWithThemeInvitation;

    public function render()
    {
        return view('livewire.themes.khitan-royal-emerald', $this->resolveWishesData());
    }
}
