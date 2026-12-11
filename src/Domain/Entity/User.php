<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use DateTimeImmutable;
use DomainException;

class User
{
    private string $id;
    private string $email;
    private string $name;
    private bool $isBlocked;
    private DateTimeImmutable $createdAt;

    private function __construct(
        string $id,
        string $email,
        string $name,
    ) {
        $this->setEmail($email);
        $this->setName($name);

        $this->id = $id;
        $this->isBlocked = false;
        $this->createdAt = new DateTimeImmutable();
    }

    public static function register(string $id, string $email, string $name): self
    {
        return new self($id, $email, $name);
    }

    public function block(): void
    {
        if ($this->isBlocked) {
            throw new DomainException('Пользователь уже заблокирован.');
        }

        $this->isBlocked = true;
    }

    public function unblock(): void
    {
        if (!$this->isBlocked) {
            throw new DomainException('Пользователь не заблокирован.');
        }

        $this->isBlocked = false;
    }

    public function changeName(string $newName): void
    {
        $this->setName($newName);
    }

    public function canPlaceOrders(): bool
    {
        return !$this->isBlocked;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isBlocked(): bool
    {
        return $this->isBlocked;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    private function setEmail(string $email): void
    {
        $normalized = mb_strtolower(trim($email));

        if (!filter_var($normalized, FILTER_VALIDATE_EMAIL)) {
            throw new DomainException('Некорректный email пользователя.');
        }

        $this->email = $normalized;
    }

    private function setName(string $name): void
    {
        $trimmed = trim($name);

        if ($trimmed === '') {
            throw new DomainException('Имя пользователя не может быть пустым.');
        }

        $this->name = $trimmed;
    }
}
