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
    /** How strongly the couple's background photo shows through the page; the opacity set in core.css */
    public const PHOTO_SHARE = 0.14;

    /** How much darker textured paper gets than the theme's page color */
    public const PAPER_SHARE = 0.07;

    private const TEXT_ROLES = ['text', 'heading', 'muted', 'primary'];

    public static function css(ThemeManifest $theme, AppearanceData $appearance): string
    {
        $colors = $theme->colors();
        $page = self::page($theme, $appearance);
        $colors = self::withTextColor($colors, $page, $appearance->textColor);
        $colors = self::withPrimaryColor($colors, $page, $appearance->primaryColor);
        $colors = self::readableOnPage($colors, $page);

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

    /** The page color words must be readable on: a photo or textured paper is darker in places. */
    private static function page(ThemeManifest $theme, AppearanceData $appearance): string
    {
        $share = ($appearance->backgroundUrl === null ? 0 : self::PHOTO_SHARE)
            + (isset($theme->ornaments()['paper']) ? self::PAPER_SHARE : 0);

        return Palette::clouded($theme->colors()['bg'], $share);
    }

    /**
     * @param  array<string, string>  $colors
     * @return array<string, string>
     */
    private static function readableOnPage(array $colors, string $page): array
    {
        foreach (self::TEXT_ROLES as $role) {
            $colors[$role] = Palette::readableOn($colors[$role], $page);
        }

        return $colors;
    }

    /**
     * @param  array<string, string>  $colors
     * @return array<string, string>
     */
    private static function withTextColor(array $colors, string $page, ?string $textColor): array
    {
        if ($textColor === null) {
            return $colors;
        }

        $ink = self::ink($textColor, $page, $colors['surface']);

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
    private static function withPrimaryColor(array $colors, string $page, ?string $primaryColor): array
    {
        if ($primaryColor === null) {
            return $colors;
        }

        $ink = self::ink($primaryColor, $page, $colors['surface']);

        return [
            ...$colors,
            'heading' => $ink,
            'primary' => $ink,
            'on-primary' => Palette::readableOn('#FFFFFF', $ink),
        ];
    }

    /** Text stands on the page as well as on cards, and either can be the harder one. */
    private static function ink(string $color, string $page, string $surface): string
    {
        return Palette::readableOn(Palette::readableOn($color, $page), $surface);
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
