<?php

declare(strict_types=1);

namespace App\Validators;

class RegisterValidator
{
    public function validate(string $name, string $email, string $password): array
    {
        $errors = [];

        if ($name === ''){
            $errors[] = 'Name is required.';
        }
        // TODO 7: 'Invalid email.' (use filter_var with FILTER_VALIDATE_EMAIL)
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errors[] = 'Invalid email.';
        }
        // TODO 8: 'Password must have between 8 and 72 characters.' (use strlen;
        //         bcrypt ignores everything after 72 bytes)
        if (strlen($password) < 8 || strlen($password) > 72){
            $errors[] = 'Password must have between 8 and 72 characters.';
        }

        return $errors;
    }
}
