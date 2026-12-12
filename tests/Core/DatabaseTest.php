<?php

declare(strict_types=1);

namespace Tests\Core;

use App\Core\Database;
use PDO;
use PDOException;
use PHPUnit\Framework\TestCase;

class DatabaseTest extends TestCase
{
    public function testItConnectsToAnInMemoryDatabase(): void
    {
        $pdo = Database::connect('sqlite::memory:');

        // TODO 8: assert that $pdo is an instance of PDO
        //         hint: $this->assertInstanceOf(PDO::class, $pdo);
        $this->assertInstanceOf(PDO::class, $pdo);
    }

    public function testForeignKeysAreEnabled(): void
    {
        $pdo = Database::connect('sqlite::memory:');

        // TODO 9: run "PRAGMA foreign_keys" with $pdo->query(...),
        //         take the value with ->fetchColumn()
        //         and assert that it equals 1
        //         hint: $this->assertEquals(1, ...);
        $stmt = $pdo->query("PRAGMA foreign_keys")->fetchColumn();
        $this->assertEquals(1, $stmt);
    }

    public function testSqlErrorsBecomeExceptions(): void
    {
        $pdo = Database::connect('sqlite::memory:');

        // TODO 10: tell PHPUnit that a PDOException is expected,
        //          then run an invalid SQL, like "SELECT * FROM missing_table"
        //          hint: $this->expectException(PDOException::class);
        //          the expectation must come BEFORE the line that fails
        $this->expectException(PDOException::class);
        $pdo->query( "SELECT * FROM missing_table" );
    }

    public function testRowsComeAsAssociativeArrays(): void
    {
        $pdo = Database::connect('sqlite::memory:');

        // TODO 11: run "SELECT 1 AS number", fetch() the row
        //          and assert that it equals ['number' => 1]
        $row = $pdo->query("SELECT 1 AS number")->fetch();
        $this->assertEquals(["number" => 1], $row);
    }
}