<?php

namespace Tests\Feature\Themes;

use App\Livewire\Admin\ThemeManagement;
use App\Models\Theme;
use App\Services\ImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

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

    public function test_an_admin_updates_the_pictures_from_the_theme_page(): void
    {
        $theme = $this->theme('royal-gold');

        Livewire::test(ThemeManagement::class)
            ->call('syncWeddingPictures')
            ->assertDispatched('toast', message: 'Gambar 1 tema pernikahan diperbarui.')
            ->call('syncWeddingPictures')
            ->assertDispatched('toast', message: 'Semua gambar tema pernikahan sudah yang terbaru.');

        $this->assertSame(self::THUMBNAIL, $theme->refresh()->thumbnail_url);
    }

    public function test_a_lost_upload_gives_way_to_the_picture_that_ships_with_the_theme(): void
    {
        $upload = Storage::fake('public');
        $upload->put('themes/ada.webp', 'gambar');

        $this->assertSame(asset(self::THUMBNAIL), $this->theme('royal-gold', ['thumbnail_url' => '/storage/themes/hilang.webp'])->protected_thumbnail);
        $this->assertSame(img_url('themes/ada.webp'), $this->theme('adat-bone', ['thumbnail_url' => '/storage/themes/ada.webp'])->protected_thumbnail);
        $this->assertNull($this->theme('tema-buatan-admin', ['thumbnail_url' => '/storage/themes/hilang.webp'])->protected_thumbnail);
    }

    public function test_a_shared_link_shows_the_theme_when_the_cover_photo_is_gone(): void
    {
        Storage::fake('public');

        $preview = app(ImageService::class)->resolveOgImageMetadata('covers/hilang.jpg', self::THUMBNAIL);

        $this->assertSame(['image/jpeg', 600, 900], [$preview['type'], $preview['width'], $preview['height']]);
        $this->get($preview['url'])->assertOk()->assertHeader('Content-Type', 'image/jpeg');
    }

    /** @param  array<string, mixed>  $attributes */
    private function theme(string $slug, array $attributes = []): Theme
    {
        return Theme::factory()->create([
            'slug' => $slug, 'view_file' => "themes.{$slug}", 'thumbnail_url' => '/lama.jpg', ...$attributes,
        ]);
    }
}
