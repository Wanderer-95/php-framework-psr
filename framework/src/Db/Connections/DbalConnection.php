<?php

namespace Wander\Framework\Db\Connections;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Schema\Schema;
use Wander\Framework\Db\Contracts\ConnectionInterface;

class DbalConnection implements ConnectionInterface
{
    public function __construct(
        private array $connectionParams
    ) {}

    public function getConnection(): Connection
    {
        return DriverManager::getConnection($this->connectionParams);
    }
}
