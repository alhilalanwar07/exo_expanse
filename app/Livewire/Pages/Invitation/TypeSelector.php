<?php

namespace App\Livewire\Pages\Invitation;

use App\Enums\InvitationType;
use App\Models\Theme;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Pilih Jenis Undangan — ExoInvite')]
class TypeSelector extends Component
{
    public function select(string $type)
    {
        $invitationType = InvitationType::tryFrom($type);

        if (! $invitationType || ! $invitationType->isAvailable()) {
            session()->flash('error', 'Mohon maaf, tipe undangan ini belum tersedia. Coming soon!');

            return;
        }

        return $this->redirect(route('invitations.create', ['type' => $type]), navigate: false);
    }

    public function render()
    {
        $grouped = InvitationType::grouped();
        $activeThemes = Theme::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'invitation_type', 'thumbnail_url', 'primary_color', 'background_color']);

        $themeCounts = [];
        $sampleThemes = [];

        foreach ($grouped['available'] as $type) {
            $matching = $activeThemes->filter(fn (Theme $theme) => $theme->invitationType() === $type)->values();
            $themeCounts[$type->value] = $matching->count();
            $sampleThemes[$type->value] = $matching->first();
        }

        return view('livewire.pages.invitation.type-selector', [
            'availableTypes' => $grouped['available'],
            'comingSoonTypes' => $grouped['coming_soon'],
            'themeCounts' => $themeCounts,
            'sampleThemes' => $sampleThemes,
        ]);
    }
}
