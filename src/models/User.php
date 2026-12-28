<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final class User
{
    public function __construct(
        private ?int $id,
        private string $email,
        private string $passwordHash,
        private string $permission = 'member',
        private ?DateTimeImmutable $createdAt = null,
        private ?DateTimeImmutable $updatedAt = null,
        private bool $isChairperson = false,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getPermission(): string
    {
        return $this->permission;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function isAdmin(): bool
    {
        return $this->permission === 'admin';
    }

    public function isChairperson(): bool
    {
        return $this->permission === 'chairperson' || $this->isChairperson;
    }
}
