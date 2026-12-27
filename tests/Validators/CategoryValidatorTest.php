<?php

declare(strict_types=1);

namespace Tests\Validators;

use App\Validators\CategoryValidator;
use PHPUnit\Framework\TestCase;

class CategoryValidatorTest extends TestCase
{
    public function testValidNameHasNoErrors(): void
    {
        $errors = (new CategoryValidator())->validate('Food');

        $this->assertSame([], $errors);
    }

    public function testEmptyNameIsRejected(): void
    {
        $errors = (new CategoryValidator())->validate('');

        $this->assertContains('Name is required.', $errors);
    }
    
    public function testNameWithFiftyCharactersIsAccepted(): void
    {
        $errors = (new CategoryValidator())->validate(str_repeat('é', 50));

        $this->assertSame([], $errors);
    }

    public function testNameWithFiftyOneCharactersIsRejected(): void
    {
        $errors = (new CategoryValidator())->validate(str_repeat('é', 51));

        $this->assertContains('Name must have at most 50 characters.', $errors);
    }
}
