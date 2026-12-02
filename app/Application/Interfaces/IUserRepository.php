<?php
declare(strict_types=1);

namespace App\Application\Interfaces;

use App\Domain\Entities\User;

interface IUserRepository
{
    public function getUserByEmail(string $email): ?User;
}