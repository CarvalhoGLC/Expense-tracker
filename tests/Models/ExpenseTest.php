<?php

declare(strict_types=1);

namespace Tests\Models;

use App\Models\Expense;
use PDOException;
use Tests\DatabaseTestCase;

class ExpenseTest extends DatabaseTestCase
{
    private Expense $expenses;

    protected function setUp(): void
    {
        parent::setUp();
        $this->expenses = new Expense($this->pdo);
    }

    // TODO 31: write these tests:
    //
    public function testCreateAndFind()
    {
        $anaId = $this->users->create('Ana', 'ana@example.com', '123456');
        $categoryId = $this->categories->create($anaId, 'Food');
        
        $expenseId = $this->expenses->create($anaId, $categoryId, 'Macarrao', 1250, '2026-01-15');

        $found = $this->expenses->find($expenseId, $anaId);

        $this->assertIsArray($found);
        $this->assertSame('Macarrao', $found['description']);
        $this->assertSame(1250, (int) $found['amount_cents']);
    }
    //   create an expense of 1250 cents; find it; assert description, amount_cents (1250)
    //   and spent_on match what you sent
    //
    public function testFindReturnsFalseForAnotherUsersExpense()
    {
        $anaId = $this->users->create('Ana', 'ana@example.com', '123456');
        $bobId = $this->users->create('Bob', 'bob@example.com', '123456');
        
        $categoryId = $this->categories->create($anaId, 'Food');
        
        $expenseId = $this->expenses->create($anaId, $categoryId, 'Macarrao', 1250, '2026-01-15');

        $found = $this->expenses->find($expenseId, $bobId);

        $this->assertFalse($found);
    }
    //
    public function testUpdateByAnotherUserChangesNothing()
    {
        $anaId = $this->users->create('Ana', 'ana@example.com', '123456');
        $bobId = $this->users->create('Bob', 'bob@example.com', '123456');

        $anaCategoryId = $this->categories->create($anaId, 'Food');
        $bobCategoryId = $this->categories->create($bobId, 'Transport');
        $expenseId = $this->expenses->create($anaId, $anaCategoryId, 'Macarrao', 1250, '2026-01-15');

        // Bob tenta atualizar a despesa da Ana -> deve retornar false
        $updated = $this->expenses->update($expenseId, $bobId, $bobCategoryId, 'Hacked', 9999, '2026-01-16');
        $this->assertFalse($updated);

        // Confirma que a descrição original da Ana não foi alterada
        $found = $this->expenses->find($expenseId, $anaId);
        $this->assertSame('Macarrao', $found['description']);
    }
    //   returns false, and the original description is untouched
    //
    public function testDeleteByAnotherUserChangesNothing()
    {
        $anaId = $this->users->create('Ana', 'ana@example.com', '123456');
        $bobId = $this->users->create('Bob', 'bob@example.com', '123456');

        $categoryId = $this->categories->create($anaId, 'Food');
        $expenseId = $this->expenses->create($anaId, $categoryId, 'Macarrao', 1250, '2026-01-15');

        // Bob tenta apagar a despesa da Ana -> deve retornar false
        $this->assertFalse($this->expenses->delete($expenseId, $bobId));

        // Confirma que a despesa continua existindo para a Ana
        $this->assertIsArray($this->expenses->find($expenseId, $anaId));
    }
    //
    public function testOwnerCanUpdateAndDelete()
    {
        $anaId = $this->users->create('Ana', 'ana@example.com', '123456');
        $foodId = $this->categories->create($anaId, 'Food');
        $marketId = $this->categories->create($anaId, 'Market');

        $expenseId = $this->expenses->create($anaId, $foodId, 'Macarrao', 1250, '2026-01-15');

        // Atualiza e verifica se os dados mudaram
        $this->assertTrue($this->expenses->update($expenseId, $anaId, $marketId, 'Arroz', 2000, '2026-01-20'));
        $found = $this->expenses->find($expenseId, $anaId);
        $this->assertSame('Arroz', $found['description']);
        $this->assertSame(2000, (int) $found['amount_cents']);

        // Apaga e confirma que não existe mais
        $this->assertTrue($this->expenses->delete($expenseId, $anaId));
        $this->assertFalse($this->expenses->find($expenseId, $anaId));
    }
    //
    public function testCannotCreateWithAnotherUsersCategory()
    {
        $anaId = $this->users->create('Ana', 'ana@example.com', '123456');
        $bobId = $this->users->create('Bob', 'bob@example.com', '123456');
        $anaCategoryId = $this->categories->create($anaId, 'Food');

        $this->expectException(PDOException::class);
        $this->expenses->create($bobId, $anaCategoryId, 'Almoco', 1500, '2026-01-15');

    }
    //   expect PDOException (the composite foreign key at work)
    //
    public function testCannotCreateWithZeroOrNegativeAmount()
    {
        // With Zero Amount
        $anaId = $this->users->create('Ana', 'ana@example.com', '123456');
        $categoryId = $this->categories->create($anaId, 'Food');

        $this->expectException(PDOException::class);
        $this->expenses->create($anaId, $categoryId, 'Gratis', 0, '2026-01-15');

        // With Negative Amount
        $anaId = $this->users->create('Ana', 'ana@example.com', '123456');
        $categoryId = $this->categories->create($anaId, 'Food');

        $this->expectException(PDOException::class);
        $this->expenses->create($anaId, $categoryId, 'Negativo', -100, '2026-01-15');

    }
    //   expect PDOException for 0; (a second test for -100)
}
