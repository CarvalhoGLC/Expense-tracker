<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class User
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findByEmail(string $email): array|false
    {
        // TODO 13: same logic as in todo-php, using $this->pdo
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }

    public function create(string $name, string $email, string $password): int
    {
        // TODO 14: hash the password, INSERT the user and return the new id
        //          as an int ((int) $this->pdo->lastInsertId())
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $this->pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)');
        $stmt->execute(["name" => $name, "email" => $email, "password_hash" => $password_hash]);

        return (int) $this->pdo->lastInsertId();
    }

    public function authenticate(string $email, string $password): array|false
    {
        // TODO 15: same logic as in todo-php, calling $this->findByEmail()
        $user = $this->findByEmail($email);

        if(!$user){
            return false;
        }

        if(!password_verify($password, $user['password_hash'])){
            return false;
        }

        return $user;
    }
}
