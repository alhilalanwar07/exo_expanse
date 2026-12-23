<?php

namespace Tests\Feature\Themes;

use App\Models\Theme;
use App\Services\ThemeGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\DataProvider;

class ThemeGeneratorTest extends TestCase
{
    use RefreshDatabase;

    private const VIEWS = '/resources/views/livewire/themes';

    private const CLASSES = '/app/Livewire/Themes';

    private string $copy;

    protected function setUp(): void
    {
        parent::setUp();

        // The generator writes into the app itself, so it gets a copy to work on
        $source = base_path();
        $this->copy = sys_get_temp_dir().'/theme-generator-'.uniqid();

        foreach ([self::VIEWS, self::CLASSES] as $directory) {
            File::copyDirectory($source.$directory, $this->copy.$directory);
        }

        $this->app->setBasePath($this->copy);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->copy);

        parent::tearDown();
    }

    /** @return array<string, array{string}> */
    public static function themesThatShipWithTheApp(): array
    {
        $views = glob(dirname(__DIR__, 3).self::VIEWS.'/*.blade.php');
        $slugs = array_map(fn (string $view) => basename($view, '.blade.php'), $views);

        return array_combine($slugs, array_map(fn (string $slug) => [$slug], $slugs));
    }

    #[DataProvider('themesThatShipWithTheApp')]
    public function test_saving_a_theme_that_ships_with_the_app_keeps_its_design(string $slug): void
    {
        $before = $this->files();

        $this->assertFalse((new ThemeGeneratorService)->generate($this->theme($slug, 'themes.semula')));

        $this->assertSame($before, $this->files());
        $this->assertSame('themes.semula', Theme::sole()->view_file);
    }

    public function test_a_theme_made_by_an_admin_gets_files_that_follow_its_settings(): void
    {
        $theme = $this->theme('tema-admin', 'themes.generic');
        $view = $this->copy.self::VIEWS.'/tema-admin.blade.php';

        $this->assertTrue((new ThemeGeneratorService)->generate($theme));
        $this->assertFileExists($this->copy.self::CLASSES.'/TemaAdmin.php');
        $this->assertSame('themes.tema-admin', $theme->refresh()->view_file);

        $theme->update(['accent_color' => '#123456']);
        $this->assertTrue((new ThemeGeneratorService)->generate($theme));
        $this->assertStringContainsString('#123456', File::get($view));
    }

    private function theme(string $slug, string $viewFile): Theme
    {
        return Theme::forceCreate(['name' => $slug, 'slug' => $slug, 'view_file' => $viewFile, 'is_active' => true]);
    }

    /** @return array<string, string> checksum per file */
    private function files(): array
    {
        return collect(File::allFiles($this->copy))
            ->mapWithKeys(fn ($file) => [$file->getRelativePathname() => md5_file($file->getPathname())])
            ->all();
    }
}
