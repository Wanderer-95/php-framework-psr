<?php

namespace Wander\Framework\Console\Commands;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Wander\Framework\Console\Contracts\CommandInterface;

class MigrateCommand implements CommandInterface
{
    private string $name = 'migrate';

    private const string MIGRATIONS_TABLE = 'migrations';

    public function __construct(
        private Connection $connection,
        private string $migrationsPath
    ) {}

    public function execute(array $parameters = []): int
    {
        try {
            $this->createMigrations();

            //$this->connection->beginTransaction();

            $appliedMigrations = $this->getAppliedMigrations();

            $migrationFiles = $this->getMigrationFiles();

            $migrationsToApply = array_values(array_diff($migrationFiles, $appliedMigrations));

            $dbalSchema = new Schema();

            foreach ($migrationsToApply as $migrationPath) {
                $migrationInstance = require $this->migrationsPath . $migrationPath;
                $migrationInstance->up($dbalSchema);
                $this->addMigration($migrationPath);
            }

            $sqlArray = $dbalSchema->toSql($this->connection->getDatabasePlatform());

            foreach ($sqlArray as $sql) {
                $this->connection->executeQuery($sql);
            }

            //$this->connection->commit();

            return 0;
        } catch (\Exception $e) {
            //$this->connection->rollBack();
            throw $e;
        }
    }

    private function addMigration(string $migration): void
    {
        $queryBuilder = $this->connection->createQueryBuilder();
        $queryBuilder->insert(self::MIGRATIONS_TABLE)
            ->values(['migration' => ':migration'])
            ->setParameter('migration', $migration)
            ->executeQuery();
    }

    private function createMigrations(): void
    {
        $schemaManager = $this->connection->createSchemaManager();

        if (! $schemaManager->tableExists('migrations')) {
            $schema = new Schema;
            $migrations = $schema->createTable(self::MIGRATIONS_TABLE);
            $migrations->addColumn('id', Types::INTEGER, ['unsigned' => true, 'autoincrement' => true]);
            $migrations->addColumn('migration', Types::STRING, ['length' => 255]);
            $migrations->addColumn('created_at', Types::DATETIME_IMMUTABLE, ['default' => 'CURRENT_TIMESTAMP']);
            $migrations->setPrimaryKey(['id']);
            $sqlArr = $schema->toSql($this->connection->getDatabasePlatform());
            $this->connection->executeQuery($sqlArr[0]);
            echo 'Table created: '.self::MIGRATIONS_TABLE.PHP_EOL;
        } else {
            echo 'Table already exists: '.self::MIGRATIONS_TABLE.PHP_EOL;
        }
    }

    private function getAppliedMigrations(): array
    {
        $queryBuilder = $this->connection->createQueryBuilder();

        return $queryBuilder->select('migration')
            ->from('migrations')
            ->executeQuery()
            ->fetchFirstColumn();
    }

    private function getMigrationFiles(): array
    {
        $migrationFiles = scandir($this->migrationsPath);

        return array_values(array_filter($migrationFiles, function ($file): bool {
            return !in_array($file, ['.', '..'], true);
        }));
    }
}
