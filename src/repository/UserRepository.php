<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;
use DateTimeImmutable;
use PDO;

final class UserRepository
{
    public function __construct(
        private PDO $pdo
    ) {
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, email, password_hash, permission, created_at, updated_at
             FROM users
             WHERE LOWER(email) = LOWER(:email)
             LIMIT 1'
        );

        $stmt->execute(['email' => trim($email)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, email, password_hash, permission, created_at, updated_at
             FROM users
             WHERE id = :id
             LIMIT 1'
        );

        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function create(User $user): User
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (email, password_hash, permission)
             VALUES (:email, :password_hash, :permission)
             RETURNING id, created_at, updated_at'
        );

        $stmt->execute([
            'email' => mb_strtolower(trim($user->getEmail())),
            'password_hash' => $user->getPasswordHash(),
            'permission' => $user->getPermission(),
        ]);

        $inserted = $stmt->fetch(PDO::FETCH_ASSOC);

        return new User(
            id: (int) $inserted['id'],
            email: mb_strtolower(trim($user->getEmail())),
            passwordHash: $user->getPasswordHash(),
            permission: $user->getPermission(),
            createdAt: new DateTimeImmutable($inserted['created_at']),
            updatedAt: new DateTimeImmutable($inserted['updated_at']),
        );
    }

    /**
     * Mapuje surowy wiersz z PostgreSQL na encję App\Model\User.
     *
     * @param array<string, mixed> $row
     */
    private function hydrate(array $row): User
    {
        return new User(
            id: (int) $row['id'],
            email: (string) $row['email'],
            passwordHash: (string) $row['password_hash'],
            permission: (string) $row['permission'],
            createdAt: new DateTimeImmutable((string) $row['created_at']),
            updatedAt: new DateTimeImmutable((string) $row['updated_at']),
        );
    }
}