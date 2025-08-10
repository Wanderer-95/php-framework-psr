<?php

namespace Wander\Framework\Db\Event;

use Doctrine\DBAL\Connection;
use Psr\EventDispatcher\EventDispatcherInterface;

class EntityService
{
    public function __construct(
        private Connection $connection,
        private EventDispatcherInterface $dispatcher
    )
    {
    }

    public function save(Entity $entity): int
    {
        $id = $this->connection->lastInsertId();
        $entity->setId($id);
        $this->dispatcher->dispatch(new EntityPersist($entity));
        return $id;
    }

    public function getConnection(): Connection
    {
        return $this->connection;
    }
}