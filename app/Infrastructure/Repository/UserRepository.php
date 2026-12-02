<?php
declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Application\Interfaces\IUserRepository;
use App\Domain\Entities\User;
use PDO;

class UserRepository implements IUserRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getUserByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);

        $row = $stmt->fetch();

    if ($row === false) {
        return null;
    }

    $user = new User();
    $user->id = (int) $row['id'];
    $user->name = $row['name'];
    $user->email = $row['email'];
    $user->passwordHash = $row['password_hash'];
    $user->role = $row['role'];

    return $user;

    }
 


}