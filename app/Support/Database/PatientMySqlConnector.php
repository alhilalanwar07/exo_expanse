<?php

namespace App\Support\Database;

use Illuminate\Database\Connectors\MySqlConnector;
use Illuminate\Support\Str;
use Throwable;

/**
 * The web host lets an account open 20 new database connections a second and turns the rest away.
 * Those visitors wait a moment for their turn instead of getting an error page.
 */
class PatientMySqlConnector extends MySqlConnector
{
    /** Pauses between attempts in milliseconds, at most about three and a half seconds in all. */
    private const PAUSES = [150, 300, 600, 1200];

    /** A busy server, as opposed to one that is down or a password that is wrong. */
    private const TURNED_AWAY = [
        '[2002] Operation not permitted',
        '[2002] Resource temporarily unavailable',
        '[1040]',
        '[1203]',
        '[1226]',
    ];

    public function createConnection($dsn, array $config, array $options)
    {
        // Spread out, so that visitors who were turned away together do not all come back together
        $pauses = array_map(fn (int $pause) => $pause + random_int(0, intdiv($pause, 2)), self::PAUSES);

        return retry(
            $pauses,
            fn () => parent::createConnection($dsn, $config, $options),
            when: fn (Throwable $e) => Str::contains($e->getMessage(), self::TURNED_AWAY),
        );
    }
}
