<?php

namespace Wander\Framework\Console\Commands;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Wander\Framework\Console\Contracts\CommandInterface;

class MigrationCommand implements CommandInterface
{
    private string $name = 'migration';

    public function __construct(
        private Connection $connection,
        private string     $migrationsPath
    )
    {
    }

    public function execute(array $parameters = []): int
    {
        try {
            $this->connection->beginTransaction();

            $this->connection->commit();

            return 0;
        } catch (\Exception $e) {
            $this->connection->rollBack();
            throw $e;
        }
    }
}
