<?php

namespace App\Livewire;

use App\Domain\Invitations\InvitationTypeRegistry;
use App\Enums\InvitationType;
use App\Models\Invitation;
use App\Models\Theme;
use App\Services\ImageService;
use App\Services\ThemeService;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;

class DemoPage extends Component
{
    #[Url(as: 'theme')]
    public string $themeSlug = '';

    #[Url(as: 'type')]
    public string $eventTypeFilter = '';

    #[Locked]
    public string $themeComponent = 'themes.generic';

    #[Locked]
    public string $themeCssVariables = '';

    #[Locked]
    public string $googleFontsUrl = '';

    #[Locked]
    public ?array $metadata = null;

    public Invitation $invitation;

    public array $themes = [];

    public array $groupedThemes = [];

    public function mount(ThemeService $themeService): void
    {
        $activeThemes = Theme::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'invitation_type', 'thumbnail_url', 'is_premium']);

        $this->themes = $activeThemes->toArray();

        $grouped = [];
        foreach ($activeThemes as $t) {
            $typeEnum = $t->invitationType();
            $label = $typeEnum->emoji().' '.$typeEnum->label();
            $grouped[$label][] = [
                'slug' => $t->slug,
                'name' => $t->name,
                'is_premium' => (bool) $t->is_premium,
            ];
        }
        $this->groupedThemes = $grouped;

        // Build demo invitation matching the selected theme's invitation type
        $this->invitation = $this->buildDemoInvitation();

        // Generate theme rendering data
        $this->resolveTheme($themeService);
    }

    private function resolveTheme(ThemeService $themeService): void
    {
        $theme = $this->invitation->theme;

        if ($theme) {
            $this->themeComponent = $theme->view_file ?? 'themes.'.$theme->slug;
        } else {
            $this->themeComponent = 'themes.generic';
        }

        $themeConfig = $themeService->getThemeConfig($this->invitation);
        $this->themeCssVariables = $themeService->generateCssVariables($themeConfig);
        $this->googleFontsUrl = $themeService->getGoogleFontsUrl($themeConfig['fonts']);

        $ogMeta = app(ImageService::class)->resolveOgImageMetadata(null, $theme?->thumbnail_url);
        $typeLabel = $this->invitation->invitationType()->label();

        $this->metadata = [
            'title' => "Demo Tema Undangan {$typeLabel} - ExoInvite",
            'description' => "Preview tema undangan digital {$typeLabel} ExoInvite. Lihat berbagai pilihan tema premium untuk undangan online Anda.",
            'image' => $ogMeta['url'],
            'image_alt' => "Demo Tema Undangan {$typeLabel} - ExoInvite",
            'image_type' => $ogMeta['type'],
            'image_width' => $ogMeta['width'],
            'image_height' => $ogMeta['height'],
            'url' => request()->url(),
        ];
    }

    private function buildDemoInvitation(): Invitation
    {
        $theme = null;

        if ($this->themeSlug !== '') {
            $theme = Theme::where('slug', $this->themeSlug)->where('is_active', true)->first();
        }

        if (! $theme && $this->eventTypeFilter !== '') {
            $requestedType = InvitationType::tryFrom(strtolower(trim($this->eventTypeFilter)));
            if ($requestedType) {
                $theme = Theme::where('is_active', true)->forType($requestedType)->orderBy('name')->first();
            }
        }

        if (! $theme) {
            $theme = Theme::where('is_active', true)->first();
        }

        if ($theme) {
            $this->themeSlug = $theme->slug;
        }

        $resolvedType = $theme
            ? $theme->invitationType()
            : InvitationType::resolve($this->eventTypeFilter ?: null);

        return app(InvitationTypeRegistry::class)
            ->forType($resolvedType)
            ->buildDemoInvitation($theme);
    }

    public function render()
    {
        return view('livewire.demo-page')
            ->layout('layouts.invitation-layout', ['metadata' => $this->metadata]);
    }
}
