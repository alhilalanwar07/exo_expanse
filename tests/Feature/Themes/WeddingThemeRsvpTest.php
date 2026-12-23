<?php

namespace Tests\Feature\Themes;

use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;

class WeddingThemeRsvpTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string}> */
    public static function themes(): array
    {
        return [
            '3d-silent-haven' => ['themes.3d-silent-haven'],
            '3d-adat-bugis-02' => ['themes.3d-adat-bugis-02'],
            'royal-gold' => ['themes.royal-gold'],
        ];
    }

    #[DataProvider('themes')]
    public function test_guest_can_confirm_and_send_a_wish(string $theme): void
    {
        $invitation = Invitation::factory()->create();

        Livewire::test($theme, ['invitation' => $invitation])
            ->set(['rsvpName' => "Ma'ruf", 'rsvpGuests' => 3, 'rsvpMessage' => 'Selamat ya!'])
            ->call('submitRSVP')
            ->assertHasNoErrors()
            ->assertSee('Selamat ya!');

        $this->assertDatabaseHas('wishes', [
            'invitation_id' => $invitation->id,
            'name' => "Ma'ruf",
            'attendance_status' => 'confirmed',
            'pax' => 3,
        ]);
    }

    #[DataProvider('themes')]
    public function test_demo_accepts_an_rsvp_without_storing_it(string $theme): void
    {
        $demo = (new Invitation)->typeDefinition()->buildDemoInvitation();

        Livewire::test($theme, ['invitation' => $demo])
            ->set(['rsvpName' => 'Budi', 'rsvpMessage' => 'Selamat ya!'])
            ->call('submitRSVP')
            ->assertHasNoErrors()
            ->assertSee('Arya')
            ->assertDontSee('Diky');

        $this->assertSame(0, Wish::count());
    }

    public function test_only_confirmed_guests_are_counted(): void
    {
        $invitation = Invitation::factory()->create();
        foreach ([['confirmed', 4], ['present', 2], ['declined', 5], [null, 1]] as [$status, $pax]) {
            $invitation->wishes()->create(['name' => 'Tamu', 'message' => 'Halo', 'attendance_status' => $status, 'pax' => $pax]);
        }

        Livewire::test('themes.3d-silent-haven', ['invitation' => $invitation])
            ->assertViewHas('attendingGuestsCount', 6)
            ->assertViewHas('totalWishesCount', 4);
    }

    public function test_flooding_an_invitation_with_wishes_is_stopped(): void
    {
        $invitation = Invitation::factory()->create();
        $page = Livewire::test('themes.3d-silent-haven', ['invitation' => $invitation]);

        for ($i = 0; $i < 21; $i++) {
            $page->set(['rsvpName' => 'Robot', 'rsvpMessage' => 'Spam '.$i])->call('submitRSVP');
        }

        $page->assertHasErrors('rsvpMessage');
        $this->assertSame(20, $invitation->wishes()->count());
    }
}
