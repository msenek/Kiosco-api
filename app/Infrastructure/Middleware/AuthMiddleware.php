<?php
declare(strict_types=1);

namespace App\Infrastructure\Middleware;

use App\Application\Exceptions\ForbiddenException;
use App\Application\Interfaces\ISessionService;
use App\Application\Exceptions\UnauthorizedException;

class AuthMiddleware
{
    private ISessionService $sessionService;

    public function __construct(ISessionService $sessionService)
    {
        $this->sessionService = $sessionService;
    }

    public function requireLogin(): int
    {
        $userId = $this->sessionService->getUserId();

        if ($userId === null) {
            throw new UnauthorizedException('You must be logged in.');
        }
    
        return $userId;
    }


    public function requireRole(string $role): void
    {
        
        $this->requireLogin();

        
        $userRole = $this->sessionService->getRole();


        if ($userRole !== $role) {
            throw new ForbiddenException('You do not have permission.');
        }

    }

    public function currentRole(): string
{
    $role = $this->sessionService->getRole();

    if ($role === null) {
        throw new UnauthorizedException('You must be logged in.');
    }

    return $role;
}
}