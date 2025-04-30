<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250430144546 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Update client table by adding name column and renaming products booleans';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            ALTER TABLE client ADD name VARCHAR(255) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product ADD is_available BOOLEAN DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product ADD has_fast_charging BOOLEAN DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product ADD has_nfc BOOLEAN DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product ADD has_headphone_jack BOOLEAN DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product ADD has_dual_sim BOOLEAN DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product DROP available
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product DROP fast_charging
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product DROP nfc
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product DROP headphone_jack
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product DROP dual_sim
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product RENAME COLUMN release_date TO released_at
        SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE SCHEMA public
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product ADD available BOOLEAN DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product ADD fast_charging BOOLEAN DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product ADD nfc BOOLEAN DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product ADD headphone_jack BOOLEAN DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product ADD dual_sim BOOLEAN DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product DROP is_available
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product DROP has_fast_charging
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product DROP has_nfc
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product DROP has_headphone_jack
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product DROP has_dual_sim
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE product RENAME COLUMN released_at TO release_date
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE client DROP name
        SQL);
    }
}
