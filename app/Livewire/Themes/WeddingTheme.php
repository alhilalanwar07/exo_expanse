<?php

namespace App\Livewire\Themes;

use App\Domain\Invitations\Wedding\ThemeManifest;
use App\Domain\Invitations\Wedding\WeddingThemeDataFactory;
use App\Livewire\Themes\Concerns\InteractsWithThemeInvitation;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;

/**
 * Base of every wedding theme. A theme only names itself; its data comes from
 * WeddingThemeDataFactory and its looks from the Blade view with the same name.
 */
abstract class WeddingTheme extends Component
{
    use InteractsWithThemeInvitation;

    /**
     * Key in config/wedding-themes.php and file name of the view.
     */
    abstract protected function slug(): string;

    protected function manifest(): ThemeManifest
    {
        return ThemeManifest::for($this->slug());
    }

    /**
     * Livewire restores a model that was never saved as an empty one, so the
     * demo has to be built again or it loses its names after the first action.
     */
    public function hydrate(): void
    {
        if (! $this->invitation->exists) {
            $this->invitation = $this->invitation->typeDefinition()->buildDemoInvitation();
        }
    }

    public function render(WeddingThemeDataFactory $factory): View
    {
        $wishes = $this->resolveWishesData();

        return view('livewire.themes.'.$this->slug(), [
            ...$wishes,
            'attendingGuestsCount' => $this->attendingGuestsCount($wishes['wishes']),
            'wedding' => $factory->make($this->invitation, $this->manifest()),
        ]);
    }

    private function attendingGuestsCount(Collection $wishes): int
    {
        // $wishes holds only the latest ones, so real invitations are counted in the database.
        $source = $this->invitation->exists ? $this->invitation->wishes() : $wishes;

        return (int) $source->whereIn('attendance_status', ['confirmed', 'present'])->sum('pax');
    }
}
