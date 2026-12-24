<?php

declare(strict_types=1);

namespace Tests\Models;

use App\Models\Category;
use App\Models\User;
use PDOException;
use Tests\DatabaseTestCase;

class CategoryTest extends DatabaseTestCase
{
    private Category $categories;
    private User $users;

    protected function setUp(): void
    {
        parent::setUp();
        $this->categories = new Category($this->pdo);
        $this->users = new User($this->pdo);
    }

    // TODO 26: write these tests (use createUser() from the base class):
    //
    public function testAllForUserReturnsOnlyTheirCategoriesSortedByName(): void
    {
        $anaId = $this->users->create('Ana', 'ana@example.com', 'secret');
        $bobId = $this->users->create('Bob', 'bob@example.com', 'secret');

        $this->categories->create($anaId, 'Transport');
        $this->categories->create($anaId, 'Food');
        $this->categories->create($bobId, 'Leisure');

        $result = $this->categories->allForUser($anaId);
        $names = array_column($result, 'name');

        $this->assertSame(['Food', 'Transport'], $names);
    }
    //   two users; Ana has 'Transport' and 'Food', Bob has 'Leisure';
    //   assert that Ana's list has 2 items and that the first is 'Food'
    //
    public function testFindReturnsFalseForAnotherUsersCategory(): void
    {
        $anaId = $this->users->create('Ana', 'ana@example.com', 'secret');
        $bobId = $this->users->create('Bob', 'bob@example.com', 'secret');

        $anaCategory = $this->categories->create($anaId, 'Food');

        $this->assertFalse($this->categories->find($anaCategory, $bobId));
        
    }
    //   Bob tries to find Ana's category by id and gets false
    //
    public function testRenameByAnotherUserChangesNothing(): void
    {
        $anaId = $this->users->create('Ana', 'ana@example.com', '123456');
        $bobId = $this->users->create('Bob', 'bob@example.com', '123456');
        $anaCategory = $this->categories->create($anaId, 'Food');

        $this->assertFalse($this->categories->rename($anaCategory, $bobId, 'Hacked'));

        $category = $this->categories->find($anaCategory, $anaId);

        $this->assertSame('Food', $category['name']);
    }
    //   Bob renames Ana's category: returns false and Ana's category keeps its name
    //
    public function testDeleteByAnotherUserChangesNothing(): void
    {
        $anaId = $this->users->create('Ana', 'ana@example.com', '123456');
        $bobId = $this->users->create('Bob', 'bob@example.com', '123456');
        $anaCategory = $this->categories->create($anaId, 'Food');

        $this->assertFalse($this->categories->delete($anaCategory, $bobId));

        $this->assertCount(1, $this->categories->allForUser($anaId));
    }
    //   Bob deletes Ana's category: returns false and it still exists
    //
    public function testOwnerCanRenameAndDelete(): void
    {
        $anaId = $this->users->create('Ana', 'ana@example.com', '123456');
        $categoryId = $this->categories->create($anaId, 'Food');

        $this->assertTrue($this->categories->rename($categoryId, $anaId, 'Groceries'));
        $this->assertTrue($this->categories->delete($categoryId, $anaId));
    }
    //   both return true
    //
    public function testDeletingACategoryWithExpensesThrows(): void
    {
        $anaId = $this->users->create('Ana', 'ana@example.com', '123456');
        $categoryId = $this->categories->create($anaId, 'Food');

        $this->createExpense($anaId, $categoryId);
        $this->expectException(PDOException::class);
        $this->categories->delete($categoryId, $anaId);
    }
    //   use createExpense() from the base class, expect PDOException
}
