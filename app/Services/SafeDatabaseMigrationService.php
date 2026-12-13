<?php

namespace App\Services;

use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class SafeDatabaseMigrationService
{
    private const LOCK_KEY = 'admin:safe-database-migrate';

    private const LOCK_SECONDS = 120;

    /**
     * Inspect current database migration state without modifying any table or data.
     *
     * @return array{
     *     connection: string,
     *     driver: string,
     *     database: string,
     *     repository_exists: bool,
     *     total_files: int,
     *     ran_count: int,
     *     pending_count: int,
     *     pending: list<array{name: string, relative_path: string}>,
     *     ran: list<array{migration: string, batch: int}>
     * }
     */
    public function getStatus(): array
    {
        $migrator = $this->migrator();
        $migrationDir = database_path('migrations');
        $files = $migrator->getMigrationFiles([$migrationDir]);
        ksort($files);

        $repositoryExists = $migrator->repositoryExists();
        $ranNames = $repositoryExists ? $migrator->getRepository()->getRan() : [];

        $pendingNames = array_values(array_diff(array_keys($files), $ranNames));
        $pending = array_map(
            fn (string $name): array => [
                'name' => $name,
                'relative_path' => 'database/migrations/'.$name.'.php',
            ],
            $pendingNames
        );

        $ranRecords = [];
        if ($repositoryExists) {
            $table = $this->migrationsTableName();
            $ranRecords = DB::table($table)
                ->orderByDesc('batch')
                ->orderByDesc('id')
                ->limit(30)
                ->get(['migration', 'batch'])
                ->map(fn (object $row): array => [
                    'migration' => (string) $row->migration,
                    'batch' => (int) $row->batch,
                ])
                ->all();
        }

        $connectionName = (string) config('database.default');
        $connectionConfig = (array) config("database.connections.{$connectionName}", []);

        return [
            'connection' => $connectionName,
            'driver' => (string) ($connectionConfig['driver'] ?? $connectionName),
            'database' => (string) ($connectionConfig['database'] ?? '-'),
            'repository_exists' => $repositoryExists,
            'total_files' => count($files),
            'ran_count' => count($ranNames),
            'pending_count' => count($pending),
            'pending' => $pending,
            'ran' => $ranRecords,
        ];
    }

    /**
     * Dry-run pending migrations using `migrate --pretend --force` (read-only SQL preview).
     *
     * @return array{
     *     success: bool,
     *     message: string,
     *     target: string,
     *     output: string,
     *     checked_at: string
     * }
     */
    public function previewPending(?string $migrationName = null): array
    {
        $status = $this->getStatus();
        $checkedAt = now()->format('d M Y H:i:s');

        if ($status['pending_count'] === 0) {
            return [
                'success' => true,
                'message' => 'Database sudah terbaru. Tidak ada migrasi tertunda untuk dipratinjau.',
                'target' => 'all',
                'output' => 'Nothing to migrate.',
                'checked_at' => $checkedAt,
            ];
        }

        $params = [
            '--pretend' => true,
            '--force' => true,
        ];

        $targetLabel = 'all';
        if ($migrationName !== null && trim($migrationName) !== '') {
            $resolvedPath = $this->resolvePendingRelativePath($migrationName, $status['pending']);

            if ($resolvedPath === null) {
                return [
                    'success' => false,
                    'message' => 'File migrasi tidak valid atau sudah pernah dijalankan.',
                    'target' => $migrationName,
                    'output' => '',
                    'checked_at' => $checkedAt,
                ];
            }

            $params['--path'] = $resolvedPath;
            $targetLabel = trim($migrationName);
        }

        try {
            Artisan::call('migrate', $params);
            $output = trim(Artisan::output()) ?: 'Nothing to migrate.';

            return [
                'success' => true,
                'message' => 'Pratinjau SQL berhasil dibuat tanpa mengubah isi database.',
                'target' => $targetLabel,
                'output' => $output,
                'checked_at' => $checkedAt,
            ];
        } catch (Throwable $exception) {
            return [
                'success' => false,
                'message' => 'Gagal membuat pratinjau migrasi: '.$exception->getMessage(),
                'target' => $targetLabel,
                'output' => trim(Artisan::output()),
                'checked_at' => $checkedAt,
            ];
        }
    }

    /**
     * Run ONLY pending migrations safely (`migrate --force`) without dropping, truncating, or resetting existing data.
     *
     * @return array{
     *     success: bool,
     *     message: string,
     *     target: string,
     *     executed: list<string>,
     *     executed_count: int,
     *     pending_after: int,
     *     output: string,
     *     ran_at: string
     * }
     */
    public function runPending(?string $migrationName = null, ?int $actorId = null): array
    {
        $ranAt = now()->format('d M Y H:i:s');
        $lock = Cache::lock(self::LOCK_KEY, self::LOCK_SECONDS);

        if (! $lock->get()) {
            return [
                'success' => false,
                'message' => 'Proses migrasi lain sedang berjalan. Tunggu beberapa saat lalu coba lagi.',
                'target' => $migrationName ?: 'all',
                'executed' => [],
                'executed_count' => 0,
                'pending_after' => $this->getStatus()['pending_count'],
                'output' => '',
                'ran_at' => $ranAt,
            ];
        }

        try {
            $beforeStatus = $this->getStatus();

            if ($beforeStatus['pending_count'] === 0) {
                return [
                    'success' => true,
                    'message' => 'Database sudah terbaru. Tidak ada migrasi tertunda yang perlu dijalankan.',
                    'target' => 'all',
                    'executed' => [],
                    'executed_count' => 0,
                    'pending_after' => 0,
                    'output' => 'Nothing to migrate.',
                    'ran_at' => $ranAt,
                ];
            }

            $params = ['--force' => true];
            $targetLabel = 'all';

            if ($migrationName !== null && trim($migrationName) !== '') {
                $resolvedPath = $this->resolvePendingRelativePath($migrationName, $beforeStatus['pending']);

                if ($resolvedPath === null) {
                    return [
                        'success' => false,
                        'message' => 'File migrasi tidak valid atau sudah pernah dijalankan.',
                        'target' => $migrationName,
                        'executed' => [],
                        'executed_count' => 0,
                        'pending_after' => $beforeStatus['pending_count'],
                        'output' => '',
                        'ran_at' => $ranAt,
                    ];
                }

                $params['--path'] = $resolvedPath;
                $targetLabel = trim($migrationName);
            }

            $ranBefore = $beforeStatus['repository_exists']
                ? $this->migrator()->getRepository()->getRan()
                : [];

            Artisan::call('migrate', $params);
            $output = trim(Artisan::output()) ?: 'Migrasi selesai dijalankan.';

            $afterStatus = $this->getStatus();
            $ranAfter = $afterStatus['repository_exists']
                ? $this->migrator()->getRepository()->getRan()
                : [];

            $executed = array_values(array_diff($ranAfter, $ranBefore));

            try {
                Artisan::call('view:clear');
            } catch (Throwable) {
                // Non-fatal: migration already succeeded
            }

            Log::info('Admin executed safe database migration', [
                'admin_id' => $actorId,
                'target' => $targetLabel,
                'executed' => $executed,
                'pending_after' => $afterStatus['pending_count'],
            ]);

            $count = count($executed);

            return [
                'success' => true,
                'message' => $count > 0
                    ? "{$count} migrasi baru berhasil dijalankan tanpa mengganggu data yang ada."
                    : 'Database sudah sinkron. Tidak ada perubahan skema tambahan.',
                'target' => $targetLabel,
                'executed' => $executed,
                'executed_count' => $count,
                'pending_after' => $afterStatus['pending_count'],
                'output' => $output,
                'ran_at' => $ranAt,
            ];
        } catch (Throwable $exception) {
            Log::error('Admin safe database migration failed', [
                'admin_id' => $actorId,
                'target' => $migrationName ?: 'all',
                'error' => $exception->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Migrasi gagal dijalankan: '.$exception->getMessage(),
                'target' => $migrationName ?: 'all',
                'executed' => [],
                'executed_count' => 0,
                'pending_after' => $this->getStatus()['pending_count'],
                'output' => trim(Artisan::output()),
                'ran_at' => $ranAt,
            ];
        } finally {
            $lock->release();
        }
    }

    /**
     * Strictly whitelist a requested migration name against currently pending migrations.
     *
     * @param  list<array{name: string, relative_path: string}>  $pending
     */
    private function resolvePendingRelativePath(string $requestedName, array $pending): ?string
    {
        $normalized = trim($requestedName);

        foreach ($pending as $item) {
            if ($item['name'] === $normalized) {
                return $item['relative_path'];
            }
        }

        return null;
    }

    private function migrator(): Migrator
    {
        return app('migrator');
    }

    private function migrationsTableName(): string
    {
        $configured = config('database.migrations', 'migrations');

        if (is_array($configured)) {
            return (string) ($configured['table'] ?? 'migrations');
        }

        return (string) $configured;
    }
}
