<?php

declare(strict_types=1);

namespace Tests\Core;

use App\Core\Csrf;
use PHPUnit\Framework\TestCase;

class CsrfTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testAcceptsTheSessionToken(): void
    {
        $this->assertTrue(Csrf::isValid(Csrf::token()));
    }

    public function testRejectsAWrongToken(): void
    {
        Csrf::token();
        $valid = Csrf::isValid('wrong-token');
        
        $this->assertFalse($valid);
    }
    
    public function testRejectsNull(): void
    {
        Csrf::token();
        $valid = Csrf::isValid(null);

        $this->assertFalse($valid);

    }
    
    public function testRejectsWhenTheSessionHasNoToken(): void
    {
        $valid = Csrf::isValid('any-token');
        $this->assertFalse($valid);
    }
    
    public function testTokenStaysTheSameInTheSession(): void
    {
        $firstToken = Csrf::token();
        $secondToken = Csrf::token();

        $this->assertSame($firstToken, $secondToken);
    }
}
