<?php

namespace App\Livewire;

use App\Models\Invitation;
use App\Services\ImageService;
use App\Services\ThemeService;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ThemePage extends Component
{
    #[Locked]
    public string $slug = '';

    #[Locked]
    public Invitation $invitation;

    #[Locked]
    public string $themeComponent = 'themes.generic';

    #[Locked]
    public string $themeCssVariables = '';

    #[Locked]
    public string $googleFontsUrl = '';

    #[Locked]
    public ?array $metadata = null;

    public function mount(string $slug, ThemeService $themeService): void
    {
        $this->slug = $slug;
        $this->invitation = Invitation::where('slug', $slug)->firstOrFail();

        // Resolve Theme Component
        if ($this->invitation->theme) {
            $this->themeComponent = $this->invitation->theme->view_file ?? 'themes.'.$this->invitation->theme->slug;
        }

        // Generate Theme CSS & Fonts using Service
        $themeConfig = $themeService->getThemeConfig($this->invitation);
        $this->themeCssVariables = $themeService->generateCssVariables($themeConfig);
        $this->googleFontsUrl = $themeService->getGoogleFontsUrl($themeConfig['fonts']);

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
