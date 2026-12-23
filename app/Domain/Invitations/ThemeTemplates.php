<?php

namespace App\Domain\Invitations;

use App\Domain\Invitations\Wedding\CustomTheme;
use App\Enums\InvitationType;

/**
 * The Livewire components that can show an invitation. A theme names one in themes.view_file:
 * a design that ships with the app, or the one that follows the settings of the Theme Builder.
 */
final class ThemeTemplates
{
    public const CUSTOM = 'themes.'.CustomTheme::SLUG;

    private const FORMER_NAMES = [
        'themes.adat-bugis-02' => 'themes.3d-adat-bugis-02',
        'themes.silent-haven' => 'themes.3d-silent-haven',
    ];

    /** @return list<string> */
    public static function for(InvitationType $type): array
    {
        if ($type->isWedding()) {
            return [self::CUSTOM, ...array_map(fn (string $slug) => 'themes.'.$slug, array_keys(config('wedding-themes')))];
        }

        return collect(StarterThemeCatalog::definitions())
            ->where('invitation_type', $type->value)
            ->pluck('view_file')
            ->values()
            ->all();
    }

    /**
     * The component for a theme. Older versions of the Theme Builder wrote a component per theme;
     * those themes now follow their settings.
     */
    public static function resolve(string $name, InvitationType $type): string
    {
        $name = self::FORMER_NAMES[$name] ?? $name;
        $templates = self::for($type);

        return in_array($name, $templates, true) ? $name : $templates[0] ?? self::CUSTOM;
    }
}
