<?php
declare(strict_types=1);

namespace App\Application\Auth\Login;

use App\Application\Exceptions\ValidationException;

class LoginValidator
{
    public function validate(LoginRequestDto $request): void
    {
        $errors = [];

        if ($request->email === '') {
            $errors[] = 'The mail is obligatory';
        }

        if ($request->password === '') {
            $errors[] = 'The password is obligatory';
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
        }
    }
}