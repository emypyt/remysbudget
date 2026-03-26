<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260326171504 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE article_liste ADD magasin_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE article_liste ADD CONSTRAINT FK_8B4558E520096AE3 FOREIGN KEY (magasin_id) REFERENCES magasin (id)');
        $this->addSql('CREATE INDEX IDX_8B4558E520096AE3 ON article_liste (magasin_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE article_liste DROP FOREIGN KEY FK_8B4558E520096AE3');
        $this->addSql('DROP INDEX IDX_8B4558E520096AE3 ON article_liste');
        $this->addSql('ALTER TABLE article_liste DROP magasin_id');
    }
}
