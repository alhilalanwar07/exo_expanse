<?php

namespace App\Livewire\Admin;

use App\Domain\Invitations\InvitationTypeRegistry;
use App\Models\Invitation;
use App\Models\Theme;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * The demo invitation in the preview frame of the Theme Builder: the same page guests get, with
 * the theme as it is in the form instead of the one in the database.
 */
class ThemePreview extends Component
{
    public const SESSION_KEY = 'theme_builder_preview';

    #[Locked]
    public Invitation $invitation;

    #[Locked]
    public string $themeComponent = '';

    public function mount(InvitationTypeRegistry $registry): void
    {
        $theme = new Theme(session(self::SESSION_KEY, []));

        $this->themeComponent = $theme->component();
        $this->invitation = $registry->forType($theme->invitationType())->buildDemoInvitation($theme);
    }

    public function render(): View
    {
        return view('livewire.admin.theme-preview')
            ->layout('layouts.invitation-layout', ['analytics' => false]);
    }
}
