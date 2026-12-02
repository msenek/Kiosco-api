<?php
declare(strict_types=1);

namespace App\Application\Auth\Login;

class LoginRequestDto
{
    public string $email = '';
    public string $password = '';

    public static function fromArray(array $data): self
    {
        $request = new self();

        $request->email = mb_strtolower(trim((string) ($data['email'] ?? '')));
        $request->password = (string) ($data['password'] ?? '');

        return $request;
    }
}