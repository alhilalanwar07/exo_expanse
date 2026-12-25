<?php

namespace Tests\Feature\Themes;

use App\Domain\Invitations\ThemeTemplates;
use App\Livewire\Admin\ThemeBuilder;
use App\Livewire\Admin\ThemePreview;
use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

class ThemeBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_saving_a_theme_only_writes_to_the_database(): void
    {
        $before = $this->files();

        $this->newTheme()->set('accent_color', '#123456')->call('save')->assertHasNoErrors();

        $theme = Theme::sole();
        $this->assertSame($before, $this->files());
        $this->assertSame('#123456', $theme->accent_color);
        $this->assertSame(ThemeTemplates::CUSTOM, $theme->view_file);
        $this->assertSame('cover', $theme->sections_config['sections'][0]['id']);
        $this->assertSame([], $theme->sections_config['frame']);
    }

    public function test_switched_off_sections_and_words_are_saved(): void
    {
        $this->newTheme()
            ->set('sectionsConfig.gift.enabled', false)
            ->set('sectionsConfig.cover.config.button_text', 'Lihat undangan')
            ->call('save')
            ->assertHasNoErrors();

        $sections = array_column(Theme::sole()->sections_config['sections'], null, 'id');
        $this->assertFalse($sections['gift']['enabled']);
        $this->assertTrue($sections['rsvp']['enabled']);
        $this->assertSame('Lihat undangan', $sections['cover']['config']['button_text']);
    }

    public function test_a_theme_that_ships_with_the_app_keeps_its_settings(): void
    {
        $theme = $this->theme([
            'slug' => 'royal-gold', 'view_file' => 'themes.royal-gold',
            'primary_color' => 'rgba(1, 2, 3, 0.5)', 'sections_config' => ['nav' => ['bg_color' => '#000000']],
        ]);

        Livewire::test(ThemeBuilder::class, ['id' => $theme->id])
            ->assertDontSee('Preset Warna')
            ->set('name', 'Emas Kerajaan Baru')
            ->call('save')
            ->assertHasNoErrors();

        $theme->refresh();
        $this->assertSame('Emas Kerajaan Baru', $theme->name);
        $this->assertSame('themes.royal-gold', $theme->view_file);
        $this->assertSame('rgba(1, 2, 3, 0.5)', $theme->primary_color);
        $this->assertSame(['nav' => ['bg_color' => '#000000']], $theme->sections_config);
    }

    public function test_settings_it_does_not_show_are_kept(): void
    {
        $theme = $this->theme(['sections_config' => ['sections' => [], 'nav' => ['bg_color' => '#000000']]]);

        Livewire::test(ThemeBuilder::class, ['id' => $theme->id])->call('save')->assertHasNoErrors();

        $this->assertSame(['bg_color' => '#000000'], $theme->refresh()->sections_config['nav']);
    }

    public function test_it_only_offers_designs_for_the_type_of_event(): void
    {
        $builder = $this->newTheme()->set('invitation_type', 'aqiqah')->assertSet('view_file', 'themes.aqiqah-serenity');
        $this->assertSame(['themes.aqiqah-serenity'], array_keys($builder->instance()->templates()));

        $builder->set('view_file', ThemeTemplates::CUSTOM)->call('save')->assertHasErrors('view_file');
        $this->assertSame(0, Theme::count());
    }

    public function test_a_color_has_to_be_a_color(): void
    {
        $this->newTheme()->set('primary_color', 'merah')->call('save')->assertHasErrors('primary_color');
    }

    public function test_an_exported_theme_can_be_imported(): void
    {
        $json = $this->newTheme()
            ->set('heading_size', 34)
            ->set('sectionsConfig.gift.enabled', false)
            ->instance()->exportJson();

        Livewire::test(ThemeBuilder::class)
            ->set('importJson', $json)
            ->call('importFromJson')
            ->assertHasNoErrors()
            ->assertSet('name', 'Tema admin')
            ->assertSet('heading_size', 34)
            ->assertSet('sectionsConfig.gift.enabled', false);
    }

    public function test_an_import_with_the_wrong_shape_is_refused_or_ignored(): void
    {
        Livewire::test(ThemeBuilder::class)
            ->set('importJson', '5')->call('importFromJson')->assertHasErrors('importJson')
            ->set('importJson', '{"name": ["x"], "heading_size": "besar", "view_file": "themes.tidak-ada"}')
            ->call('importFromJson')
            ->assertSet('name', '')
            ->assertSet('heading_size', 0)
            ->assertSet('view_file', ThemeTemplates::CUSTOM)
            ->call('save')
            ->assertHasErrors(['name', 'heading_size']);
    }

    public function test_a_picture_of_the_frame_is_deleted_once_no_theme_shows_it(): void
    {
        $disk = Storage::fake('public');
        $builder = $this->newTheme()
            ->set('frameUploads.tl', UploadedFile::fake()->image('kiri.png', 40, 40))
            ->assertHasNoErrors()
            ->call('save');
        $theme = Theme::sole();
        $path = $theme->sections_config['frame']['tl'];
        $file = str_replace('/storage/', '', $path);
        $copy = $theme->duplicate();

        $disk->assertExists($file);

        // Until the theme is saved, invitations still show the picture
        $builder->call('removeFrame', 'tl');
        $disk->assertExists($file);

        // The copy of the theme shows it as well
        $builder->call('save');
        $this->assertSame([], $theme->refresh()->sections_config['frame']);
        $disk->assertExists($file);

        Livewire::test(ThemeBuilder::class, ['id' => $copy->id])->call('removeFrame', 'tl')->call('save');
        $disk->assertMissing($file);
    }

    public function test_the_preview_shows_the_form_before_it_is_saved(): void
    {
        $this->newTheme()->set('background_color', '#102030')->call('refreshPreview')->assertDispatched('preview-updated');

        $this->assertSame(0, Theme::count());
        Livewire::test(ThemePreview::class)
            ->assertSet('themeComponent', ThemeTemplates::CUSTOM)
            ->assertSee('--theme-bg:#102030', false);
    }

    public function test_the_preview_shows_the_chosen_design(): void
    {
        $this->newTheme()->set('invitation_type', 'aqiqah')->call('refreshPreview');

        Livewire::test(ThemePreview::class)->assertSet('themeComponent', 'themes.aqiqah-serenity');
    }

    private function newTheme(): Testable
    {
        return Livewire::test(ThemeBuilder::class)->set('name', 'Tema admin');
    }

    /** @param  array<string, mixed>  $attributes */
    private function theme(array $attributes): Theme
    {
        return Theme::create([
            'name' => 'Tema admin', 'slug' => 'tema-admin', 'view_file' => ThemeTemplates::CUSTOM, 'is_active' => true, ...$attributes,
        ]);
    }

    /** @return array<string, int> Size per file of the code that shows a theme */
    private function files(): array
    {
        return collect([resource_path('views/livewire/themes'), app_path('Livewire/Themes')])
            ->flatMap(fn (string $directory) => File::allFiles($directory))
            ->mapWithKeys(fn ($file) => [$file->getPathname() => $file->getSize()])
            ->all();
    }
}
