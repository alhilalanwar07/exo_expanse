<?php

namespace App\Livewire\Themes;

use App\Domain\Invitations\Wedding\CustomTheme;
use App\Domain\Invitations\Wedding\ThemeManifest;
use App\Models\Invitation;
use Livewire\Attributes\Locked;

/**
 * Every theme made in the Theme Builder.
 */
class Generic extends WeddingTheme
{
    /**
     * Kept here because a demo and a preview are built again after every action, without their theme.
     *
     * @var array<string, mixed>
     */
    #[Locked]
    public array $settings = [];

    public function mount(Invitation $invitation, ?array $metadata = null): void
    {
        parent::mount($invitation, $metadata);

        $this->settings = CustomTheme::settings($invitation->theme);
    }

    protected function slug(): string
    {
        return CustomTheme::SLUG;
    }

    protected function manifest(): ThemeManifest
    {
        return CustomTheme::manifest($this->settings);
    }
}
