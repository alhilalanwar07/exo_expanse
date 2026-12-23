<?php

namespace Tests\Feature\Themes;

use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Carbon;

class BackfillWishAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_old_confirmations_are_copied_to_matching_wishes(): void
    {
        $invitation = $this->invitationWith(guests: [['Budi', 'confirmed', 3], ['Siti ', 'declined', 0], ['Rahmat', 'pending', 1]]);
        $budi = $this->wish($invitation, 'budi');
        $siti = $this->wish($invitation, 'Siti');
        $rahmat = $this->wish($invitation, 'Rahmat');
        $stranger = $this->wish(Invitation::factory()->create(), 'Budi');

        $this->artisan('invitations:backfill-attendance')->assertSuccessful();

        $this->assertSame(['confirmed', 3], [$budi->refresh()->attendance_status, (int) $budi->pax]);
        $this->assertSame(['declined', 1], [$siti->refresh()->attendance_status, (int) $siti->pax]);
        $this->assertNull($rahmat->refresh()->attendance_status, 'Belum menjawab');
        $this->assertNull($stranger->refresh()->attendance_status, 'Undangan lain');
        $this->assertTrue($budi->updated_at->equalTo(Carbon::parse('2026-01-01')), 'Tanggal ucapan tidak berubah');
    }

    public function test_a_guest_is_counted_once_and_existing_answers_are_kept(): void
    {
        $invitation = $this->invitationWith(guests: [['Budi', 'confirmed', 2], ['Siti', 'confirmed', 4]]);
        $this->wish($invitation, 'Budi');
        $this->wish($invitation, 'Budi');
        $this->wish($invitation, 'Siti', 'declined');
        $this->wish($invitation, 'Siti');

        $this->artisan('invitations:backfill-attendance')->expectsOutputToContain('Diisi: 1 ucapan.');
        $this->artisan('invitations:backfill-attendance')->expectsOutputToContain('Diisi: 0 ucapan.');

        $this->assertSame(2, (int) $invitation->wishes()->where('attendance_status', 'confirmed')->sum('pax'));
    }

    public function test_dry_run_changes_nothing(): void
    {
        $invitation = $this->invitationWith(guests: [['Budi', 'confirmed', 2], ['Tanpa Ucapan', 'confirmed', 1]]);
        $wish = $this->wish($invitation, 'Budi');

        $this->artisan('invitations:backfill-attendance --dry-run')
            ->expectsOutputToContain('Akan diisi: 1 ucapan.')
            ->expectsOutputToContain('Konfirmasi tanpa ucapan (tidak diubah): 1 tamu.');

        $this->assertNull($wish->refresh()->attendance_status);
    }

    /** @param  list<array{string, string, int}>  $guests */
    private function invitationWith(array $guests): Invitation
    {
        $invitation = Invitation::factory()->create();

        foreach ($guests as [$name, $status, $pax]) {
            $invitation->guests()->create(['name' => $name, 'slug' => str($name)->slug(), 'status' => $status, 'pax' => $pax]);
        }

        return $invitation;
    }

    private function wish(Invitation $invitation, string $name, ?string $attendance = null): Wish
    {
        return $invitation->wishes()->forceCreate([
            'name' => $name, 'message' => 'Selamat', 'attendance_status' => $attendance, 'updated_at' => '2026-01-01',
        ]);
    }
}
