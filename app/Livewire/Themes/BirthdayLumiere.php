<?php

namespace App\Livewire\Themes;

use App\Livewire\Themes\Concerns\InteractsWithThemeInvitation;
use Livewire\Component;

class BirthdayLumiere extends Component
{
    use InteractsWithThemeInvitation;

    public function render()
    {
        return view('livewire.themes.birthday-lumiere', $this->resolveWishesData());
    }
}
