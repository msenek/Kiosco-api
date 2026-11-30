<?php
declare(strict_types=1); 
namespace App\Application\Exceptions;


class ValidationException extends DomainException           // 422
{
    private array $errors;

    public function __construct(array $errors)
    {
        parent::__construct('Validation exception.', 422);
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}