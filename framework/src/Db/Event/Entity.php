<?php

namespace Wander\Framework\Db\Event;

abstract class Entity
{
    abstract public function setId(int $id): void;

    abstract public function getId(): ?int;
}