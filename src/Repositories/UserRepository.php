<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use PDO;

class UserRepository
{
    public function __construct(private PDO $pdo) {}

    public function findByUsernameOrEmail(string $identifier): ?User
    {
        $sql = "SELECT id, username, email, password_hash, created_at 
                FROM users 
                WHERE username = :username OR email = :email 
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':username' => $identifier,
            ':email'    => $identifier,
        ]);
        $data = $stmt->fetch();

        return $data ? User::fromArray($data) : null;
    }
    public function findById(int $id): ?User
    {
        $sql = "SELECT id, username, email, password_hash, created_at 
                FROM users 
                WHERE id = :id 
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch();

        return $data ? User::fromArray($data) : null;
    }
}