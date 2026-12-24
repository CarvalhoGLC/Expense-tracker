<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

class Database
{
    public static function connect(string $dsn): PDO
    {
        // TODO 4: create a new PDO from $dsn
        //         (SQLite needs no username or password)
        $pdo = new PDO($dsn);
        // TODO 5: set the error mode to exceptions
        //         and the default fetch mode to associative arrays
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        // TODO 6: enable foreign keys (SQLite needs this on every connection)
        $pdo->exec("PRAGMA foreign_keys = ON");
        // TODO 7: return the connection
        return $pdo;
    }
}
