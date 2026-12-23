<?php

namespace App\Domain\Invitations\Wedding\Support;

/**
 * Turns the six colors of the Theme Builder into the full palette a wedding theme is painted
 * with. Whatever is picked, words stay readable: a color is darkened or lightened as needed.
 */
final class CustomPalette
{
    /** Below this contrast a line or ornament can hardly be told apart from the page */
    private const VISIBLE = 1.5;

    /**
     * @param  array{primary: string, secondary: string, accent: string, text: string, heading: string, background: string}  $chosen
     * @return array<string, string> The roles listed in resources/css/themes/core.css
     */
    public static function from(array $chosen): array
    {
        $page = $chosen['background'];
        $deep = $chosen['secondary'];
        $surface = Palette::mix($page, '#FFFFFF', Palette::isDark($page) ? 0.07 : 0.6);
        $ink = fn (string $color): string => Palette::readableOn(Palette::readableOn($color, $page), $surface);

        $heading = $ink($chosen['heading']);
        $primary = $ink(self::visible($chosen['primary'], $page, $heading));
        $accent = self::visible($chosen['accent'], $page, $chosen['primary'], $heading);

        return [
            'bg' => $page,
            'surface' => $surface,
            'text' => $ink($chosen['text']),
            'heading' => $heading,
            'muted' => $ink(Palette::mix($chosen['text'], $page, 0.2)),
            'primary' => $primary,
            'on-primary' => Palette::readableOn('#FFFFFF', $primary),
            'accent' => $accent,
            'border' => Palette::mix($page, $accent, 0.4),
            'deep' => $deep,
            'on-deep' => Palette::readableOn(Palette::clearest($deep, $page, $chosen['text']), $deep),
            'deep-accent' => Palette::readableOn(self::visible($chosen['accent'], $deep, $chosen['primary'], $page), $deep),
        ];
    }

    /** The first of the colors that stands out from the background, or else the last one. */
    private static function visible(string $color, string $background, string ...$otherwise): string
    {
        foreach ([$color, ...$otherwise] as $candidate) {
            if (Palette::contrast($candidate, $background) >= self::VISIBLE) {
                return $candidate;
            }
        }

        return $candidate;
    }
}
