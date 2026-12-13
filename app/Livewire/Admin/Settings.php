<?php

namespace App\Livewire\Admin;

use App\Services\SafeDatabaseMigrationService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class Settings extends Component
{
    #[Url(history: true)]
    public string $tab = 'general';

    public string $appName = 'ExoInvite';

    public string $supportEmail = 'support@exoinvite.com';

    public bool $enableRegistration = true;

    public bool $maintenanceMode = false;

    public function mount(): void
    {
        if (! in_array($this->tab, ['general', 'database'], true)) {
            $this->tab = 'general';
        }
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['general', 'database'], true)) {
            $this->tab = $tab;
        }
    }

    public function saveSettings(): void
    {
        $this->validate([
            'appName' => 'required|min:3',
            'supportEmail' => 'required|email',
        ]);

        $this->dispatch('toast', message: 'Pengaturan berhasil diperbarui!', type: 'success');
    }

    public function render(SafeDatabaseMigrationService $migrationService)
    {
        return view('livewire.admin.settings', [
            'migrationStatus' => $migrationService->getStatus(),
        ]);
    }
}
