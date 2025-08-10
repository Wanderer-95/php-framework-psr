<?php

namespace Wander\Framework\Db\Event;

use Wander\Framework\Event\Event;

class EntityPersist extends Event
{
    public function __construct(private Entity $entity)
    {
    }

    public function getEntity(): Entity
    {
        return $this->entity;
    }
}