<?php

namespace Tests\Feature\Themes;

use App\Domain\Invitations\Wedding\Data\AppearanceData;
use App\Domain\Invitations\Wedding\Support\Palette;
use App\Domain\Invitations\Wedding\Support\ThemeTokens;
use App\Domain\Invitations\Wedding\ThemeManifest;
use Illuminate\Foundation\Testing\TestCase;

class WeddingThemePaletteTest extends TestCase
{
    /** Text color => backgrounds it is used on */
    private const PAIRS = [
        'text' => ['bg', 'surface'],
        'heading' => ['bg', 'surface'],
        'muted' => ['bg', 'surface'],
        'primary' => ['bg', 'surface'],
        'on-primary' => ['primary'],
        'on-deep' => ['deep'],
        'deep-accent' => ['deep'],
    ];

    /** "Warna Tulisan" presets of the Builder, a pale color, and a mid tone */
    private const CUSTOM_COLORS = ['#800000', '#5C1A1B', '#3B2A20', '#1F1F1F', '#FDE68A', '#2E8B57'];

    public function test_every_palette_is_readable(): void
    {
        foreach ($this->themes() as $theme) {
            $this->assertPaletteIsReadable($theme->colors(), $theme->slug);
        }
    }

    public function test_palettes_stay_readable_with_any_text_color_from_the_builder(): void
    {
        foreach ($this->themes() as $theme) {
            foreach (self::CUSTOM_COLORS as $color) {
                $this->assertPaletteIsReadable($this->tokens($theme, $color), "{$theme->slug} dengan {$color}");
            }
        }
    }

    public function test_a_dark_text_color_leaves_the_gold_of_dark_sections_alone(): void
    {
        $theme = ThemeManifest::for('royal-gold');
        $tokens = $this->tokens($theme, '#800000');

        $this->assertSame('#800000', $tokens['text']);
        $this->assertSame($theme->colors()['deep-accent'], $tokens['deep-accent']);
    }

    public function test_palettes_stay_readable_with_any_primary_color_from_the_builder(): void
    {
        foreach (self::CUSTOM_COLORS as $color) {
            $tokens = $this->tokens(ThemeManifest::for('wedding-walasuji'), null, $color);

            $this->assertPaletteIsReadable($tokens, "wedding-walasuji dengan warna utama {$color}");
        }

        $this->assertSame('#800000', $this->tokens(ThemeManifest::for('wedding-walasuji'), null, '#800000')['primary']);
    }

    public function test_the_photobooth_frame_uses_the_metal_that_shows_on_a_photo(): void
    {
        foreach ($this->themes() as $theme) {
            $this->assertGreaterThanOrEqual(
                Palette::contrast($theme->colors()['accent'], '#000000'),
                Palette::contrast($this->tokens($theme, '#1F1F1F')['photo-accent'], '#000000'),
                $theme->slug,
            );
        }
    }

    /** @param  array<string, string>  $colors */
    private function assertPaletteIsReadable(array $colors, string $label): void
    {
        foreach (self::PAIRS as $foreground => $backgrounds) {
            foreach ($backgrounds as $background) {
                $contrast = Palette::contrast($colors[$foreground], $colors[$background]);

                $this->assertGreaterThanOrEqual(
                    Palette::READABLE,
                    $contrast,
                    sprintf('%s: %s di atas %s hanya %.2f:1', $label, $foreground, $background, $contrast),
                );
            }
        }
    }

    /** @return array<string, string> */
    private function tokens(ThemeManifest $theme, ?string $textColor, ?string $primaryColor = null): array
    {
        $css = ThemeTokens::css($theme, new AppearanceData($textColor, null, $primaryColor));

        preg_match_all('/--theme-([\w-]+):(#\w{6})/', $css, $matches);

        return array_combine($matches[1], $matches[2]);
    }

    /** @return list<ThemeManifest> Themes painted from the config */
    private function themes(): array
    {
        $themes = array_map(ThemeManifest::for(...), array_keys(config('wedding-themes')));

        return array_values(array_filter($themes, fn (ThemeManifest $theme) => $theme->colors() !== []));
    }
}
