<?php

namespace App\Livewire\Pages;

use App\Enums\InvitationType;
use App\Models\Invitation;
use App\Models\Theme;
use App\Services\GuestImportService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard — ExoInvite')]
class Dashboard extends Component
{
    // Filtering & search
    #[Url(as: 'jenis', except: 'all')]
    public string $typeFilter = 'all';

    public string $search = '';

    // Delete modal
    public bool $confirmingInvitationDeletion = false;

    public ?int $invitationIdToDelete = null;

    public string $invitationTitleToDelete = '';

    // Share modal
    public bool $showingShareModal = false;

    public string $shareInvitationTitle = '';

    public string $shareInvitationSlug = '';

    public string $shareRecipientName = '';

    // Theme modal
    public bool $showingThemeModal = false;

    public ?int $invitationIdToChangeTheme = null;

    public string $invitationTitleToChangeTheme = '';

    public ?int $selectedThemeId = null;

    public string $themeModalInvitationType = 'wedding';

    public function setTypeFilter(string $type): void
    {
        if ($type === 'all' || InvitationType::tryFrom($type)?->isAvailable()) {
            $this->typeFilter = $type;
        }
    }

    public function resetFilters(): void
    {
        $this->typeFilter = 'all';
        $this->search = '';
    }

    public function confirmDeletion(int $id, string $title): void
    {
        $this->invitationIdToDelete = $id;
        $this->invitationTitleToDelete = $title;
        $this->confirmingInvitationDeletion = true;
    }

    public function cancelDeletion(): void
    {
        $this->confirmingInvitationDeletion = false;
        $this->invitationIdToDelete = null;
    }

    public function deleteInvitation(): void
    {
        if ($this->invitationIdToDelete) {
            $invitation = Invitation::where('user_id', Auth::id())->findOrFail($this->invitationIdToDelete);
            $invitation->delete();

            $this->dispatch('toast', message: 'Undangan berhasil dihapus.', type: 'success');
        }

        $this->confirmingInvitationDeletion = false;
        $this->invitationIdToDelete = null;
    }

    public function openShareModal(string $title, string $slug): void
    {
        $this->shareInvitationTitle = $title;
        $this->shareInvitationSlug = $slug;
        $this->shareRecipientName = '';
        $this->showingShareModal = true;
    }

    public function closeShareModal(): void
    {
        $this->showingShareModal = false;
        $this->shareRecipientName = '';
    }

    public function getShareUrl(): string
    {
        $baseUrl = route('invitation.show', $this->shareInvitationSlug);

        if (! empty($this->shareRecipientName)) {
            return $baseUrl.'?kpd='.urlencode($this->shareRecipientName);
        }

        return $baseUrl;
    }

    public function getShareMessage(): string
    {
        $ctx = $this->resolveShareContext();

        return $ctx ? $ctx['service']->generateShareMessage($ctx['invitation'], $ctx['url'], $ctx['recipient']) : '';
    }

    public function getInstagramShareMessage(): string
    {
        $ctx = $this->resolveShareContext();

        return $ctx ? $ctx['service']->generateInstagramShareMessage($ctx['invitation'], $ctx['url'], $ctx['recipient']) : '';
    }

    public function getInstagramTextOnlyMessage(): string
    {
        $ctx = $this->resolveShareContext();

        return $ctx ? $ctx['service']->generateInstagramTextOnlyMessage($ctx['invitation'], $ctx['recipient']) : '';
    }

    public function getWhatsAppUrl(): string
    {
        $ctx = $this->resolveShareContext();

        return $ctx ? $ctx['service']->generateWhatsAppUrl($ctx['invitation'], $ctx['url'], $ctx['recipient']) : '#';
    }

    /**
     * Resolve shared invitation, URL, recipient fallback, and import service for share actions.
     */
    private function resolveShareContext(): ?array
    {
        $invitation = Invitation::where('slug', $this->shareInvitationSlug)->first();
        if (! $invitation) {
            return null;
        }

        return [
            'invitation' => $invitation,
            'url' => route('invitation.show', $this->shareInvitationSlug),
            'recipient' => empty($this->shareRecipientName) ? '[Nama Tamu]' : $this->shareRecipientName,
            'service' => app(GuestImportService::class),
        ];
    }

