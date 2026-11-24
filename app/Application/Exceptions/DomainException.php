<?php
declare(strict_types=1);

namespace App\Application\Exceptions;

use Exception;

class DomainException extends Exception
{
    private int $statusCode;

    public function __construct(string $message, int $statusCode = 400)
    {
        parent::__construct($message);
        $this->statusCode = $statusCode;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}