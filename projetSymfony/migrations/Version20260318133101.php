<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260318133101 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE article_categorie ADD CONSTRAINT FK_934886107294869C FOREIGN KEY (article_id) REFERENCES article (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE article_categorie ADD CONSTRAINT FK_93488610BCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE article_liste DROP INDEX UNIQ_8B4558E57294869C, ADD INDEX IDX_8B4558E57294869C (article_id)');
        $this->addSql('ALTER TABLE article_liste DROP INDEX UNIQ_8B4558E5E85441D8, ADD INDEX IDX_8B4558E5E85441D8 (liste_id)');
        $this->addSql('ALTER TABLE article_liste ADD CONSTRAINT FK_8B4558E57294869C FOREIGN KEY (article_id) REFERENCES article (id)');
        $this->addSql('ALTER TABLE article_liste ADD CONSTRAINT FK_8B4558E5E85441D8 FOREIGN KEY (liste_id) REFERENCES listecourses (id)');
        $this->addSql('ALTER TABLE article_magasin ADD CONSTRAINT FK_B97D1B9020096AE3 FOREIGN KEY (magasin_id) REFERENCES magasin (id)');
        $this->addSql('ALTER TABLE article_magasin ADD CONSTRAINT FK_B97D1B907294869C FOREIGN KEY (article_id) REFERENCES article (id)');
        $this->addSql('ALTER TABLE user_listecourses ADD CONSTRAINT FK_E12BB4F6A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_listecourses ADD CONSTRAINT FK_E12BB4F6E9C134C0 FOREIGN KEY (listecourses_id) REFERENCES listecourses (id) ON DELETE CASCADE');
        $this->addSql('CREATE UNIQUE INDEX unique_article_par_liste ON article_liste (article_id, liste_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE article_categorie DROP FOREIGN KEY FK_934886107294869C');
        $this->addSql('ALTER TABLE article_categorie DROP FOREIGN KEY FK_93488610BCF5E72D');
        $this->addSql('ALTER TABLE article_liste DROP INDEX IDX_8B4558E57294869C, ADD UNIQUE INDEX UNIQ_8B4558E57294869C (article_id)');
        $this->addSql('ALTER TABLE article_liste DROP INDEX IDX_8B4558E5E85441D8, ADD UNIQUE INDEX UNIQ_8B4558E5E85441D8 (liste_id)');
        $this->addSql('ALTER TABLE article_liste DROP FOREIGN KEY FK_8B4558E57294869C');
        $this->addSql('ALTER TABLE article_liste DROP FOREIGN KEY FK_8B4558E5E85441D8');
        $this->addSql('ALTER TABLE article_magasin DROP FOREIGN KEY FK_B97D1B9020096AE3');
        $this->addSql('ALTER TABLE article_magasin DROP FOREIGN KEY FK_B97D1B907294869C');
        $this->addSql('ALTER TABLE user_listecourses DROP FOREIGN KEY FK_E12BB4F6A76ED395');
        $this->addSql('ALTER TABLE user_listecourses DROP FOREIGN KEY FK_E12BB4F6E9C134C0');
    }
}
