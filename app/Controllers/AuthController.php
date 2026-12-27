<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\User;
use App\Validators\RegisterValidator;

class AuthController
{
    public function __construct(private User $users)
    {
    }

    public function showRegister(): void
    {
        View::render('auth/register', ['errors' => []]);
    }

    public function register(): void
    {
        $name = trim($this->input('name'));
        $email = trim(strtolower($this->input('email')));
        $password = $this->input('password');
        $errors = (new RegisterValidator())->validate($name, $email, $password);

        if ($this->users->findByEmail($email) !== false){
            $errors[] = 'Email already in use';
        }

        if($errors){
            View::render('auth/register', ['errors' => $errors]);
            return;
        }

        $userId = $this->users->create($name, $email, $password);
        $this->startUserSession($userId);
        $this->redirect('/');
    }

    public function showLogin(): void
    {
        View::render('auth/login', ['errors' => []]);
    }

    public function login(): void
    {
        $email = trim(strtolower($this->input('email')));
        $password = $this->input('password');
        // TODO 13: authenticate (lowercase the email too); on failure show the
        //          generic message 'Invalid email or password.'
        $user = $this->users->authenticate($email, $password);
        
        if ($user === false){
            View::render('auth/login', ['errors' => ['Invalid email or password']]);
            return;
        }

        $this->startUserSession((int) $user['id']);
        $this->redirect('/');
    }

    public function logout(): void
    {
        // TODO 14: clear $_SESSION, call session_destroy() and redirect to '/login'
        session_unset();
        session_destroy();
        $this->redirect('/login');
    }

    private function input(string $key): string
    {
        $value = $_POST[$key] ?? '';

        return is_string($value) ? $value : '';
    }

    private function startUserSession(int $userId): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
    }

    private function redirect(string $path): never
    {
        header("Location: {$path}");
        exit;
    }
}
