<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250430130427 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'create product table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE TABLE product (id SERIAL NOT NULL, name VARCHAR(255) DEFAULT NULL, brand VARCHAR(255) DEFAULT NULL, model VARCHAR(255) DEFAULT NULL, release_date TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, description TEXT DEFAULT NULL, color VARCHAR(255) DEFAULT NULL, price INT DEFAULT NULL, available BOOLEAN DEFAULT NULL, operating_system VARCHAR(255) DEFAULT NULL, processor VARCHAR(255) DEFAULT NULL, ram VARCHAR(255) DEFAULT NULL, storage VARCHAR(255) DEFAULT NULL, screen_size VARCHAR(255) DEFAULT NULL, images TEXT DEFAULT NULL, battery_capacity VARCHAR(255) DEFAULT NULL, fast_charging BOOLEAN DEFAULT NULL, wifi VARCHAR(255) DEFAULT NULL, bluetooth VARCHAR(255) DEFAULT NULL, nfc BOOLEAN DEFAULT NULL, usb_port VARCHAR(255) DEFAULT NULL, headphone_jack BOOLEAN DEFAULT NULL, dual_sim BOOLEAN DEFAULT NULL, height VARCHAR(255) DEFAULT NULL, width VARCHAR(255) DEFAULT NULL, weight VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id))
        SQL);
        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN product.release_date IS '(DC2Type:datetime_immutable)'
        SQL);
        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN product.images IS '(DC2Type:array)'
        SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE SCHEMA public
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE product
        SQL);
    }
}
