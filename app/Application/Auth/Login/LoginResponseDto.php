<?php
declare(strict_types=1);

namespace App\Application\Auth\Login;

class LoginResponseDto
{
    public int $id = 0;
    public string $name = '';
    public string $email = '';
    public string $role = '';
}