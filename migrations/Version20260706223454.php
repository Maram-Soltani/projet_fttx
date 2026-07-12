<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260706223454 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE bilan_liaison (id INT AUTO_INCREMENT NOT NULL, puissance_emise DOUBLE PRECISION NOT NULL, sensibilite_recepteur DOUBLE PRECISION NOT NULL, longueur_liaison DOUBLE PRECISION NOT NULL, affaiblissement_lineique DOUBLE PRECISION NOT NULL, nombre_connecteurs INT NOT NULL, nombre_epissures INT NOT NULL, marge_securite DOUBLE PRECISION DEFAULT NULL, attenuation_totale DOUBLE PRECISION NOT NULL, puissance_recue DOUBLE PRECISION NOT NULL, marge_disponible DOUBLE PRECISION NOT NULL, distance_max_theorique DOUBLE PRECISION NOT NULL, date_calcul DATETIME NOT NULL, projet_id INT NOT NULL, INDEX IDX_3725DCAAC18272 (projet_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE projet (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, reference VARCHAR(50) NOT NULL, date_creation DATETIME NOT NULL, statut VARCHAR(30) NOT NULL, localisation VARCHAR(100) DEFAULT NULL, description LONGTEXT DEFAULT NULL, created_by_id INT NOT NULL, INDEX IDX_50159CA9B03A8386 (created_by_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, role VARCHAR(30) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE bilan_liaison ADD CONSTRAINT FK_3725DCAAC18272 FOREIGN KEY (projet_id) REFERENCES projet (id)');
        $this->addSql('ALTER TABLE projet ADD CONSTRAINT FK_50159CA9B03A8386 FOREIGN KEY (created_by_id) REFERENCES utilisateur (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE bilan_liaison DROP FOREIGN KEY FK_3725DCAAC18272');
        $this->addSql('ALTER TABLE projet DROP FOREIGN KEY FK_50159CA9B03A8386');
        $this->addSql('DROP TABLE bilan_liaison');
        $this->addSql('DROP TABLE projet');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
