<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251124093653 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE reservation_place (id INT AUTO_INCREMENT NOT NULL, reservation_id INT DEFAULT NULL, voyage_id INT NOT NULL, place_id INT NOT NULL, client_id INT DEFAULT NULL, statut VARCHAR(20) NOT NULL, date_reservation DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_3762836AB83297E7 (reservation_id), INDEX IDX_3762836A68C9E5AF (voyage_id), INDEX IDX_3762836ADA6A219 (place_id), INDEX IDX_3762836A19EB6921 (client_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE reservation_place ADD CONSTRAINT FK_3762836AB83297E7 FOREIGN KEY (reservation_id) REFERENCES reservation (id)');
        $this->addSql('ALTER TABLE reservation_place ADD CONSTRAINT FK_3762836A68C9E5AF FOREIGN KEY (voyage_id) REFERENCES voyage (id)');
        $this->addSql('ALTER TABLE reservation_place ADD CONSTRAINT FK_3762836ADA6A219 FOREIGN KEY (place_id) REFERENCES place (id)');
        $this->addSql('ALTER TABLE reservation_place ADD CONSTRAINT FK_3762836A19EB6921 FOREIGN KEY (client_id) REFERENCES users (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reservation_place DROP FOREIGN KEY FK_3762836AB83297E7');
        $this->addSql('ALTER TABLE reservation_place DROP FOREIGN KEY FK_3762836A68C9E5AF');
        $this->addSql('ALTER TABLE reservation_place DROP FOREIGN KEY FK_3762836ADA6A219');
        $this->addSql('ALTER TABLE reservation_place DROP FOREIGN KEY FK_3762836A19EB6921');
        $this->addSql('DROP TABLE reservation_place');
    }
}
