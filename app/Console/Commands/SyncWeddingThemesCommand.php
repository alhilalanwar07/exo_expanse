<?php

namespace App\Console\Commands;

use App\Domain\Invitations\Wedding\ThemeManifest;
use App\Models\Theme;
use Illuminate\Console\Command;

/**
 * Shows the current design of the wedding themes in the catalog. It only updates themes
 * that exist: whether a theme is offered, and under what name, stays up to the admin.
 */
class SyncWeddingThemesCommand extends Command
{
    protected $signature = 'themes:sync-wedding
        {--dry-run : Hanya menampilkan tema yang akan diperbarui, tanpa mengubah data}';

    protected $description = 'Perbarui gambar katalog tema pernikahan sesuai desain terbarunya.';

    public function handle(): int
    {
        $updated = 0;

        foreach (Theme::whereIn('slug', array_keys(config('wedding-themes')))->orderBy('name')->get() as $theme) {
            $thumbnail = ThemeManifest::for($theme->slug)->thumbnailUrl();

            if ($thumbnail === null || $thumbnail === $theme->thumbnail_url) {
                continue;
            }

            $this->line("{$theme->name}: {$thumbnail}");
            $updated++;

            if (! $this->option('dry-run')) {
                $theme->update(['thumbnail_url' => $thumbnail]);
            }
        }

        $this->info(($this->option('dry-run') ? 'Akan diperbarui: ' : 'Diperbarui: ').$updated.' tema.');

        return self::SUCCESS;
    }
}
