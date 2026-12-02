<?php
declare(strict_types=1);

namespace App\Application\Auth\Login;

use App\Application\Exceptions\UnauthorizedException;
use App\Application\Interfaces\IUserRepository;
use App\Application\Interfaces\ISessionService;

class LoginHandler
{
    private IUserRepository $userRepository;
    private ISessionService $sessionService;
    private LoginValidator $validator;

    public function __construct(
        IUserRepository $userRepository,
        LoginValidator $validator,
        ISessionService $sessionService
    ) {
        $this->userRepository = $userRepository;
        $this->sessionService = $sessionService;
        $this->validator = $validator;
    }

    public function handle(LoginRequestDto $request): LoginResponseDto
    {
         $this->validator->validate($request);

        $user = $this->userRepository->getUserByEmail($request->email);

        if ($user === null) {
            throw new UnauthorizedException('Invalid credentials.');
        }

        if (!password_verify($request->password, $user->passwordHash)) {
            throw new UnauthorizedException('Invalid credentials.');
        }


        if ($user->id === null) {
            throw new \LogicException('User ID cannot be null.');
        }

        $this->sessionService->login($user->id, $user->role);

        $response = new LoginResponseDto();
        $response->id = $user->id;
        $response->name = $user->name;
        $response->email = $user->email;
        $response->role = $user->role;
        return $response;
    }
}