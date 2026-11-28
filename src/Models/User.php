<?php
declare(strict_types=1);

namespace App\Models;

class User
{
    public function __construct(
        public readonly int $id,
        public readonly string $username,
        public readonly string $email,
        public readonly string $passwordHash,
        public readonly ?string $createdAt = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            username: $data['username'],
            email: $data['email'],
            passwordHash: $data['password_hash'],
            createdAt: $data['created_at'] ?? null
        );
    }
}