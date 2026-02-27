<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260227161231 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE article (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, image VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE article_categorie (article_id INT NOT NULL, categorie_id INT NOT NULL, INDEX IDX_934886107294869C (article_id), INDEX IDX_93488610BCF5E72D (categorie_id), PRIMARY KEY (article_id, categorie_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE article_liste (id INT AUTO_INCREMENT NOT NULL, quantite INT NOT NULL, achete TINYINT NOT NULL, article_id INT NOT NULL, liste_id INT NOT NULL, UNIQUE INDEX UNIQ_8B4558E57294869C (article_id), UNIQUE INDEX UNIQ_8B4558E5E85441D8 (liste_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE article_magasin (id INT AUTO_INCREMENT NOT NULL, prix DOUBLE PRECISION NOT NULL, magasin_id INT NOT NULL, article_id INT NOT NULL, UNIQUE INDEX UNIQ_B97D1B9020096AE3 (magasin_id), UNIQUE INDEX UNIQ_B97D1B907294869C (article_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE categorie (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE listecourses (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE magasin (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, adresse VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, pseudo VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, email VARCHAR(50) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_PSEUDO (pseudo), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user_listecourses (user_id INT NOT NULL, listecourses_id INT NOT NULL, INDEX IDX_E12BB4F6A76ED395 (user_id), INDEX IDX_E12BB4F6E9C134C0 (listecourses_id), PRIMARY KEY (user_id, listecourses_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE article_categorie ADD CONSTRAINT FK_934886107294869C FOREIGN KEY (article_id) REFERENCES article (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE article_categorie ADD CONSTRAINT FK_93488610BCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE article_liste ADD CONSTRAINT FK_8B4558E57294869C FOREIGN KEY (article_id) REFERENCES article (id)');
        $this->addSql('ALTER TABLE article_liste ADD CONSTRAINT FK_8B4558E5E85441D8 FOREIGN KEY (liste_id) REFERENCES listecourses (id)');
        $this->addSql('ALTER TABLE article_magasin ADD CONSTRAINT FK_B97D1B9020096AE3 FOREIGN KEY (magasin_id) REFERENCES magasin (id)');
        $this->addSql('ALTER TABLE article_magasin ADD CONSTRAINT FK_B97D1B907294869C FOREIGN KEY (article_id) REFERENCES article (id)');
        $this->addSql('ALTER TABLE user_listecourses ADD CONSTRAINT FK_E12BB4F6A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_listecourses ADD CONSTRAINT FK_E12BB4F6E9C134C0 FOREIGN KEY (listecourses_id) REFERENCES listecourses (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE article_categorie DROP FOREIGN KEY FK_934886107294869C');
        $this->addSql('ALTER TABLE article_categorie DROP FOREIGN KEY FK_93488610BCF5E72D');
        $this->addSql('ALTER TABLE article_liste DROP FOREIGN KEY FK_8B4558E57294869C');
        $this->addSql('ALTER TABLE article_liste DROP FOREIGN KEY FK_8B4558E5E85441D8');
        $this->addSql('ALTER TABLE article_magasin DROP FOREIGN KEY FK_B97D1B9020096AE3');
        $this->addSql('ALTER TABLE article_magasin DROP FOREIGN KEY FK_B97D1B907294869C');
        $this->addSql('ALTER TABLE user_listecourses DROP FOREIGN KEY FK_E12BB4F6A76ED395');
        $this->addSql('ALTER TABLE user_listecourses DROP FOREIGN KEY FK_E12BB4F6E9C134C0');
        $this->addSql('DROP TABLE article');
        $this->addSql('DROP TABLE article_categorie');
        $this->addSql('DROP TABLE article_liste');
        $this->addSql('DROP TABLE article_magasin');
        $this->addSql('DROP TABLE categorie');
        $this->addSql('DROP TABLE listecourses');
        $this->addSql('DROP TABLE magasin');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE user_listecourses');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
