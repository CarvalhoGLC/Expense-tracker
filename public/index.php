<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;

// TODO 12: create $pdo with Database::connect(), using the DSN
//          'sqlite:' . __DIR__ . '/../data/app.sqlite'
$dsn = 'sqlite:' . __DIR__ . '/../data/app.sqlite';
$pdo = Database::connect($dsn);
// TODO 13: echo "Connected! SQLite version: " followed by the result of
//          "SELECT sqlite_version()" (use ->fetchColumn())
$result = $pdo->query("SELECT sqlite_version()")->fetchColumn();
echo "Connected! SQLite version: " . $result;