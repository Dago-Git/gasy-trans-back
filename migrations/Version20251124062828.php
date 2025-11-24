<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251124062828 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE categorie (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE tarif (id INT AUTO_INCREMENT NOT NULL, ville_depart_id INT NOT NULL, ville_arrive_id INT NOT NULL, prix DOUBLE PRECISION NOT NULL, INDEX IDX_E7189C9497832A6 (ville_depart_id), INDEX IDX_E7189C913784AA5 (ville_arrive_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE ville (id INT AUTO_INCREMENT NOT NULL, nom_ville VARCHAR(255) NOT NULL, code_postal VARCHAR(10) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE voiture (id INT AUTO_INCREMENT NOT NULL, matricule_voiture VARCHAR(255) NOT NULL, nom_chauffeur VARCHAR(255) NOT NULL, ligne VARCHAR(255) NOT NULL, nombre_place INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE voyage (id INT AUTO_INCREMENT NOT NULL, voiture_id INT NOT NULL, ville_depart_id INT NOT NULL, ville_arrive_id INT NOT NULL, date_depart DATE NOT NULL, heure_depart TIME NOT NULL, INDEX IDX_3F9D8955181A8BA (voiture_id), INDEX IDX_3F9D8955497832A6 (ville_depart_id), INDEX IDX_3F9D895513784AA5 (ville_arrive_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE tarif ADD CONSTRAINT FK_E7189C9497832A6 FOREIGN KEY (ville_depart_id) REFERENCES ville (id)');
        $this->addSql('ALTER TABLE tarif ADD CONSTRAINT FK_E7189C913784AA5 FOREIGN KEY (ville_arrive_id) REFERENCES ville (id)');
        $this->addSql('ALTER TABLE voyage ADD CONSTRAINT FK_3F9D8955181A8BA FOREIGN KEY (voiture_id) REFERENCES voiture (id)');
        $this->addSql('ALTER TABLE voyage ADD CONSTRAINT FK_3F9D8955497832A6 FOREIGN KEY (ville_depart_id) REFERENCES ville (id)');
        $this->addSql('ALTER TABLE voyage ADD CONSTRAINT FK_3F9D895513784AA5 FOREIGN KEY (ville_arrive_id) REFERENCES ville (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE tarif DROP FOREIGN KEY FK_E7189C9497832A6');
        $this->addSql('ALTER TABLE tarif DROP FOREIGN KEY FK_E7189C913784AA5');
        $this->addSql('ALTER TABLE voyage DROP FOREIGN KEY FK_3F9D8955181A8BA');
        $this->addSql('ALTER TABLE voyage DROP FOREIGN KEY FK_3F9D8955497832A6');
        $this->addSql('ALTER TABLE voyage DROP FOREIGN KEY FK_3F9D895513784AA5');
        $this->addSql('DROP TABLE categorie');
        $this->addSql('DROP TABLE tarif');
        $this->addSql('DROP TABLE ville');
        $this->addSql('DROP TABLE voiture');
        $this->addSql('DROP TABLE voyage');
    }
}
