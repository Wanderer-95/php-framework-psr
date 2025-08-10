<?php

namespace App\Entities;

use Wander\Framework\Authentication\Contracts\AuthUserInterface;
use Wander\Framework\Db\Event\Entity;

class User extends Entity implements AuthUserInterface
{
    public function __construct(
        private string $email,
        private string $password,
        private ?string $name,
        private ?int $id,
        private ?\DateTimeImmutable $createdAt,
    )
    {
    }

    public static function create(string $email, string $password, ?string $name, ?\DateTimeImmutable $createdAt = null, ?int $id = null): User
    {
        return new static($email, $password, $name, $id, $createdAt ?? new \DateTimeImmutable());
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return \DateTimeImmutable|null
     */
    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    /**
     * @param int $id
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getName(): ?string
    {
        return $this->name;
    }
}
