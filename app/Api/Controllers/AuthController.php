<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Application\Auth\Login\LoginHandler;
use App\Application\Auth\Login\LoginRequestDto;
use App\Application\Auth\Logout\LogoutHandler;

class AuthController
{
    private LoginHandler $loginHandler;
    private LogoutHandler $logoutHandler;

    public function __construct(
        LoginHandler $loginHandler,
        LogoutHandler $logoutHandler
    ) {
        $this->loginHandler = $loginHandler;
        $this->logoutHandler = $logoutHandler;
    }

    public function login(): void
    {
        $data = read_json_body();

        $request = LoginRequestDto::fromArray($data);
        $response = $this->loginHandler->handle($request);

        json_response($response, 200);
    }

    public function logout(): void
    {
        $this->logoutHandler->handle();

        http_response_code(204);
    }
}