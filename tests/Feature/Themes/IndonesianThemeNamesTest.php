<?php

namespace Tests\Feature\Themes;

use App\Domain\Invitations\StarterThemeCatalog;
use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;

class IndonesianThemeNamesTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_the_display_name_changes(): void
    {
        $theme = $this->theme('royal-gold', 'Royal Gold');

        $this->migration()->up();

        $theme->refresh();
        $this->assertSame('Emas Kerajaan', $theme->name);
        $this->assertSame('royal-gold', $theme->slug);
        $this->assertSame('themes.royal-gold', $theme->view_file);
    }

    public function test_theme_with_an_edited_slug_is_found_by_its_view(): void
    {
        $theme = $this->theme('emas-lama', 'Royal Gold', view: 'royal-gold');

        $this->migration()->up();

        $this->assertSame('Emas Kerajaan', $theme->refresh()->name);
    }

    public function test_copies_and_unknown_themes_keep_their_name(): void
    {
        $original = $this->theme('royal-gold', 'Royal Gold');
        $copy = $this->theme('royal-gold-copy-1', 'Tema Khusus Pelanggan', view: 'royal-gold');
        $local = $this->theme('adat-bone', 'Adat Bone');

        $this->migration()->up();

        $this->assertSame('Emas Kerajaan', $original->refresh()->name);
        $this->assertSame('Tema Khusus Pelanggan', $copy->refresh()->name);
        $this->assertSame('Adat Bone', $local->refresh()->name);
    }

    public function test_rollback_restores_the_previous_name(): void
    {
        $theme = $this->theme('sage-elegant', 'Sage Elegant');

        $this->migration()->up();
        $this->assertSame('Lembayung Anggun', $theme->refresh()->name);

        $this->migration()->down();
        $this->assertSame('Sage Elegant', $theme->refresh()->name);
    }

    public function test_starter_sync_does_not_bring_back_the_old_names(): void
    {
        StarterThemeCatalog::sync();
        $names = Theme::orderBy('id')->pluck('name', 'slug')->all();

        $this->migration()->up();

        $this->assertSame($names, Theme::orderBy('id')->pluck('name', 'slug')->all());
    }

    private function theme(string $slug, string $name, ?string $view = null): Theme
    {
        return Theme::factory()->create([
            'slug' => $slug,
            'name' => $name,
            'view_file' => 'themes.'.($view ?? $slug),
        ]);
    }

    private function migration(): object
    {
        return require database_path('migrations/2026_12_23_000001_rename_themes_to_indonesian.php');
    }
}
