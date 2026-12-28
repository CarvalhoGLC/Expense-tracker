<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\Category;
use App\Validators\CategoryValidator;
use PDOException;

class CategoryController
{
    public function __construct(private Category $categories)
    {
    }

    public function index(): void
    {
        $userId = Auth::requireUserId();

        $this->renderIndex($userId, []);
    }

    public function store(): void
    {
        $userId = Auth::requireUserId();

        $name = trim($this->input('name'));
        $errors = (new CategoryValidator())->validate($name);

        if ($errors){
            $this->renderIndex($userId, $errors);
            return;
        }
        
        try {
            $this->categories->create($userId, $name);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $this->renderIndex($userId, ['Category already exists.']);
            return;
        }

        $this->redirect('/categories');
    }

    public function destroy(): void
    {
        $userId = Auth::requireUserId();

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        
        try {
            if ($id === false || $this->categories->delete($id, $userId) === false){
                http_response_code(404);
                echo 'Category not found.';
                return;
            }
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }

            $this->renderIndex($userId, ['Category has expenses and cannot be deleted.']);
            return;
        }

        $this->redirect('/categories');
    }

    public function edit(): void
    {
        $userId = Auth::requireUserId();
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $category = $id === false ? false : $this->categories->find($id, $userId);

        if ($category === false){
            http_response_code(404);
            echo 'Category not found.';
            return;
        }

        View::render('categories/edit', ['category' => $category, 'errors' => []]);
    }

    public function update(): void
    {
        $userId = Auth::requireUserId();

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $category = $id === false ? false : $this->categories->find($id, $userId);

        if ($category === false){
            http_response_code(404);
            echo 'Category not found.';
            return;
        }

        $name = trim($this->input('name'));
        $errors = (new CategoryValidator())->validate($name);

        if ($errors){
            View::render('categories/edit', ['category' => $category, 'errors' => $errors]);
            return;
        }

        try {
            $this->categories->rename($id, $userId, $name);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }

            View::render('categories/edit', ['category' => $category, 'errors' => ['Category already exists.']]);
            return;
        }

        $this->redirect('/categories');
    }
    
    private function renderIndex(int $userId, array $errors = []): void
    {
        View::render('categories/index', [
            'categories' => $this->categories->allForUser($userId),
            'errors' => $errors,
        ]);
    }

    private function input(string $key): string
    {
        $value = $_POST[$key] ?? '';

        return is_string($value) ? $value : '';
    }

    private function redirect(string $path): never
    {
        header("Location: {$path}");
        exit;
    }
}
