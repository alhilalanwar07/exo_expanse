<?php

namespace App\Livewire\Themes\Concerns;

use App\Models\Invitation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;

trait InteractsWithThemeInvitation
{
    #[Locked]
    public Invitation $invitation;

    #[Locked]
    public ?array $metadata = null;

    #[Locked]
    public ?string $guestName = null;

    #[Validate('required|string|min:2|max:255')]
    public string $rsvpName = '';

    #[Validate('required|in:confirmed,declined,tentative')]
    public string $rsvpStatus = 'confirmed';

    #[Validate('required|integer|min:1|max:20')]
    public int $rsvpGuests = 1;

    #[Validate('required|string|min:3|max:1000')]
    public string $rsvpMessage = '';

    public function mount(Invitation $invitation, ?array $metadata = null): void
    {
        $this->invitation = $invitation;
        if ($this->invitation->exists) {
            $this->invitation->loadMissing(['backgroundMusic', 'photos']);
        }
        $this->metadata = $metadata;

        $guest = trim((string) request('to', request('kpd', 'Tamu Undangan')));
        $this->guestName = $guest !== '' ? $guest : 'Tamu Undangan';

        if (! in_array($this->guestName, ['Tamu Undangan', 'Nama Tamu'], true)) {
            $this->rsvpName = $this->guestName;
        }
    }

    public function submitRSVP(): void
    {
        $this->validate();

        if (! $this->invitation->exists) {
            $this->reset(['rsvpMessage']);
            session()->flash('rsvp_success', 'Terima kasih! Pada mode demo, ucapan Anda ditampilkan sebagai simulasi.');

            return;
        }

        // Generous on purpose: many guests share one address on mobile networks.
        $limiterKey = 'theme-rsvp:'.$this->invitation->id.':'.request()->ip();

        if (RateLimiter::tooManyAttempts($limiterKey, maxAttempts: 20)) {
            $this->addError('rsvpMessage', 'Terlalu banyak ucapan terkirim. Silakan coba lagi sebentar lagi.');

            return;
        }

        RateLimiter::hit($limiterKey, decaySeconds: 60);

        $this->invitation->wishes()->create([
            'name' => $this->rsvpName,
            'attendance_status' => $this->rsvpStatus,
            'pax' => $this->rsvpStatus === 'confirmed' ? $this->rsvpGuests : 1,
            'message' => $this->rsvpMessage,
        ]);

        $this->reset(['rsvpMessage']);
        session()->flash('rsvp_success', 'Terima kasih, ucapan dan konfirmasi kehadiran Anda telah tersimpan!');
    }

    /**
     * Resolve wishes & total count for both real and in-memory demo invitations.
     *
     * @return array{wishes: Collection<int, mixed>, totalWishesCount: int}
     */
    protected function resolveWishesData(): array
    {
        if ($this->invitation->exists) {
            $this->invitation->loadMissing(['backgroundMusic', 'photos']);

            return [
                'wishes' => $this->invitation->wishes()->latest()->take(50)->get(),
                'totalWishesCount' => $this->invitation->wishes()->count(),
            ];
        }

        $wishes = $this->invitation->typeDefinition()->buildDemoWishes();

        return [
            'wishes' => $wishes,
            'totalWishesCount' => $wishes->count(),
        ];
    }
}
