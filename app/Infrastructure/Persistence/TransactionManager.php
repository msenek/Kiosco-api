<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Interfaces\ITransactionManager;
use PDO;
use Throwable;

class TransactionManager implements ITransactionManager
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function run(callable $work): mixed
    {
        $this->pdo->beginTransaction();

        try {
            $result = $work();

            $this->pdo->commit();

            return $result;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}