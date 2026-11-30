<?php
namespace App\Application\Exceptions;

class BusinessRuleException extends DomainException   // 422
{
    public function __construct(string $message)
    {
        parent::__construct($message, 422);
    }
}