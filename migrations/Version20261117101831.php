<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261117101831 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE condidature (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE candidature ADD relation_id INT NOT NULL');
        $this->addSql('ALTER TABLE candidature ADD CONSTRAINT FK_E33BD3B83256915B FOREIGN KEY (relation_id) REFERENCES job (id)');
        $this->addSql('CREATE INDEX IDX_E33BD3B83256915B ON candidature (relation_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE condidature');
        $this->addSql('ALTER TABLE candidature DROP FOREIGN KEY FK_E33BD3B83256915B');
        $this->addSql('DROP INDEX IDX_E33BD3B83256915B ON candidature');
        $this->addSql('ALTER TABLE candidature DROP relation_id');
    }
}
