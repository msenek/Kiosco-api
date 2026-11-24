<?php
declare(strict_types=1); 
namespace App\Application\Exceptions;

class ForbiddenException extends DomainException            // 403
{
    public function __construct(string $message = 'No tenés permiso para realizar esta acción.')
    {
        parent::__construct($message, 403);
    }
}
