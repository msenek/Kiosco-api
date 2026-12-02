<?php
declare(strict_types=1);

namespace App\Infrastructure\Services;

use App\Application\Interfaces\ISessionService;

class SessionService implements ISessionService
{
    public function login(int $userId, string $role): void
    {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $userId;
        $_SESSION['role'] = $role;
    }

    public function logout(): void
    {
        $_SESSION = [];

        session_destroy();
    }

    public function getUserId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public function getRole(): ?string
    {
        return $_SESSION['role'] ?? null;
    }
}