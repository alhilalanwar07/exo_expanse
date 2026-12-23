<?php

namespace App\Console\Commands;

use App\Domain\Invitations\Wedding\WeddingThemeCatalog;
use Illuminate\Console\Command;

class SyncWeddingThemesCommand extends Command
{
    protected $signature = 'themes:sync-wedding
        {--dry-run : Hanya menampilkan tema yang akan diperbarui, tanpa mengubah data}';

    protected $description = 'Perbarui gambar katalog tema pernikahan sesuai desain terbarunya.';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        $themes = $dryRun ? WeddingThemeCatalog::outdated() : WeddingThemeCatalog::sync();

        foreach ($themes as $theme) {
            $this->line("{$theme->name}: ".WeddingThemeCatalog::picture($theme));
        }

        $this->info(($dryRun ? 'Akan diperbarui: ' : 'Diperbarui: ').$themes->count().' tema.');

        return self::SUCCESS;
    }
}
