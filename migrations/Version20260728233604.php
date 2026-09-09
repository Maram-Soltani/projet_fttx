<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260728233604 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE deploiement_projet DROP FOREIGN KEY `fk_deploiement_projet`');
        $this->addSql('ALTER TABLE etude_projet DROP FOREIGN KEY `fk_etude_projet`');
        $this->addSql('ALTER TABLE prerequis_projet DROP FOREIGN KEY `fk_prerequis_projet`');
        $this->addSql('ALTER TABLE production_mensuelle DROP FOREIGN KEY `fk_production_projet`');
        $this->addSql('ALTER TABLE reception_projet DROP FOREIGN KEY `fk_reception_projet`');
        $this->addSql('ALTER TABLE validation_projet DROP FOREIGN KEY `fk_validation_projet`');
        $this->addSql('ALTER TABLE validation_projet DROP FOREIGN KEY `fk_validation_utilisateur`');
        $this->addSql('DROP TABLE deploiement_projet');
        $this->addSql('DROP TABLE etude_projet');
        $this->addSql('DROP TABLE prerequis_projet');
        $this->addSql('DROP TABLE production_mensuelle');
        $this->addSql('DROP TABLE reception_projet');
        $this->addSql('DROP TABLE region');
        $this->addSql('DROP TABLE validation_projet');
        $this->addSql('ALTER TABLE bilan_liaison DROP FOREIGN KEY `fk_bilan_projet`');
        $this->addSql('ALTER TABLE bilan_liaison CHANGE puissance_emise puissance_emise DOUBLE PRECISION NOT NULL, CHANGE sensibilite_recepteur sensibilite_recepteur DOUBLE PRECISION NOT NULL, CHANGE longueur_liaison longueur_liaison DOUBLE PRECISION NOT NULL, CHANGE affaiblissement_lineique affaiblissement_lineique DOUBLE PRECISION NOT NULL, CHANGE nombre_connecteurs nombre_connecteurs INT NOT NULL, CHANGE nombre_epissures nombre_epissures INT NOT NULL, CHANGE marge_securite marge_securite DOUBLE PRECISION DEFAULT NULL, CHANGE attenuation_totale attenuation_totale DOUBLE PRECISION NOT NULL, CHANGE puissance_recue puissance_recue DOUBLE PRECISION NOT NULL, CHANGE marge_disponible marge_disponible DOUBLE PRECISION NOT NULL, CHANGE distance_max_theorique distance_max_theorique DOUBLE PRECISION NOT NULL, CHANGE date_calcul date_calcul DATETIME NOT NULL');
        $this->addSql('ALTER TABLE bilan_liaison ADD CONSTRAINT FK_3725DCAAC18272 FOREIGN KEY (projet_id) REFERENCES projet (id)');
        $this->addSql('ALTER TABLE bilan_liaison RENAME INDEX fk_bilan_projet TO IDX_3725DCAAC18272');
        $this->addSql('ALTER TABLE projet DROP FOREIGN KEY `fk_projet_region`');
        $this->addSql('ALTER TABLE projet DROP FOREIGN KEY `fk_projet_utilisateur`');
        $this->addSql('DROP INDEX fk_projet_utilisateur ON projet');
        $this->addSql('DROP INDEX reference ON projet');
        $this->addSql('DROP INDEX fk_projet_region ON projet');
        $this->addSql('ALTER TABLE projet ADD nom VARCHAR(255) NOT NULL, ADD created_by_id INT NOT NULL, DROP region_id, DROP nom_projet, DROP phase_actuelle, DROP created_by, CHANGE reference reference VARCHAR(50) NOT NULL, CHANGE localisation localisation VARCHAR(100) DEFAULT NULL, CHANGE date_creation date_creation DATETIME NOT NULL, CHANGE statut statut VARCHAR(30) NOT NULL, CHANGE description description LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE projet ADD CONSTRAINT FK_50159CA9B03A8386 FOREIGN KEY (created_by_id) REFERENCES utilisateur (id)');
        $this->addSql('CREATE INDEX IDX_50159CA9B03A8386 ON projet (created_by_id)');
        $this->addSql('ALTER TABLE utilisateur CHANGE role role VARCHAR(30) NOT NULL');
        $this->addSql('ALTER TABLE utilisateur RENAME INDEX email TO UNIQ_1D1C63B3E7927C74');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE deploiement_projet (id INT AUTO_INCREMENT NOT NULL, projet_id INT NOT NULL, entreprise_deploiement VARCHAR(150) CHARACTER SET utf8mb4 DEFAULT \'NULL\' COLLATE `utf8mb4_general_ci`, marche_deploiement VARCHAR(150) CHARACTER SET utf8mb4 DEFAULT \'NULL\' COLLATE `utf8mb4_general_ci`, date_debut DATE DEFAULT \'NULL\', date_fin DATE DEFAULT \'NULL\', UNIQUE INDEX projet_id (projet_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE etude_projet (id INT AUTO_INCREMENT NOT NULL, projet_id INT NOT NULL, potentiel_technique TEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_general_ci`, potentiel_commercial TEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_general_ci`, nombre_menages INT DEFAULT NULL, liste_clients_a_migrer TEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_general_ci`, cout_gc NUMERIC(12, 3) DEFAULT \'NULL\', cout_prestation NUMERIC(12, 3) DEFAULT \'NULL\', cout_materiel NUMERIC(12, 3) DEFAULT \'NULL\', UNIQUE INDEX projet_id (projet_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE prerequis_projet (id INT AUTO_INCREMENT NOT NULL, projet_id INT NOT NULL, nom_entreprise VARCHAR(150) CHARACTER SET utf8mb4 DEFAULT \'NULL\' COLLATE `utf8mb4_general_ci`, marche VARCHAR(150) CHARACTER SET utf8mb4 DEFAULT \'NULL\' COLLATE `utf8mb4_general_ci`, UNIQUE INDEX projet_id (projet_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE production_mensuelle (id INT AUTO_INCREMENT NOT NULL, projet_id INT NOT NULL, mois DATE NOT NULL, nombre_clients_f0 INT DEFAULT 0 NOT NULL, UNIQUE INDEX uniq_projet_mois (projet_id, mois), INDEX IDX_AA192E39C18272 (projet_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE reception_projet (id INT AUTO_INCREMENT NOT NULL, projet_id INT NOT NULL, date_reception DATE DEFAULT \'NULL\', statut_reception ENUM(\'ACCEPTE\', \'RESERVES\', \'REFUSE\') CHARACTER SET utf8mb4 DEFAULT \'NULL\' COLLATE `utf8mb4_general_ci`, observations TEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_general_ci`, UNIQUE INDEX projet_id (projet_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE region (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, code VARCHAR(10) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, UNIQUE INDEX code (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE validation_projet (id INT AUTO_INCREMENT NOT NULL, projet_id INT NOT NULL, date_validation DATETIME DEFAULT \'NULL\', validateur_id INT DEFAULT NULL, statut ENUM(\'VALIDE\', \'REJETE\') CHARACTER SET utf8mb4 DEFAULT \'\'\'VALIDE\'\'\' NOT NULL COLLATE `utf8mb4_general_ci`, commentaire TEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_general_ci`, UNIQUE INDEX projet_id (projet_id), INDEX fk_validation_utilisateur (validateur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE deploiement_projet ADD CONSTRAINT `fk_deploiement_projet` FOREIGN KEY (projet_id) REFERENCES projet (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE etude_projet ADD CONSTRAINT `fk_etude_projet` FOREIGN KEY (projet_id) REFERENCES projet (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE prerequis_projet ADD CONSTRAINT `fk_prerequis_projet` FOREIGN KEY (projet_id) REFERENCES projet (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE production_mensuelle ADD CONSTRAINT `fk_production_projet` FOREIGN KEY (projet_id) REFERENCES projet (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE reception_projet ADD CONSTRAINT `fk_reception_projet` FOREIGN KEY (projet_id) REFERENCES projet (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE validation_projet ADD CONSTRAINT `fk_validation_projet` FOREIGN KEY (projet_id) REFERENCES projet (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE validation_projet ADD CONSTRAINT `fk_validation_utilisateur` FOREIGN KEY (validateur_id) REFERENCES utilisateur (id) ON DELETE SET NULL');
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('ALTER TABLE bilan_liaison DROP FOREIGN KEY FK_3725DCAAC18272');
        $this->addSql('ALTER TABLE bilan_liaison CHANGE puissance_emise puissance_emise FLOAT DEFAULT \'NULL\', CHANGE sensibilite_recepteur sensibilite_recepteur FLOAT DEFAULT \'NULL\', CHANGE longueur_liaison longueur_liaison FLOAT DEFAULT \'NULL\', CHANGE affaiblissement_lineique affaiblissement_lineique FLOAT DEFAULT \'NULL\', CHANGE nombre_connecteurs nombre_connecteurs INT DEFAULT NULL, CHANGE nombre_epissures nombre_epissures INT DEFAULT NULL, CHANGE marge_securite marge_securite FLOAT DEFAULT \'NULL\', CHANGE attenuation_totale attenuation_totale FLOAT DEFAULT \'NULL\', CHANGE puissance_recue puissance_recue FLOAT DEFAULT \'NULL\', CHANGE marge_disponible marge_disponible FLOAT DEFAULT \'NULL\', CHANGE distance_max_theorique distance_max_theorique FLOAT DEFAULT \'NULL\', CHANGE date_calcul date_calcul DATETIME DEFAULT \'current_timestamp()\'');
        $this->addSql('ALTER TABLE bilan_liaison ADD CONSTRAINT `fk_bilan_projet` FOREIGN KEY (projet_id) REFERENCES projet (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE bilan_liaison RENAME INDEX idx_3725dcaac18272 TO fk_bilan_projet');
        $this->addSql('ALTER TABLE projet DROP FOREIGN KEY FK_50159CA9B03A8386');
        $this->addSql('DROP INDEX IDX_50159CA9B03A8386 ON projet');
        $this->addSql('ALTER TABLE projet ADD region_id INT DEFAULT NULL, ADD nom_projet VARCHAR(150) NOT NULL, ADD phase_actuelle ENUM(\'IDEE\', \'ETUDE\', \'VALIDATION\', \'PREREQUIS\', \'DEPLOIEMENT\', \'RECEPTION\', \'PRODUCTION\') DEFAULT \'\'\'IDEE\'\'\' NOT NULL, ADD created_by INT DEFAULT NULL, DROP nom, DROP created_by_id, CHANGE reference reference VARCHAR(50) DEFAULT \'NULL\', CHANGE date_creation date_creation DATETIME DEFAULT \'current_timestamp()\', CHANGE statut statut ENUM(\'EN_COURS\', \'TERMINE\', \'SUSPENDU\', \'REJETE\') DEFAULT \'\'\'EN_COURS\'\'\' NOT NULL, CHANGE localisation localisation VARCHAR(200) DEFAULT \'NULL\', CHANGE description description TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE projet ADD CONSTRAINT `fk_projet_region` FOREIGN KEY (region_id) REFERENCES region (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE projet ADD CONSTRAINT `fk_projet_utilisateur` FOREIGN KEY (created_by) REFERENCES utilisateur (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX fk_projet_utilisateur ON projet (created_by)');
        $this->addSql('CREATE UNIQUE INDEX reference ON projet (reference)');
        $this->addSql('CREATE INDEX fk_projet_region ON projet (region_id)');
        $this->addSql('ALTER TABLE utilisateur CHANGE role role ENUM(\'ADMIN\', \'CHEF_PROJET\', \'INGENIEUR\', \'CLIENT\') DEFAULT \'\'\'INGENIEUR\'\'\' NOT NULL');
        $this->addSql('ALTER TABLE utilisateur RENAME INDEX uniq_1d1c63b3e7927c74 TO email');
    }
}
