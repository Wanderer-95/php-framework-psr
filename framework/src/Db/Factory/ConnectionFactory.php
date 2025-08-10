<?php

namespace Wander\Framework\Db\Factory;

use Wander\Framework\Db\Contracts\ConnectionFactoryInterface;
use Wander\Framework\Db\Contracts\ConnectionInterface;

class ConnectionFactory implements ConnectionFactoryInterface
{
    private array $drivers = [];

    public function register(string $driver, string $class): void
    {
        $this->drivers[$driver] = $class;
    }

    public function create(string $driver, array $connectionParams): ConnectionInterface
    {
        if (! isset($this->drivers[$driver])) {
            throw new \InvalidArgumentException("Unsupported driver [$driver]");
        }

        return new $this->drivers[$driver]($connectionParams);
    }
}
