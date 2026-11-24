<?php
declare(strict_types=1); 
namespace App\Application\Exceptions;


class UnauthorizedException extends DomainException         // 401
{
    public function __construct(string $message = 'No autenticado.')
    {
        parent::__construct($message, 401);
    }
}