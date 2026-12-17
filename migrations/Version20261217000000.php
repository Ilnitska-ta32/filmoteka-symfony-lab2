<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261217000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create users, genres and films tables with a Genre-Film relationship';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE users (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_1483A5E9E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE genres (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(80) NOT NULL, description LONGTEXT DEFAULT NULL, UNIQUE INDEX UNIQ_8F7A5B1E5E237E06 (name), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE films (id INT AUTO_INCREMENT NOT NULL, genre_id INT NOT NULL, title VARCHAR(180) NOT NULL, director VARCHAR(120) NOT NULL, year INT NOT NULL, description LONGTEXT DEFAULT NULL, rating DOUBLE PRECISION DEFAULT NULL, poster_url VARCHAR(500) DEFAULT NULL, available TINYINT(1) NOT NULL, INDEX IDX_7A0B5A6E4296D31F (genre_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE films ADD CONSTRAINT FK_7A0B5A6E4296D31F FOREIGN KEY (genre_id) REFERENCES genres (id) ON DELETE RESTRICT');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE films DROP FOREIGN KEY FK_7A0B5A6E4296D31F');
        $this->addSql('DROP TABLE films');
        $this->addSql('DROP TABLE genres');
        $this->addSql('DROP TABLE users');
    }
}
