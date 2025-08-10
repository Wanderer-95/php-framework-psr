<?php

namespace App\Entities;

use Wander\Framework\Db\Event\Entity;

class Post extends Entity
{
    public function __construct(
        private string $title,
        private string $body,
        private ?int $id,
        private ?\DateTimeImmutable $createdAt,
    )
    {
    }

    public static function create(string $title, string $body, ?int $id = null, ?\DateTimeImmutable $createdAt = null): Post
    {
        return new static($title, $body, $id, $createdAt ?? new \DateTimeImmutable());
    }

    /**
     * @return string
     */
    public function getBody(): string
    {
        return $this->body;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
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
}
