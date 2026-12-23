<?php

namespace App\Domain\Invitations\Wedding\Support;

final class Palette
{
    /**
     * SVG feFunc tables that recolor flowers and ornaments: from a dark shade of the
     * given color to a soft, nearly white tint of it.
     *
     * @param  string  $hex  Normalized color, e.g. "#A1B2C3"
     * @return array{r: string, g: string, b: string}
     */
    public static function duotone(string $hex): array
    {
        [$red, $green, $blue] = array_map('hexdec', str_split(ltrim($hex, '#'), 2));

        return [
            'r' => self::channelStops($red, 0.985),
            'g' => self::channelStops($green, 0.970),
            'b' => self::channelStops($blue, 0.965),
        ];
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
