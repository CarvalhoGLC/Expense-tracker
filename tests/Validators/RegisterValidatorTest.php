<?php

declare(strict_types=1);

namespace Tests\Validators;

use App\Validators\RegisterValidator;
use PHPUnit\Framework\TestCase;

class RegisterValidatorTest extends TestCase
{
    private RegisterValidator $registerValidator;

    protected function setUp(): void
    {
	    parent::setUp();
        $this->registerValidator = new RegisterValidator();
    }

    public function testEmptyNameIsRejected(): void
    {
        $errors = $this->registerValidator->validate('', 'ana@example.com', 'secret123');

        $this->assertContains('Name is required.', $errors);
    }

    public function testInvalidEmailIsRejected(): void
    {
        $errors = $this->registerValidator->validate('Ana', 'ana', 'secret123');

        $this->assertContains('Invalid email.', $errors);
    }

    public function testLongPasswordIsRejected(): void
    {
        $errors = $this->registerValidator->validate('Ana', 'ana@example.com', str_repeat('a', 73));

        $this->assertContains('Password must have between 8 and 72 characters.', $errors);
    }
    
    public function testValidDataHasNoErrors(): void
    {
        $errors = $this->registerValidator->validate('Ana', 'ana@example.com', 'secret123');

        $this->assertSame([], $errors);
    }

    public function testShortPasswordIsRejected(): void
    {
        $errors = $this->registerValidator->validate('Ana', 'ana@example.com', '1234567');

        $this->assertContains('Password must have between 8 and 72 characters.', $errors);
    }
}
