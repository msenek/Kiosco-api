<?php
declare(strict_types=1); 
namespace App\Application\Exceptions;

class NotFoundException extends DomainException        // 404
{
    public function __construct(string $message = 'Recurso no encontrado.')
    {
        parent::__construct($message, 404);
    }
}

