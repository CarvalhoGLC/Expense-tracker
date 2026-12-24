<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Expense
{
    public function __construct(private PDO $pdo)
    {
    }

    public function create(
        int $userId,
        int $categoryId,
        string $description,
        int $amountCents,
        string $spentOn
    ): int {
        // TODO 27: INSERT and return the new id (as int)
        $stmt = $this->pdo->prepare('INSERT INTO expenses (user_id, category_id, description, amount_cents, spent_on) VALUES (:user_id, :category_id, :description, :amount_cents, :spent_on)');
        $stmt->execute(['user_id' => $userId, 'category_id' => $categoryId, 'description' => $description, 'amount_cents' => $amountCents, 'spent_on' => $spentOn]);

        return (int) $this->pdo->lastInsertId();
    }

    public function find(int $id, int $userId): array|false
    {
        // TODO 28: SELECT filtering by id AND user_id
        $stmt = $this->pdo->prepare('SELECT * FROM expenses WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update(
        int $id,
        int $userId,
        int $categoryId,
        string $description,
        int $amountCents,
        string $spentOn
    ): bool {
        // TODO 29: UPDATE category_id, description, amount_cents and spent_on,
        //          filtering by id AND user_id; true only if a row changed
        $stmt = $this->pdo->prepare('UPDATE expenses SET category_id = :category_id, description = :description, amount_cents = :amount_cents, spent_on = :spent_on WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['category_id' => $categoryId, 'description' => $description, 'amount_cents' => $amountCents, 'spent_on' => $spentOn, 'id' => $id, 'user_id' => $userId]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id, int $userId): bool
    {
        // TODO 30: DELETE filtering by id AND user_id; true only if a row was deleted
        $stmt = $this->pdo->prepare('DELETE FROM expenses WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);

        return $stmt->rowCount() > 0;
    }
}
