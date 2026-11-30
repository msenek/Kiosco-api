<?php
declare(strict_types=1); 
namespace App\Application\Exceptions;

class NotFoundException extends DomainException        // 404
{
    public function __construct(string $message = 'Not found.')
    {
        parent::__construct($message, 404);
    }
}

