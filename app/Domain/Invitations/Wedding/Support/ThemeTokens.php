<?php

namespace App\Domain\Invitations\Wedding\Support;

use App\Domain\Invitations\Wedding\Data\AppearanceData;
use App\Domain\Invitations\Wedding\ThemeManifest;

/**
 * The CSS variables a theme is painted with: its own palette, adjusted to the
 * text color and background photo the couple picked in the Builder.
 */
final class ThemeTokens
{
    public static function css(ThemeManifest $theme, AppearanceData $appearance): string
    {
        $colors = self::colors($theme->colors(), $appearance->textColor);

        $tokens = [
            ...$colors,
            'foil-dark' => Palette::mix($colors['accent'], '#000000', 0.38),
            'foil-light' => Palette::mix($colors['accent'], '#FFFFFF', 0.25),
            'deep-foil-dark' => Palette::mix($colors['deep-accent'], '#000000', 0.38),
            'deep-foil-light' => Palette::mix($colors['deep-accent'], '#FFFFFF', 0.55),
        ];

        foreach ($theme->fonts() as $role => $family) {
            $tokens['font-'.$role] = $family;
        }

        foreach ($theme->ornaments() as $name => $url) {
            $tokens['ornament-'.$name] = self::url($url);
        }

        if ($appearance->backgroundUrl !== null) {
            $tokens['bg-photo'] = self::url($appearance->backgroundUrl);
        }

        return collect($tokens)
            ->map(fn (string $value, string $name) => "--theme-{$name}:{$value}")
            ->implode(';');
    }

    /**
     * @param  array<string, string>  $colors
     * @return array<string, string>
     */
    private static function colors(array $colors, ?string $textColor): array
    {
        if ($textColor === null) {
            return $colors;
        }

        // Text stands on the page as well as on cards, and either can be the harder one
        $ink = Palette::readableOn(Palette::readableOn($textColor, $colors['bg']), $colors['surface']);

        return [
            ...$colors,
            'text' => $ink,
            'heading' => $ink,
            'muted' => $ink,
            'primary' => $ink,
            'on-primary' => Palette::readableOn('#FFFFFF', $ink),
            'accent' => $ink,
            // Lightening a dark color for the dark sections would turn maroon into pink,
            // so those keep the theme's own accent unless the chosen color works there as it is.
            'deep-accent' => Palette::isReadable($textColor, $colors['deep']) ? $textColor : $colors['deep-accent'],
        ];
    }

    private static function url(string $url): string
    {
        return 'url("'.str_replace(['"', '\\', "\n", "\r"], ['%22', '%5C', '', ''], $url).'")';
    }
}
