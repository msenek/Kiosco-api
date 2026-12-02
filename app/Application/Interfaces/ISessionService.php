<?php
declare(strict_types=1);

namespace App\Application\Interfaces;
interface ISessionService
{
    public function login(int $userId, string $role): void;

    public function logout(): void;

    public function getUserId(): ?int;

    public function getRole(): ?string;
}