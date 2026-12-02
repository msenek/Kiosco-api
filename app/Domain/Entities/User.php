<?php
declare(strict_types=1);

namespace App\Domain\Entities;

class User
{
    public ?int $id = null;
    public string $name = '';
    public string $email = '';
    public string $passwordHash = '';
    public string $role = '';
}