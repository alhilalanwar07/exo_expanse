<?php

namespace Tests\Feature\Themes;

use App\Domain\Invitations\Wedding\CustomTheme;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\File;

/**
 * Covers the themes on <x-themes.wedding.invitation>; the Elementor exports were never documented.
 */
class WeddingThemeAssetsTest extends TestCase
{
    private const MAX_BYTES = 200 * 1024;

    public function test_every_asset_is_documented_and_light(): void
    {
        $documentation = File::get(base_path('docs/ASET_TEMA.md'));

        foreach ($this->themes() as $slug => $theme) {
            $section = str($documentation)->after("## {$slug} ")->before("\n## ")->value();

            foreach (File::allFiles(public_path("themes/{$slug}/assets")) as $file) {
                $path = str_replace('\\', '/', $file->getRelativePathname());

                $this->assertStringContainsString("`{$path}`", $section, "{$slug}/{$path} belum dicatat");

                if ($path !== ($theme['music'] ?? null)) {
                    $this->assertLessThanOrEqual(self::MAX_BYTES, $file->getSize(), "{$slug}/{$path} terlalu besar");
                }
            }
        }
    }

    /** @return array<string, array<string, mixed>> */
    private function themes(): array
    {
        return [
            ...array_filter(config('wedding-themes'), fn (array $theme) => isset($theme['fonts_url'])),
            CustomTheme::SLUG => [],
        ];
    }
}
