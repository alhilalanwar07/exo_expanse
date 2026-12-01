<?php

namespace App\Console\Commands;

use App\Domain\Invitations\StarterThemeCatalog;
use Illuminate\Console\Command;

class SyncStarterThemesCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'themes:sync-starters';

    /**
     * The console command description.
     */
    protected $description = 'Sinkronisasi idempoten tema starter non-pernikahan (Aqiqah & Khitanan) ke database.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $synced = StarterThemeCatalog::sync();

        foreach ($synced as $theme) {
            $this->info("Synced theme [{$theme->slug}] ({$theme->invitationType()->label()}) -> ID #{$theme->id}");
        }

        $this->line('Total tema starter disinkronkan: '.count($synced));

        return self::SUCCESS;
    }
}