    public function openThemeModal(int $id, string $title, ?int $currentThemeId): void
    {
        $invitation = Invitation::where('user_id', Auth::id())->find($id);

        $this->invitationIdToChangeTheme = $id;
        $this->invitationTitleToChangeTheme = $title;
        $this->selectedThemeId = $currentThemeId;
        $this->themeModalInvitationType = $invitation?->invitationType()->value ?? 'wedding';
        $this->showingThemeModal = true;
    }

    public function closeThemeModal(): void
    {
        $this->showingThemeModal = false;
        $this->invitationIdToChangeTheme = null;
    }

    public function updateTheme(): void
    {
        if ($this->invitationIdToChangeTheme && $this->selectedThemeId) {
            $invitation = Invitation::where('user_id', Auth::id())->findOrFail($this->invitationIdToChangeTheme);
            $theme = Theme::where('is_active', true)->find($this->selectedThemeId);

            if (! $theme || $theme->invitationType() !== $invitation->invitationType()) {
                $this->dispatch('toast', message: 'Tema tidak sesuai dengan jenis undangan ini.', type: 'error');

                return;
            }

            $invitation->update(['theme_id' => $theme->id]);

            $this->dispatch('toast', message: 'Tema berhasil diubah.', type: 'success');
            $this->closeThemeModal();
        }
    }

    public function render()
    {
        $availableTypes = InvitationType::available();

        $allInvitations = Invitation::where('user_id', Auth::id())
            ->with('theme')
            ->withCount(['wishes'])
            ->withCount([
                'guests as guests_count',
                'guests as guests_confirmed_count' => function ($query) {
                    $query->where('status', 'confirmed');
                },
                'guests as guests_declined_count' => function ($query) {
                    $query->where('status', 'declined');
                },
            ])
            ->latest()
            ->get();

        $typeCounts = ['all' => $allInvitations->count()];
        foreach ($availableTypes as $type) {
            $typeCounts[$type->value] = 0;
        }
        foreach ($allInvitations as $inv) {
            $key = $inv->invitationType()->value;
            $typeCounts[$key] = ($typeCounts[$key] ?? 0) + 1;
        }

        $searchTerm = mb_strtolower(trim($this->search));
        $filteredInvitations = $allInvitations->filter(function (Invitation $inv) use ($searchTerm): bool {
            if ($this->typeFilter !== 'all' && $inv->invitationType()->value !== $this->typeFilter) {
                return false;
            }

            if ($searchTerm !== '') {
                $haystack = mb_strtolower(($inv->title ?? '').' '.($inv->slug ?? '').' '.($inv->theme?->name ?? ''));

                return str_contains($haystack, $searchTerm);
            }

            return true;
        })->values();

        $themeCountsByType = [];
        foreach ($availableTypes as $type) {
            $themeCountsByType[$type->value] = 0;
        }
        $themeRows = Theme::where('is_active', true)
            ->selectRaw("COALESCE(NULLIF(invitation_type, ''), 'wedding') as resolved_type, COUNT(*) as total")
            ->groupBy('resolved_type')
            ->pluck('total', 'resolved_type');
        foreach ($themeRows as $typeKey => $total) {
            $resolved = InvitationType::resolve((string) $typeKey);
            $themeCountsByType[$resolved->value] = ($themeCountsByType[$resolved->value] ?? 0) + (int) $total;
        }

        return view('livewire.pages.dashboard', [
            'invitations' => $filteredInvitations,
            'stats' => [
                'total_invitations' => $allInvitations->count(),
                'total_guests' => $allInvitations->sum('guests_count'),
                'total_confirmed' => $allInvitations->sum('guests_confirmed_count'),
                'total_wishes' => $allInvitations->sum('wishes_count'),
            ],
            'availableTypes' => $availableTypes,
            'typeCounts' => $typeCounts,
            'themeCountsByType' => $themeCountsByType,
            'themeModalType' => InvitationType::resolve($this->themeModalInvitationType),
            'themes' => Theme::where('is_active', true)
                ->forType($this->themeModalInvitationType)
                ->orderBy('name')
                ->get(),
        ]);
    }
}
