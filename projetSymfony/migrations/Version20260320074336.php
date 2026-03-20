<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260320074336 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX unique_article_par_liste ON article_liste');
        $this->addSql('ALTER TABLE article_magasin DROP INDEX UNIQ_B97D1B9020096AE3, ADD INDEX IDX_B97D1B9020096AE3 (magasin_id)');
        $this->addSql('ALTER TABLE article_magasin DROP INDEX UNIQ_B97D1B907294869C, ADD INDEX IDX_B97D1B907294869C (article_id)');
        $this->addSql('ALTER TABLE magasin CHANGE adresse adresse VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE UNIQUE INDEX unique_article_par_liste ON article_liste (article_id, liste_id)');
        $this->addSql('ALTER TABLE article_magasin DROP INDEX IDX_B97D1B9020096AE3, ADD UNIQUE INDEX UNIQ_B97D1B9020096AE3 (magasin_id)');
        $this->addSql('ALTER TABLE article_magasin DROP INDEX IDX_B97D1B907294869C, ADD UNIQUE INDEX UNIQ_B97D1B907294869C (article_id)');
        $this->addSql('ALTER TABLE magasin CHANGE adresse adresse VARCHAR(255) DEFAULT NULL');
    }
}
