<?php

namespace App\Listeners;

use Wander\Framework\Db\Event\EntityPersist;

class HandleEntityPersistListener
{
    public function __invoke(EntityPersist $entity): void
    {
    }
}