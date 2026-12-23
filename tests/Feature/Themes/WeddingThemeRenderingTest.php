<?php

namespace Tests\Feature\Themes;

use App\Domain\Invitations\Definitions\WeddingTypeDefinition;
use App\Models\Invitation;
use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Extends the framework TestCase directly because tests/TestCase.php is not versioned.
 */
class WeddingThemeRenderingTest extends TestCase
{
    use RefreshDatabase;

    private const MUSIC_URL = 'https://cdn.example.test/lagu.mp3';

    /** @return array<string, array{string}> */
    public static function weddingThemes(): array
    {
        $slugs = [
            '3d-adat-bugis-02', '3d-silent-haven', 'adat-bone', 'agung-bali', 'crimson-botanical',
            'floral-romance', 'generic', 'hantam-lurus', 'islamic-gold', 'javanese-heritage',
            'luxury-gold', 'modern-elegance', 'mystical-forest', 'royal-gold', 'rustic-sage',
            'sage-elegant', 'sage-garden', 'sapphire-dreams', 'special-03', 'wedding-walasuji',
            'white-blossom',
        ];

        return array_combine($slugs, array_map(fn (string $slug) => [$slug], $slugs));
    }

    #[DataProvider('weddingThemes')]
    public function test_guest_name_cannot_break_out_of_javascript(string $slug): void
    {
        $payload = "Ma'ruf'+(window.__xss=1)+'";

        $scripts = $this->javascriptIn($this->openInvitation($slug, guest: $payload));

        $this->assertStringNotContainsString("'+(window.__xss=1)+'", $scripts);
    }

    #[DataProvider('weddingThemes')]
    public function test_invitation_data_with_apostrophes_stays_escaped_in_javascript(string $slug): void
    {
        $scripts = $this->javascriptIn($this->openInvitation($slug));

        foreach (["Syafi'i", "Nur'aini", "Masjid Jami' Nurul Iman"] as $value) {
            $this->assertStringNotContainsString($value, $scripts);
        }
    }

    #[DataProvider('weddingThemes')]
    public function test_linked_music_is_played(string $slug): void
    {
        $this->openInvitation($slug)->assertSee(self::MUSIC_URL, false);
    }

    #[DataProvider('weddingThemes')]
    public function test_uploaded_music_file_gets_a_media_url(string $slug): void
    {
        $this->openInvitation($slug, ['background_music' => 'music/lagu.mp3'])
            ->assertSee(img_url('music/lagu.mp3'), false);
    }

    #[DataProvider('weddingThemes')]
    public function test_builder_default_color_does_not_replace_the_theme_palette(string $slug): void
    {
        $html = $this->openInvitation($slug)->getContent();

        $this->assertStringNotContainsStringIgnoringCase(WeddingTypeDefinition::DEFAULT_PRIMARY_COLOR, $html);
    }

    #[DataProvider('weddingThemes')]
    public function test_colors_and_fonts_cannot_break_out_of_the_stylesheet(string $slug): void
    {
        $payload = 'red;}</style><script>window.__xss=1</script>';

        $this->openInvitation($slug, [
            'custom_colors' => ['primary' => $payload],
            'custom_fonts' => ['heading' => $payload, 'body' => $payload],
        ])->assertDontSee('<script>window.__xss=1</script>', false);
    }

    public function test_color_picked_by_the_customer_is_kept(): void
    {
        $this->openInvitation('wedding-walasuji', ['custom_colors' => ['primary' => '#123456']])
            ->assertSee('--theme-primary:#123456', false);
    }

    /** @param  array<string, mixed>  $attributes */
    private function openInvitation(string $slug, array $attributes = [], string $guest = 'Budi'): TestResponse
    {
        $theme = Theme::factory()->create([
            'slug' => $slug,
            'view_file' => 'themes.'.$slug,
            'primary_color' => '#5B0B14',
        ]);

        $invitation = Invitation::factory()->for($theme)->create([
            'groom_name' => "Syafi'i Ramadhan",
            'groom_nickname' => "Syafi'i",
            'bride_name' => "Nur'aini Lestari",
            'bride_nickname' => "Nur'aini",
            'akad_venue' => "Masjid Jami' Nurul Iman",
            'background_music' => self::MUSIC_URL,
            'custom_colors' => ['primary' => WeddingTypeDefinition::DEFAULT_PRIMARY_COLOR],
            ...$attributes,
        ]);

        return $this->get('/i/'.$invitation->slug.'?'.http_build_query(['kpd' => $guest]))->assertOk();
    }

    /**
     * Everything the browser would evaluate: Alpine/event attributes (entity-decoded) and inline scripts.
     */
    private function javascriptIn(TestResponse $response): string
    {
        $html = $response->getContent();

        preg_match_all('/<script\b(?![^>]*ld\+json)[^>]*>(.*?)<\/script>/s', $html, $scripts);
        preg_match_all('/\s(?:x-[\w:.-]+|@[\w:.-]+|:[\w.-]+|on\w+)="([^"]*)"/', $html, $attributes);

        return implode("\n", [
            ...$scripts[1],
            ...array_map(fn (string $code) => html_entity_decode($code, ENT_QUOTES | ENT_HTML5), $attributes[1]),
        ]);
    }
}
