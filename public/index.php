<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Router;
use App\Core\View;
use App\Models\Category;
use App\Models\User;

require __DIR__ . '/../vendor/autoload.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);

$pdo = Database::connect('sqlite:' . __DIR__ . '/../data/app.sqlite');
$users = new User($pdo);
$auth = new AuthController($users);
$categories = new CategoryController(new Category($pdo));
$router = new Router();

$router->get('/', function (): void {
    Auth::requireUserId();
    View::render('home');
});

$router->get('/register', [$auth, 'showRegister']);
$router->post('/register', [$auth, 'register']);
$router->get('/login', [$auth, 'showLogin']);
$router->post('/login', [$auth, 'login']);
$router->post('/logout', [$auth, 'logout']);
$router->get('/categories', [$categories, 'index']);
$router->post('/categories', [$categories, 'store']);
$router->get('/categories/edit', [$categories, 'edit']);
$router->post('/categories/update', [$categories, 'update']);

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isValidToken = Csrf::isValid($_POST['csrf_token'] ?? null);

if ($method === 'POST' && !$isValidToken){
    http_response_code(403);
    echo 'Invalid CSRF token.';
    exit;
}

if ($router->dispatch($method, $path) === false){
    http_response_code(404);
    echo 'Page not found.';
}
