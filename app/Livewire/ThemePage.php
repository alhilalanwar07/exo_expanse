<?php

namespace App\Livewire;

use App\Domain\Invitations\ThemeTemplates;
use App\Models\Invitation;
use App\Services\ImageService;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ThemePage extends Component
{
    #[Locked]
    public string $slug = '';

    #[Locked]
    public Invitation $invitation;

    #[Locked]
    public string $themeComponent = ThemeTemplates::CUSTOM;

    #[Locked]
    public ?array $metadata = null;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $this->invitation = Invitation::where('slug', $slug)->firstOrFail();

        $this->themeComponent = $this->invitation->theme?->component() ?? ThemeTemplates::CUSTOM;

        // Determine OG Image: User's Cover Image -> Theme's Thumbnail -> Default
        $ogMeta = app(ImageService::class)->resolveOgImageMetadata(
            $this->invitation->cover_image,
            $this->invitation->theme?->catalogImage()
        );

        $guestName = trim((string) request('kpd', request('to', '')));

        // Metadata for SEO & WhatsApp / Social Previews (delegated by invitation type)
        $this->metadata = $this->invitation
            ->typeDefinition()
            ->buildMetadata($this->invitation, $ogMeta, $guestName);
    }

    public function render()
    {
        return view('livewire.theme-page')
            ->layout('layouts.invitation-layout', ['metadata' => $this->metadata]);
    }
}
