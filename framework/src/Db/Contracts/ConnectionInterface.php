<?php

namespace Wander\Framework\Db\Contracts;

interface ConnectionInterface
{
    public function getConnection(): mixed;
}
