<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Router;
use App\Core\View;
use App\Models\User;

require __DIR__ . '/../vendor/autoload.php';

// TODO A: start the session with session_start([...])
//         options: cookie_httponly, cookie_samesite 'Lax', use_strict_mode
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
// TODO B: create, in this order (each one needs the previous):
//         $pdo    -> Database::connect('sqlite:' . __DIR__ . '/../data/app.sqlite')
//         $users  -> new User(...)
//         $auth   -> new AuthController(...)
//         $router -> new Router()
$pdo = Database::connect('sqlite:' . __DIR__ . '/../data/app.sqlite');
$users = new User($pdo);
$auth = new AuthController($users);
$router = new Router();

$router->get('/', function (): void {
    // TODO C: if $_SESSION['user_id'] is not set,
    //         send header('Location: /login') and exit
    if (!isset($_SESSION['user_id'])){
        header("Location: /login");
        exit;
    }
    
    View::render('home');
});

$router->get('/register', [$auth, 'showRegister']);
// TODO D: the other four routes:
//         POST /register, GET /login, POST /login, POST /logout
$router->post('/register', [$auth, 'register']);
$router->get('/login', [$auth, 'showLogin']);
$router->post('/login', [$auth, 'login']);
$router->post('/logout', [$auth, 'logout']);

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isValidToken = Csrf::isValid($_POST['csrf_token'] ?? null);
// TODO E: if $method is 'POST' and the token in $_POST['csrf_token'] is NOT valid
//         (use ?? null in case it is missing):
//         http_response_code(403), echo 'Invalid CSRF token.' and exit
if ($method === 'POST' && !$isValidToken){
    http_response_code(403);
    echo 'Invalid CSRF token.';
    exit;
}
// TODO F: call $router->dispatch($method, $path); if it returns false,
//         http_response_code(404) and echo 'Page not found.'
if ($router->dispatch($method, $path) === false){
    http_response_code(404);
    echo 'Page not found.';
}
