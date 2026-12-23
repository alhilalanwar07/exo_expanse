<?php

namespace Tests\Feature\Themes;

use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;

class SyncWeddingThemesTest extends TestCase
{
    use RefreshDatabase;

    private const THUMBNAIL = '/themes/royal-gold/assets/thumbnail.webp';

    public function test_the_catalog_gets_the_picture_of_the_current_design(): void
    {
        $theme = $this->theme('royal-gold', ['is_active' => false]);
        $other = $this->theme('aqiqah-serenity');

        $this->artisan('themes:sync-wedding')->expectsOutputToContain('Diperbarui: 1 tema.')->assertSuccessful();

        $this->assertSame(self::THUMBNAIL, $theme->refresh()->thumbnail_url);
        $this->assertFalse($theme->is_active);
        $this->assertSame('/lama.jpg', $other->refresh()->thumbnail_url);
        $this->artisan('themes:sync-wedding')->expectsOutputToContain('Diperbarui: 0 tema.');
    }

    public function test_a_dry_run_and_themes_without_a_new_design_change_nothing(): void
    {
        $released = $this->theme('royal-gold');
        $unchanged = $this->theme('3d-silent-haven');

        $this->artisan('themes:sync-wedding --dry-run')->expectsOutputToContain('Akan diperbarui: 1 tema.');
        $this->assertSame('/lama.jpg', $released->refresh()->thumbnail_url);

        $this->artisan('themes:sync-wedding');
        $this->assertSame('/lama.jpg', $unchanged->refresh()->thumbnail_url);
        $this->assertDatabaseCount('themes', 2);
    }

    /** @param  array<string, mixed>  $attributes */
    private function theme(string $slug, array $attributes = []): Theme
    {
        return Theme::factory()->create([
            'slug' => $slug, 'view_file' => "themes.{$slug}", 'thumbnail_url' => '/lama.jpg', ...$attributes,
        ]);
    }
}
