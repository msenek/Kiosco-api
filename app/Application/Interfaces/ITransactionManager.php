<?php
declare(strict_types=1);

namespace App\Application\Interfaces;

interface ITransactionManager
{
    public function run(callable $work): mixed;
}