<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Category
{
    public function __construct(private PDO $pdo)
    {
    }

    public function create(int $userId, string $name): int
    {
        // TODO 21: INSERT and return the new id (as int)
        $stmt = $this->pdo->prepare('INSERT INTO categories (user_id, name) VALUES (:user_id, :name)');
        $stmt->execute(['user_id' => $userId, 'name' => $name]);
        
        return (int) $this->pdo->lastInsertId();
    }

    public function allForUser(int $userId): array
    {
        // TODO 22: SELECT the user's categories ordered by name, fetchAll()
        $stmt = $this->pdo->prepare('SELECT * FROM categories WHERE user_id = :user_id ORDER BY name');
        $stmt->execute(['user_id' => $userId]);
        
        return $stmt->fetchAll();
    }

    public function find(int $id, int $userId): array|false
    {
        // TODO 23: SELECT filtering by id AND user_id
        $stmt = $this->pdo->prepare('SELECT * FROM categories WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function rename(int $id, int $userId, string $name): bool
    {
        // TODO 24: UPDATE the name, filtering by id AND user_id,
        //          and return true only if a row was changed
        //          hint: $stmt->rowCount() > 0
        $stmt = $this->pdo->prepare('UPDATE categories SET name = :name WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['name' => $name, 'id' => $id, 'user_id' => $userId]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id, int $userId): bool
    {
        // TODO 25: DELETE filtering by id AND user_id,
        //          and return true only if a row was deleted
        $stmt = $this->pdo->prepare('DELETE FROM categories WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);

        return $stmt->rowCount() > 0;
    }
}
