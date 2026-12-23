<?php

namespace Tests\Feature\Themes;

use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\File;

/**
 * Covers the themes painted from config/wedding-themes.php; the assets of older
 * themes were never documented.
 */
class WeddingThemeAssetsTest extends TestCase
{
    private const MAX_BYTES = 200 * 1024;

    public function test_every_asset_is_documented_and_light(): void
    {
        $documentation = File::get(base_path('docs/ASET_TEMA.md'));

        foreach ($this->themes() as $slug) {
            $section = str($documentation)->after("## {$slug} ")->before("\n## ")->value();

            foreach (File::allFiles(public_path("themes/{$slug}/assets")) as $file) {
                $path = str_replace('\\', '/', $file->getRelativePathname());

                $this->assertStringContainsString("`{$path}`", $section, "{$slug}/{$path} belum dicatat");
                $this->assertLessThanOrEqual(self::MAX_BYTES, $file->getSize(), "{$slug}/{$path} terlalu besar");
            }
        }
    }

    /** @return list<string> */
    private function themes(): array
    {
        return array_keys(array_filter(config('wedding-themes'), fn (array $theme) => isset($theme['colors'])));
    }
}
