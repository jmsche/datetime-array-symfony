<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250819152649 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add my_entity table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE TABLE my_entity (
              id SERIAL NOT NULL,
              single_date TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL,
              multi_dates JSON DEFAULT '[]' NOT NULL,
              PRIMARY KEY(id)
            )
        SQL);
        $this->addSql('COMMENT ON COLUMN my_entity.single_date IS \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP TABLE my_entity');
    }
}
