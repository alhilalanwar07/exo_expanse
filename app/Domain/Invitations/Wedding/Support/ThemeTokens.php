<?php

namespace App\Domain\Invitations\Wedding\Support;

use App\Domain\Invitations\Wedding\Data\AppearanceData;
use App\Domain\Invitations\Wedding\ThemeManifest;

/**
 * The CSS variables a theme is painted with: its own palette, adjusted to the
 * colors and background photo the couple picked in the Builder.
 */
final class ThemeTokens
{
    public static function css(ThemeManifest $theme, AppearanceData $appearance): string
    {
        $colors = self::withPrimaryColor(
            self::withTextColor($theme->colors(), $appearance->textColor),
            $appearance->primaryColor,
        );

        $tokens = [
            ...$colors,
            'foil-dark' => Palette::mix($colors['accent'], '#000000', 0.38),
            'foil-light' => Palette::mix($colors['accent'], '#FFFFFF', 0.25),
            'deep-foil-dark' => Palette::mix($colors['deep-accent'], '#000000', 0.38),
            'deep-foil-light' => Palette::mix($colors['deep-accent'], '#FFFFFF', 0.55),
            'photo-accent' => self::lightest($theme->colors()['accent'], $colors['accent'], $colors['deep-accent']),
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
    private static function withTextColor(array $colors, ?string $textColor): array
    {
        if ($textColor === null) {
            return $colors;
        }

        $ink = self::ink($textColor, $colors);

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

    /**
     * @param  array<string, string>  $colors
     * @return array<string, string>
     */
    private static function withPrimaryColor(array $colors, ?string $primaryColor): array
    {
        if ($primaryColor === null) {
            return $colors;
        }

        $ink = self::ink($primaryColor, $colors);

        return [
            ...$colors,
            'heading' => $ink,
            'primary' => $ink,
            'on-primary' => Palette::readableOn('#FFFFFF', $ink),
        ];
    }

    /**
     * Text stands on the page as well as on cards, and either can be the harder one.
     *
     * @param  array<string, string>  $colors
     */
    private static function ink(string $color, array $colors): string
    {
        return Palette::readableOn(Palette::readableOn($color, $colors['bg']), $colors['surface']);
    }

    /** The photobooth frame lies over a guest's photo, where a dark line would disappear. */
    private static function lightest(string ...$colors): string
    {
        return collect($colors)->sortByDesc(fn (string $color) => Palette::contrast($color, '#000000'))->first();
    }

    private static function url(string $url): string
    {
        return 'url("'.str_replace(['"', '\\', "\n", "\r"], ['%22', '%5C', '', ''], $url).'")';
    }
}
