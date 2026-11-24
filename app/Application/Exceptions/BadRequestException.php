<?php
declare(strict_types=1); 
namespace App\Application\Exceptions;


class BadRequestException extends DomainException           // 400
{
    public function __construct(string $message = 'Solicitud inválida.')
    {
        parent::__construct($message, 400);
    }
}