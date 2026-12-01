<?php

namespace App\Livewire\Themes;

use App\Livewire\Themes\Concerns\InteractsWithThemeInvitation;
use Livewire\Component;

class AqiqahSerenity extends Component
{
    use InteractsWithThemeInvitation;

    public function render()
    {
        return view('livewire.themes.aqiqah-serenity', $this->resolveWishesData());
    }
}
