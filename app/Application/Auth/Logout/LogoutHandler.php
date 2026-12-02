<?php
declare(strict_types=1);

namespace App\Application\Auth\Logout;

use App\Application\Interfaces\ISessionService;

class LogoutHandler
{
    private ISessionService $sessionService;

    public function __construct(ISessionService $sessionService)
    {
        $this->sessionService = $sessionService;
    }

    public function handle(): void
    {
        $this->sessionService->logout();
    }
}