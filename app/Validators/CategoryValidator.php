<?php

declare(strict_types=1);

namespace App\Validators;

class CategoryValidator
{
    public function validate(string $name): array
    {
        $errors = [];

        if ($name === ''){
            $errors[] = 'Name is required.';
        }

        if (mb_strlen($name) > 50){
            $errors[] = 'Name must have at most 50 characters.';
        }

        return $errors;
    }
}
