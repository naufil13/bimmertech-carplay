<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240101000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create software_version table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE software_version (id INT NOT NULL AUTO_INCREMENT, name VARCHAR(100) NOT NULL, system_version VARCHAR(100) NOT NULL, hw_type VARCHAR(10) NOT NULL, is_lci TINYINT(1) NOT NULL DEFAULT 0, st_link VARCHAR(500) NOT NULL DEFAULT \'\', gd_link VARCHAR(500) NOT NULL DEFAULT \'\', legacy_link VARCHAR(500) NOT NULL DEFAULT \'\', is_latest TINYINT(1) NOT NULL DEFAULT 0, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
        $this->addSql('CREATE UNIQUE INDEX uniq_version_hw_lci ON software_version (system_version, hw_type, is_lci)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE software_version');
    }
}