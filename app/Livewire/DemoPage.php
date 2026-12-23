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
    public string $activeEventType = 'wedding';

    #[Locked]
    public string $activeThemeName = '';

    #[Locked]
    public bool $isEmbedded = false;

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

    /** @var array<int, array{slug: string, name: string, is_premium: bool}> */
    public array $filteredThemes = [];

    /** @var array<int, array{value: string, label: string, emoji: string, is_new: bool, theme_count: int, url: string}> */
    public array $availableDemoTypes = [];

    public function mount(ThemeService $themeService): void
    {
        $this->isEmbedded = request()->boolean('embed');

        $activeThemes = Theme::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'invitation_type', 'thumbnail_url', 'is_premium']);

        $this->themes = $activeThemes->toArray();

        $grouped = [];
        $countsByType = [];

        foreach ($activeThemes as $t) {
            $typeEnum = $t->invitationType();
            $label = $typeEnum->emoji().' '.$typeEnum->label();
            $grouped[$label][] = [
                'slug' => $t->slug,
                'name' => $t->name,
                'is_premium' => (bool) $t->is_premium,
            ];
            $countsByType[$typeEnum->value] = ($countsByType[$typeEnum->value] ?? 0) + 1;
        }
        $this->groupedThemes = $grouped;

        // Build demo invitation matching the requested theme or invitation type
        $this->invitation = $this->buildDemoInvitation();

        $activeTypeEnum = InvitationType::resolve($this->activeEventType);

        // Expose ONLY themes matching the currently selected invitation type
        $this->filteredThemes = $activeThemes
            ->filter(fn (Theme $t) => $t->invitationType() === $activeTypeEnum)
            ->map(fn (Theme $t) => [
                'slug' => $t->slug,
                'name' => $t->name,
                'is_premium' => (bool) $t->is_premium,
            ])
            ->values()
            ->all();

        // Build switcher tabs for all available invitation types that have active themes (or the active type itself)
        $demoTypes = [];
        foreach (InvitationType::available() as $typeEnum) {
            $count = $countsByType[$typeEnum->value] ?? 0;
            if ($count === 0 && $typeEnum !== $activeTypeEnum) {
                continue;
            }

            $demoTypes[] = [
                'value' => $typeEnum->value,
                'label' => $typeEnum->label(),
                'emoji' => $typeEnum->emoji(),
                'is_new' => $typeEnum->isNewFeature(),
                'theme_count' => $count,
                'url' => route('invitation.demo', ['type' => $typeEnum->value]),
            ];
        }
        $this->availableDemoTypes = $demoTypes;

        // Generate theme rendering data
        $this->resolveTheme($themeService);
    }

    public function activeTypeEnum(): InvitationType
    {
        return InvitationType::resolve($this->activeEventType);
    }

    public function backUrl(): string
    {
        return auth()->check()
            ? route('invitations.new')
            : route('home').'#themes';
    }

    public function backLabel(): string
    {
        return auth()->check() ? 'Pilih Acara' : 'Katalog';
    }

    public function useThemeUrl(): string
    {
        $params = array_filter([
            'type' => $this->activeEventType,
            'theme' => $this->themeSlug !== '' ? $this->themeSlug : null,
        ]);

        return auth()->check()
            ? route('invitations.create', $params)
            : route('register', $params);
    }

    public function useThemeLabel(): string
    {
        return auth()->check() ? 'Pakai Tema Ini' : 'Buat Undangan';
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

        $ogMeta = app(ImageService::class)->resolveOgImageMetadata(null, $theme?->catalogImage());
        $typeLabel = $this->invitation->invitationType()->label();
        $themeSuffix = $this->activeThemeName !== '' ? " ({$this->activeThemeName})" : '';

        $this->metadata = [
            'title' => "Demo Undangan {$typeLabel}{$themeSuffix} - ExoInvite",
            'description' => "Preview tema undangan digital {$typeLabel} ExoInvite. Lihat berbagai pilihan tema premium untuk undangan online Anda.",
            'image' => $ogMeta['url'],
            'image_alt' => "Demo Undangan {$typeLabel} - ExoInvite",
            'image_type' => $ogMeta['type'],
            'image_width' => $ogMeta['width'],
            'image_height' => $ogMeta['height'],
            'url' => request()->fullUrl(),
        ];
    }

    private function buildDemoInvitation(): Invitation
    {
        $theme = null;
        $requestedType = null;

        if ($this->eventTypeFilter !== '') {
            $candidate = InvitationType::tryFrom(strtolower(trim($this->eventTypeFilter)));
            if ($candidate && $candidate->isAvailable()) {
                $requestedType = $candidate;
            }
        }

        if ($this->themeSlug !== '') {
            $theme = Theme::where('slug', $this->themeSlug)->where('is_active', true)->first();
        }

        if (! $theme && $requestedType !== null) {
            $theme = Theme::where('is_active', true)
                ->forType($requestedType)
                ->orderBy('name')
                ->first();
        }

        if (! $theme) {
            $theme = Theme::where('is_active', true)
                ->forType(InvitationType::WEDDING)
                ->orderBy('name')
                ->first()
                ?? Theme::where('is_active', true)->orderBy('name')->first();
        }

        if ($theme) {
            $this->themeSlug = $theme->slug;
            $this->activeThemeName = $theme->name;
        }

        $resolvedType = $theme
            ? $theme->invitationType()
            : ($requestedType ?? InvitationType::WEDDING);

        $this->activeEventType = $resolvedType->value;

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
