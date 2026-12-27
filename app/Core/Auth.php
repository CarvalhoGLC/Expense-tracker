<?php

declare(strict_types=1);

namespace App\Core;

class Auth
{
    public static function requireUserId(): int
    {
        if (!isset($_SESSION['user_id'])){
            header("Location: /login");
            exit;
        }

        return (int) $_SESSION['user_id'];
    }
}
