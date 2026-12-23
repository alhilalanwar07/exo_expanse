<?php

namespace Tests\Feature;

use App\Support\Database\PatientMySqlConnector;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Sleep;
use PDO;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;

class DatabaseConnectionTest extends TestCase
{
    private const RATE_LIMITED = 'SQLSTATE[HY000] [2002] Operation not permitted';

    protected function setUp(): void
    {
        parent::setUp();

        Sleep::fake();
    }

    public function test_mysql_connections_are_reused_and_go_through_the_patient_connector(): void
    {
        $this->assertInstanceOf(PatientMySqlConnector::class, app('db.connector.mysql'));
        $this->assertTrue(config('database.connections.mysql.options')[PDO::ATTR_PERSISTENT]);
    }

    public function test_a_visitor_who_is_turned_away_waits_for_a_turn(): void
    {
        $connector = $this->connectorRefusing(3, self::RATE_LIMITED);

        $this->assertInstanceOf(PDO::class, $this->connect($connector));
        $this->assertSame(4, $connector->attempts);
        Sleep::assertSleptTimes(3);
    }

    public function test_waiting_ends_with_the_original_error(): void
    {
        $connector = $this->connectorRefusing(PHP_INT_MAX, self::RATE_LIMITED);

        try {
            $this->connect($connector);
            $this->fail('The connection was never refused.');
        } catch (PDOException $e) {
            $this->assertSame(self::RATE_LIMITED, $e->getMessage());
        }

        Sleep::assertSleptTimes(4);
    }

    /** @return array<string, array{string}> */
    public static function lastingProblems(): array
    {
        return [
            'wrong password' => ["SQLSTATE[HY000] [1045] Access denied for user 'exo'@'localhost'"],
            'unknown database' => ["SQLSTATE[HY000] [1049] Unknown database 'exo'"],
        ];
    }

    #[DataProvider('lastingProblems')]
    public function test_a_problem_that_waiting_cannot_solve_is_reported_at_once(string $message): void
    {
        $connector = $this->connectorRefusing(PHP_INT_MAX, $message);

        $this->assertThrows(fn () => $this->connect($connector), PDOException::class, $message);
        $this->assertSame(1, $connector->attempts);
        Sleep::assertNeverSlept();
    }

    private function connect(PatientMySqlConnector $connector): PDO
    {
        return $connector->createConnection('mysql:host=127.0.0.1', [], []);
    }

    private function connectorRefusing(int $times, string $message): PatientMySqlConnector
    {
        return new class($times, $message) extends PatientMySqlConnector
        {
            public int $attempts = 0;

            public function __construct(private int $refusals, private string $message) {}

            protected function createPdoConnection($dsn, $username, #[\SensitiveParameter] $password, $options)
            {
                if (++$this->attempts <= $this->refusals) {
                    throw new PDOException($this->message);
                }

                return new PDO('sqlite::memory:');
            }
        };
    }
}
