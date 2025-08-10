<?php

namespace Wander\Framework\Db\Contracts;

interface ConnectionFactoryInterface
{
    public function register(string $driver, string $class): void;

    public function create(string $driver, array $connectionParams);
}
