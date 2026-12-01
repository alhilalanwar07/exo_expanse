<?php

namespace App\Livewire\Themes;

use App\Livewire\Themes\Concerns\InteractsWithThemeInvitation;
use Livewire\Component;

class GraduationPrestige extends Component
{
    use InteractsWithThemeInvitation;

    public function render()
    {
        return view('livewire.themes.graduation-prestige', $this->resolveWishesData());
    }
}
