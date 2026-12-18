<?php

declare(strict_types=1);

namespace Tests\Models;

use App\Models\User;
use PDOException;
use Tests\DatabaseTestCase;

class UserTest extends DatabaseTestCase
{
    private User $users;

    protected function setUp(): void
    {
        parent::setUp();                      // builds $this->pdo and loads the schema
        $this->users = new User($this->pdo);
    }

    public function testCreateReturnsTheNewId(): void
    {
        // TODO 16: create a user and assert that the returned id is greater than 0
        //          hint: assertGreaterThan(0, ...)
        $userId = $this->users->create('Ana', 'ana@example.com', '123456');

        $this->assertGreaterThan(0, $userId);
    }

    public function testFindByEmailReturnsFalseWhenMissing(): void
    {
        // TODO 17: assert that findByEmail('nobody@example.com') is false (assertFalse)
        $email = $this->users->findByEmail('nobody@example.com');

        $this->assertFalse($email);
    }

    public function testPasswordIsStoredHashed(): void
    {
        // TODO 18: create a user with the password 'secret123', find it by email
        //          and assert that password_hash is NOT 'secret123' (assertNotSame)
        //          and that password_verify('secret123', hash) is true
        $this->users->create('Ana', 'ana@example.com', 'secret123');
        $user = $this->users->findByEmail('ana@example.com');
        
        $this->assertNotSame('secret123', $user['password_hash']);
        
        $this->assertTrue(password_verify('secret123', $user['password_hash']));
    }

    public function testDuplicateEmailThrows(): void
    {
        // TODO 19: create a user, then expect a PDOException and create another
        //          with the same email
        $this->users->create('Ana', 'ana@example.com', '123456');

        $this->expectException(PDOException::class);

        $this->users->create('Bob', 'ana@example.com', '2345678');
    }

    public function testAuthenticate(): void
    {
        // TODO 20: create a user, then assert three things:
        //          - the right password returns an array (assertIsArray)
        //          - a wrong password returns false
        //          - an unknown email returns false
        $this->users->create('Ana', 'ana@example.com', '123456');

        $this->assertIsArray($this->users->authenticate('ana@example.com', '123456'));
        
        $this->assertFalse($this->users->authenticate('ana@example.com', 'senha-errada'));
        
        $this->assertFalse($this->users->authenticate('bob@example.com', '123456'));
    }
}
