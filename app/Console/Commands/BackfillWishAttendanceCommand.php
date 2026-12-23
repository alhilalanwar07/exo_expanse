<?php

namespace App\Console\Commands;

use App\Enums\GuestStatus;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Older themes stored an RSVP in "guests" and its message in "wishes"; the current
 * ones read both from "wishes". This copies the answer over, so an invitation keeps
 * its number of attending guests when its theme is updated.
 */
class BackfillWishAttendanceCommand extends Command
{
    protected $signature = 'invitations:backfill-attendance
        {--dry-run : Hanya menampilkan jumlahnya, tanpa mengubah data}';

    protected $description = 'Salin konfirmasi kehadiran lama dari tabel guests ke ucapan tamu yang belum berstatus.';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $filled = 0;
        $withoutWish = 0;

        Invitation::query()
            ->whereHas('guests', $this->answered(...))
            ->with(['guests' => $this->answered(...), 'wishes'])
            ->chunkById(100, function (Collection $invitations) use ($dryRun, &$filled, &$withoutWish) {
                foreach ($invitations as $invitation) {
                    $wishes = $invitation->wishes->groupBy(fn (Wish $wish) => $this->normalize($wish->name));

                    foreach ($invitation->guests as $guest) {
                        $own = $wishes->get($this->normalize($guest->name));

                        if ($own === null) {
                            $withoutWish++;
                        } elseif ($own->every(fn (Wish $wish) => $wish->attendance_status === null)) {
                            // One wish per guest, or someone who wrote twice would be counted twice.
                            $this->fill($own->sortBy('id')->last(), $guest, $dryRun);
                            $filled++;
                        }
                    }
                }
            });

        $this->info(($dryRun ? 'Akan diisi: ' : 'Diisi: ').$filled.' ucapan.');
        $this->line("Konfirmasi tanpa ucapan (tidak diubah): {$withoutWish} tamu.");

        return self::SUCCESS;
    }

    private function answered(Builder|HasMany $guests): void
    {
        $guests->whereIn('status', [GuestStatus::CONFIRMED, GuestStatus::DECLINED]);
    }

    private function fill(Wish $wish, Guest $guest, bool $dryRun): void
    {
        $wish->attendance_status = $guest->status->value;
        $wish->pax = max(1, (int) $guest->pax);

        if (! $dryRun) {
            Wish::withoutTimestamps(fn () => $wish->save());
        }
    }

    private function normalize(string $name): string
    {
        return mb_strtolower(trim($name));
    }
}
