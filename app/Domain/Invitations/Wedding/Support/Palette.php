<?php

namespace App\Domain\Invitations\Wedding\Support;

/**
 * Color math for themes. Every color is a normalized hex value such as "#A1B2C3".
 */
final class Palette
{
    /** WCAG AA for normal text */
    public const READABLE = 4.5;

    /**
     * SVG feFunc tables that recolor flowers and ornaments: from a dark shade of the
     * given color to a soft, nearly white tint of it.
     *
     * @return array{r: string, g: string, b: string}
     */
    public static function duotone(string $hex): array
    {
        [$red, $green, $blue] = self::channels($hex);

        return [
            'r' => self::channelStops($red, 0.985),
            'g' => self::channelStops($green, 0.970),
            'b' => self::channelStops($blue, 0.965),
        ];
    }

    public static function contrast(string $first, string $second): float
    {
        $luminances = [self::luminance($first), self::luminance($second)];

        return (max($luminances) + 0.05) / (min($luminances) + 0.05);
    }

    public static function isReadable(string $color, string $background): bool
    {
        return self::contrast($color, $background) >= self::READABLE;
    }

    /** Whether white stands out from the color more than black does. */
    public static function isDark(string $color): bool
    {
        return self::strongestOn($color) === '#FFFFFF';
    }

    /** The color that stands out most from the background. */
    public static function clearest(string $background, string ...$colors): string
    {
        return collect($colors)->sortByDesc(fn (string $color) => self::contrast($color, $background))->first();
    }

    /**
     * $share of $second blended into $first.
     */
    public static function mix(string $first, string $second, float $share): string
    {
        $second = self::channels($second);

        return vsprintf('#%02X%02X%02X', array_map(
            fn (int $channel, int $index): int => (int) round($channel + ($second[$index] - $channel) * $share),
            self::channels($first),
            [0, 1, 2],
        ));
    }

    /**
     * The closest shade of a color that can still be read on the background.
     */
    public static function readableOn(string $color, string $background): string
    {
        $target = self::strongestOn($background);

        for ($share = 0.0; $share < 1; $share += 0.04) {
            $shade = self::mix($color, $target, $share);

            if (self::isReadable($shade, $background)) {
                return $shade;
            }
        }

        return $target;
    }

    /**
     * The background at its hardest to read on, where a photo or texture brings it closer to the text.
     */
    public static function clouded(string $background, float $share): string
    {
        return self::mix($background, self::strongestOn($background), $share);
    }

    private static function strongestOn(string $background): string
    {
        return self::luminance($background) > 0.18 ? '#000000' : '#FFFFFF';
    }

    /** @return array{int, int, int} */
    private static function channels(string $hex): array
    {
        return array_map('hexdec', str_split(ltrim($hex, '#'), 2));
    }

    private static function luminance(string $hex): float
    {
        [$red, $green, $blue] = array_map(function (int $channel): float {
            $value = $channel / 255;

            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, self::channels($hex));

        return 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
    }

    private static function channelStops(int $channel, float $whiteEnd): string
    {
        $base = $channel / 255;
        $dark = $base * 0.45;
        $light = (0.92 * 251 + 0.08 * $channel) / 255;
        $soft = ($base + $light) / 2;

        return implode(' ', array_map(
            fn (float $stop): string => number_format(min(1, max(0, $stop)), 3, '.', ''),
            [$dark, $base, $soft, $light, $whiteEnd]
        ));
    }
}
