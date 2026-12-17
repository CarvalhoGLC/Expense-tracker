<?php

declare(strict_types=1);

namespace Tests;

use App\Core\Database;
use PDO;
use PHPUnit\Framework\TestCase;

abstract class DatabaseTestCase extends TestCase
{
    protected PDO $pdo;

    protected function setUp(): void
    {
        // TODO 4: create $this->pdo with Database::connect('sqlite::memory:')
        $this->pdo = Database::connect('sqlite::memory:');
        // TODO 5: read database/schema.sql with file_get_contents
        //         (path: __DIR__ . '/../database/schema.sql')
        //         and run it with $this->pdo->exec(...)
        $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
        $this->pdo->exec($schema);
    }

    protected function createUser(string $email = 'ana@example.com'): int
    {
        // TODO 6: INSERT a user directly with SQL (name 'Ana', the given email,
        //         password_hash 'x') using a prepared statement,
        //         and return the new id as an int
        $stmt = $this->pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)');
        $stmt->execute(['name' => 'Ana', 'email' => $email, 'password_hash' => 'x']);
        
        return (int) $this->pdo->lastInsertid();
    }

    protected function createCategory(int $userId, string $name = 'Food'): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO categories (user_id, name) VALUES (:user_id, :name)');
        $stmt->execute(['user_id' => $userId, 'name' => $name]);

        return (int) $this->pdo->lastInsertId();
    }

    protected function createExpense(int $userId, int $categoryId, int $amountCents = 1000): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO expenses (user_id, category_id, description, amount_cents, spent_on)
             VALUES (:user_id, :category_id, :description, :amount_cents, :spent_on)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'category_id' => $categoryId,
            'description' => 'Test expense',
            'amount_cents' => $amountCents,
            'spent_on' => '2026-12-01',
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}
