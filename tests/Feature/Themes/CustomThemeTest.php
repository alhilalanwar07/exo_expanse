<?php

namespace Tests\Feature\Themes;

use App\Domain\Invitations\ThemeTemplates;
use App\Domain\Invitations\Wedding\CustomTheme;
use App\Domain\Invitations\Wedding\Support\Palette;
use App\Domain\Invitations\Wedding\ThemeSections;
use App\Livewire\Admin\ThemeBuilder;
use App\Models\Invitation;
use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * A theme made in the Theme Builder is drawn from its row in the database.
 */
class CustomThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_setting_reaches_the_invitation(): void
    {
        $page = $this->page([
            'background_color' => '#102030',
            'heading_font' => 'Cinzel',
            'container_max_width' => 520,
            'heading_size' => 34,
            'border_radius' => '4px',
            'overlay_opacity' => 35,
            'button_style' => 'pill',
            'custom_css' => '.wt-title { letter-spacing: 0.1em; }',
            'sections_config' => ['sections' => [
                ['id' => 'cover', 'enabled' => true, 'config' => ['title_text' => 'Pernikahan', 'button_text' => 'Lihat undangan']],
                ['id' => 'quote', 'enabled' => true, 'config' => ['quote_title' => 'Kahlil Gibran', 'quote_text' => 'Bernyanyi dan menarilah bersama.']],
            ]],
        ]);

        foreach ([
            '--theme-bg:#102030',
            e("--theme-font-heading:'Cinzel', serif"),
            'family=Cinzel:wght@400;500;600;700&amp;family=Inter',
            '--theme-column:520px',
            '--theme-heading-size:34px',
            '--theme-radius:4px',
            '--theme-cover-shade:35%',
            '--theme-button-radius:999px',
            '.wt-title { letter-spacing: 0.1em; }',
            'Pernikahan',
            'Lihat undangan',
            'Kahlil Gibran',
            'Bernyanyi dan menarilah bersama.',
        ] as $expected) {
            $page->assertSee($expected, false);
        }
    }

    public function test_a_theme_without_settings_gets_the_defaults(): void
    {
        $this->page(['background_color' => null, 'heading_font' => null, 'sections_config' => null])
            ->assertSee('--theme-bg:'.CustomTheme::DEFAULTS['background_color'], false)
            ->assertSee("--theme-font-heading:'".CustomTheme::DEFAULTS['heading_font']."', serif")
            ->assertSee('Buka Undangan');
    }

    public function test_settings_cannot_break_out_of_the_stylesheet(): void
    {
        $this->page([
            'background_color' => 'red;}</style><script>alert(1)</script>',
            'heading_font' => "Inter'</style><script>alert(2)</script>",
            'border_radius' => '1px</style><script>alert(3)</script>',
            'custom_css' => '.wt { color: red } </style><img src=x onerror=alert(4)>',
        ])
            ->assertSee('--theme-bg:'.CustomTheme::DEFAULTS['background_color'], false)
            ->assertSee('--theme-radius:'.CustomTheme::DEFAULTS['border_radius'], false)
            ->assertDontSee('<script>alert(', false)
            ->assertDontSee('</style><img', false);
    }

    public function test_a_section_that_is_switched_off_is_left_out_everywhere(): void
    {
        $sections = collect(['quote', 'countdown', 'gallery', 'lovestory', 'gift', 'rsvp'])
            ->map(fn (string $id) => ['id' => $id, 'enabled' => false])
            ->all();
        $content = $this->page(['sections_config' => ['sections' => $sections]])->getContent();

        foreach (['quote', 'countdown', 'gallery', 'story', 'gift', 'rsvp'] as $section) {
            $this->assertStringNotContainsString('id="'.$section.'"', $content);
            $this->assertStringNotContainsString("goTo('{$section}')", $content);
        }

        $this->assertStringContainsString("goTo('couple')", $content);
    }

    public function test_the_parts_every_invitation_needs_cannot_be_switched_off(): void
    {
        $sections = ThemeSections::merge([['id' => 'couple', 'enabled' => false], ['id' => 'events', 'enabled' => false]]);

        $this->assertTrue($sections['couple']['enabled']);
        $this->assertSame([], ThemeSections::hidden($sections));
    }

    public function test_sections_keep_the_order_of_the_page(): void
    {
        $sections = ThemeSections::merge([
            ['id' => 'maps', 'enabled' => true, 'order' => 0],
            ['id' => 'closing', 'enabled' => true, 'order' => 1],
            ['id' => 'cover', 'enabled' => true, 'order' => 2],
        ]);

        $this->assertSame('cover', array_key_first($sections));
        $this->assertSame('closing', array_key_last($sections));
        $this->assertArrayNotHasKey('maps', $sections);
    }

    /** @return iterable<string, array{array<string, string>}> */
    public static function palettes(): iterable
    {
        foreach ((new ThemeBuilder)->colorPresets() as $name => $preset) {
            yield $name => [$preset];
        }

        $same = array_fill_keys(['primary', 'secondary', 'accent', 'text', 'heading', 'background'], '#808080');

        yield 'one gray for everything' => [$same];
        yield 'white on white' => [array_fill_keys(array_keys($same), '#FFFFFF')];
        yield 'black on black' => [array_fill_keys(array_keys($same), '#000000')];
        yield 'yellow on white' => [[...array_fill_keys(array_keys($same), '#FFEE00'), 'background' => '#FFFFFF']];
    }

    /** @param  array<string, string>  $chosen */
    #[DataProvider('palettes')]
    public function test_words_are_readable_in_any_palette(array $chosen): void
    {
        $settings = collect($chosen)->mapWithKeys(fn (string $color, string $role) => [$role.'_color' => $color])->all();
        $colors = CustomTheme::manifest($settings)->colors();

        $pairs = [
            ['text', 'bg'], ['heading', 'bg'], ['muted', 'bg'], ['primary', 'bg'],
            ['text', 'surface'], ['heading', 'surface'], ['muted', 'surface'], ['primary', 'surface'],
            ['on-primary', 'primary'], ['on-deep', 'deep'], ['deep-accent', 'deep'],
        ];

        foreach ($pairs as [$ink, $paper]) {
            $this->assertTrue(
                Palette::isReadable($colors[$ink], $colors[$paper]),
                "{$ink} {$colors[$ink]} on {$paper} {$colors[$paper]}",
            );
        }
    }

    public function test_pictures_of_the_frame_replace_the_ornament(): void
    {
        Storage::fake('public')->put('themes/frames/kiri.webp', 'gambar');

        $page = $this->page(['sections_config' => ['frame' => [
            'tl' => '/storage/themes/frames/kiri.webp',
            'tr' => '/storage/themes/frames/hilang.webp',
        ]]]);

        $page->assertSee(img_url('themes/frames/kiri.webp'), false)
            ->assertDontSee(img_url('themes/frames/hilang.webp'), false)
            ->assertDontSee('--theme-ornament-corner', false);
    }

    public function test_a_demo_keeps_the_settings_after_an_action(): void
    {
        $demo = (new Invitation)->typeDefinition()->buildDemoInvitation($this->theme(['background_color' => '#102030']));

        Livewire::test(ThemeTemplates::CUSTOM, ['invitation' => $demo])
            ->assertSee('--theme-bg:#102030', false)
            ->set('rsvpName', 'Rina')
            ->assertSee('--theme-bg:#102030', false);
    }

    /** @return array<string, array{string, string, string}> */
    public static function components(): array
    {
        return [
            'a theme that ships with the app' => ['themes.royal-gold', 'wedding', 'themes.royal-gold'],
            'its name before it was renamed' => ['themes.silent-haven', 'wedding', 'themes.3d-silent-haven'],
            'a component an older Theme Builder wrote' => ['themes.buatan-lama', 'wedding', 'themes.generic'],
            'another type of event' => ['themes.aqiqah-serenity', 'aqiqah', 'themes.aqiqah-serenity'],
            'a wedding design for another type of event' => ['themes.generic', 'aqiqah', 'themes.aqiqah-serenity'],
        ];
    }

    #[DataProvider('components')]
    public function test_a_theme_is_shown_by_a_component_that_exists(string $viewFile, string $type, string $component): void
    {
        $this->assertSame($component, $this->theme(['view_file' => $viewFile, 'invitation_type' => $type])->component());
    }

    /** @param  array<string, mixed>  $settings */
    private function page(array $settings): TestResponse
    {
        return $this->get('/i/'.$this->invitation($this->theme($settings))->slug)->assertOk();
    }

    /** @param  array<string, mixed>  $settings */
    private function theme(array $settings): Theme
    {
        return Theme::create([
            'name' => 'Tema admin', 'slug' => 'tema-admin', 'view_file' => ThemeTemplates::CUSTOM,
            'body_font' => 'Inter', 'is_active' => true, ...$settings,
        ]);
    }

    private function invitation(?Theme $theme): Invitation
    {
        return Invitation::factory()->create(['theme_id' => $theme?->id]);
    }
}
