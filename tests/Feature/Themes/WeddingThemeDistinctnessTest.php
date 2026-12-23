<?php

namespace Tests\Feature\Themes;

use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Arr;

/**
 * The themes on <x-themes.wedding.invitation> share one structure, so what sets them apart is what
 * they do not share.
 */
class WeddingThemeDistinctnessTest extends TestCase
{
    public function test_no_two_themes_share_their_paper_dark_color_or_typefaces(): void
    {
        $themes = $this->themes();

        $this->assertAllDifferent('warna latar', array_map(fn (array $theme) => $theme['colors']['bg'], $themes));
        $this->assertAllDifferent('warna gelap', array_map(fn (array $theme) => $theme['colors']['deep'], $themes));
        $this->assertAllDifferent('huruf judul dan nama', array_map(
            fn (array $theme) => $theme['fonts']['heading'].' + '.$theme['fonts']['script'],
            $themes,
        ));
    }

    public function test_no_two_themes_share_a_picture(): void
    {
        $pictures = [];

        foreach ($this->themes() as $slug => $theme) {
            // The cover photo may close the page as well, so a file counts once per theme
            foreach (array_unique(Arr::flatten(Arr::only($theme, ['ornaments', 'demo']))) as $path) {
                $pictures["{$slug}/{$path}"] = md5_file(public_path("themes/{$slug}/assets/{$path}"));
            }
        }

        $this->assertAllDifferent('gambar', $pictures);
    }

    /** @return array<string, array<string, mixed>> */
    private function themes(): array
    {
        return array_filter(config('wedding-themes'), fn (array $theme) => isset($theme['fonts_url']));
    }

    /** @param  array<string, string>  $values */
    private function assertAllDifferent(string $what, array $values): void
    {
        foreach ($values as $name => $value) {
            $same = array_keys($values, $value, true);

            $this->assertCount(1, $same, "{$what} {$value} dipakai bersama oleh ".implode(', ', $same));
        }
    }
}
