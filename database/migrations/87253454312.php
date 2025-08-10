<?php

use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;

return new class
{
    public function up(Schema $schema): void
    {
        $migrations = $schema->createTable('users');
        $migrations->addColumn('id', Types::INTEGER, ['unsigned' => true, 'autoincrement' => true]);
        $migrations->addColumn('name', Types::STRING, ['length' => 255, 'default' => null]);
        $migrations->addColumn('email', Types::TEXT);
        $migrations->addColumn('password', Types::TEXT);
        $migrations->addColumn('created_at', Types::DATETIME_IMMUTABLE, [
            'default' => 'CURRENT_TIMESTAMP'
        ]);
        $migrations->setPrimaryKey(['id']);
    }

    public function down(): void
    {

    }
};
