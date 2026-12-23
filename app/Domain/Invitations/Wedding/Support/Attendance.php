<?php

namespace App\Domain\Invitations\Wedding\Support;

/**
 * A guest's answer to the invitation, under the names used by the themes.
 */
enum Attendance: string
{
    case Coming = 'confirmed';
    case Declined = 'declined';
    case Unsure = 'tentative';

    /**
     * Also understands the names older themes stored.
     */
    public static function fromStored(?string $status): ?self
    {
        return match ($status) {
            'confirmed', 'present' => self::Coming,
            'declined', 'notpresent' => self::Declined,
            'tentative', 'notsure' => self::Unsure,
            default => null,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Coming => 'Hadir',
            self::Declined => 'Tidak hadir',
            self::Unsure => 'Masih ragu',
        };
    }
}
