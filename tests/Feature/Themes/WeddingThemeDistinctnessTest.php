<?php

namespace Tests\Feature\Themes;

use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\File;

/**
 * All wedding themes share one structure, so what sets them apart is what they do not share.
 */
class WeddingThemeDistinctnessTest extends TestCase
{
    public function test_no_two_themes_share_their_paper_dark_color_or_typefaces(): void
    {
        $themes = array_filter(config('wedding-themes'), fn (array $theme) => isset($theme['colors']));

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

        foreach (config('wedding-themes') as $slug => $theme) {
            if (isset($theme['colors'])) {
                foreach (File::allFiles(public_path("themes/{$slug}/assets")) as $file) {
                    $pictures["{$slug}/{$file->getRelativePathname()}"] = md5_file($file->getPathname());
                }
            }
        }

        $this->assertAllDifferent('gambar', $pictures);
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
