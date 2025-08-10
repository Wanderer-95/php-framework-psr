<?php

use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;

return new class
{
    public function up(Schema $schema): void
    {
        $migrations = $schema->createTable('posts');
        $migrations->addColumn('id', Types::INTEGER, ['unsigned' => true, 'autoincrement' => true]);
        $migrations->addColumn('title', Types::STRING, ['length' => 255]);
        $migrations->addColumn('body', Types::TEXT);
        $migrations->addColumn('created_at', Types::DATETIME_IMMUTABLE, [
            'default' => 'CURRENT_TIMESTAMP'
        ]);
        $migrations->setPrimaryKey(['id']);
    }

    public function down(): void
    {

    }
};
