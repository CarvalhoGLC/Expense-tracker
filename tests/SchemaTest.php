<?php

declare(strict_types=1);

namespace Tests;

use PDOException;

use PHPUnit\Framework\Attributes\DataProvider;

class SchemaTest extends DatabaseTestCase
{
    public function testCategoryNamesAreUniquePerUserIgnoringCase(): void
    {
        $userId = $this->createUser();
        $this->createCategory($userId, 'Food');

        // TODO 7: expect a PDOException, then create the category 'food' (lowercase)
        //         for the same user
        $this->expectException(PDOException::class);
        $this->createCategory($userId, 'food');
    }

    public function testTwoUsersCanHaveTheSameCategoryName(): void
    {
        // TODO 8: create two users (different emails), create a category 'Food' for each
        //         and assert that the two ids are different (assertNotSame)
        $anaId = $this->createUser('ana@example.com');
        $bobId = $this->createUser('bob@example.com');

        $anaCategory = $this->createCategory($anaId, 'Food');
        $bobCategory = $this->createCategory($bobId, 'Food');

        $this->assertNotSame($anaCategory, $bobCategory);
    }

    #[DataProvider('invalidAmounts')]
    public function testExpenseAmountMustBePositive(int $amount): void
    {
        $userId = $this->createUser();
        $categoryId = $this->createCategory($userId);

        // TODO 9: expect a PDOException, then create an expense with amount 0
        $this->expectException(PDOException::class);
        $this->createExpense($userId, $categoryId, $amount);
    }

    public static function invalidAmounts(): array
    {
        return [
            'zero' => [0],
            'negative' => [-100],
        ];
    }

    public function testExpenseCannotUseAnotherUsersCategory(): void
    {
        $ana = $this->createUser('ana@example.com');
        $bob = $this->createUser('bob@example.com');
        $bobsCategory = $this->createCategory($bob);

        // TODO 10: expect a PDOException, then try to create an expense
        //          for Ana using Bob's category
        $this->expectException(PDOException::class);
        $this->createExpense($ana, $bobsCategory);
    }

    public function testDeletingAUserRemovesTheirData(): void
    {
        $userId = $this->createUser();
        $categoryId = $this->createCategory($userId);
        $this->createExpense($userId, $categoryId);

        // TODO 11: delete the user with SQL (DELETE FROM users WHERE id = ...)
        //          then assert that the tables categories and expenses are empty
        //          hint: $this->pdo->query('SELECT COUNT(*) FROM expenses')->fetchColumn()
        //          and assertEquals(0, ...)
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $userId]);
        
        $expensesCount = $this->pdo->query('SELECT COUNT(*) FROM expenses')->fetchColumn();
        $categoriesCount = $this->pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
        
        $this->assertEquals(0, $expensesCount);
        $this->assertEquals(0, $categoriesCount);
    }

    public function testACategoryWithExpensesCannotBeDeleted(): void
    {
        $userId = $this->createUser();
        $categoryId = $this->createCategory($userId);
        $this->createExpense($userId, $categoryId);

        // TODO 12: expect a PDOException, then delete the category with SQL
        $this->expectException(PDOException::class);

        $stmt = $this->pdo->prepare('DELETE FROM categories WHERE id = :categoryId');
        $stmt->execute(['categoryId' => $categoryId]);
    }
}
