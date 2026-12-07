<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261207103229 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE category (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(80) NOT NULL, color VARCHAR(7) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE coaster_category (coaster_id INT NOT NULL, category_id INT NOT NULL, INDEX IDX_C69E1710216303C (coaster_id), INDEX IDX_C69E171012469DE2 (category_id), PRIMARY KEY (coaster_id, category_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE park (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(80) NOT NULL, country VARCHAR(2) NOT NULL, opening_year INT DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE coaster_category ADD CONSTRAINT FK_C69E1710216303C FOREIGN KEY (coaster_id) REFERENCES coaster (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE coaster_category ADD CONSTRAINT FK_C69E171012469DE2 FOREIGN KEY (category_id) REFERENCES category (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE coaster ADD park_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE coaster ADD CONSTRAINT FK_F6312A7844990C25 FOREIGN KEY (park_id) REFERENCES park (id)');
        $this->addSql('CREATE INDEX IDX_F6312A7844990C25 ON coaster (park_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE coaster_category DROP FOREIGN KEY FK_C69E1710216303C');
        $this->addSql('ALTER TABLE coaster_category DROP FOREIGN KEY FK_C69E171012469DE2');
        $this->addSql('DROP TABLE category');
        $this->addSql('DROP TABLE coaster_category');
        $this->addSql('DROP TABLE park');
        $this->addSql('ALTER TABLE coaster DROP FOREIGN KEY FK_F6312A7844990C25');
        $this->addSql('DROP INDEX IDX_F6312A7844990C25 ON coaster');
        $this->addSql('ALTER TABLE coaster DROP park_id');
    }
}
