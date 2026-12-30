-- ============================================================================
-- C01 (Bouyala) : Schéma de la base de données - Restaurant "Maison Sève"
-- Compatible MySQL 5.7+ / MySQL 8 / MariaDB 10.4+ (XAMPP & InfinityFree)
-- IMPORTANT : Sur InfinityFree, créez d'abord la base via le panneau de contrôle,
-- puis importez ce fichier (sans CREATE DATABASE si l'hébergeur l'interdit).
-- ============================================================================

SET NAMES utf8mb4;
SET time_zone = '+01:00';

-- Décommentez ces deux lignes en local sur XAMPP si la base n'existe pas encore :
-- CREATE DATABASE IF NOT EXISTS `restaurant_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE `restaurant_db`;

-- ----------------------------------------------------------------------------
-- 1. Table des utilisateurs (clients & administrateurs) - D03 / D16
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `utilisateurs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nom` VARCHAR(80) NOT NULL,
    `prenom` VARCHAR(80) NOT NULL,
    `email` VARCHAR(160) NOT NULL,
    `telephone` VARCHAR(30) DEFAULT NULL,
    `adresse` VARCHAR(255) DEFAULT NULL,
    `mot_de_passe_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('client', 'admin') NOT NULL DEFAULT 'client',
    `actif` TINYINT(1) NOT NULL DEFAULT 1,
    `cree_le` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modifie_le` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_utilisateurs_email` (`email`),
    KEY `idx_utilisateurs_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Table des catégories de menu - D04 / D05
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nom` VARCHAR(80) NOT NULL,
    `slug` VARCHAR(90) NOT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `ordre` INT NOT NULL DEFAULT 0,
    `active` TINYINT(1) NOT NULL DEFAULT 1,
    UNIQUE KEY `uq_categories_slug` (`slug`),
    KEY `idx_categories_ordre` (`ordre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Table des plats - D04 / D05
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `plats` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `categorie_id` INT UNSIGNED NOT NULL,
    `nom` VARCHAR(120) NOT NULL,
    `slug` VARCHAR(140) NOT NULL,
    `description_courte` VARCHAR(220) NOT NULL,
    `description` TEXT NOT NULL,
    `prix` DECIMAL(10, 2) NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `allergenes` VARCHAR(255) DEFAULT NULL,
    `est_signature` TINYINT(1) NOT NULL DEFAULT 0,
    `disponible` TINYINT(1) NOT NULL DEFAULT 1,
    `cree_le` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modifie_le` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_plats_slug` (`slug`),
    KEY `idx_plats_categorie` (`categorie_id`),
    KEY `idx_plats_disponible` (`disponible`),
    CONSTRAINT `fk_plats_categorie`
        FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Table des tables du restaurant - D06 / D07
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tables_restaurant` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `numero` VARCHAR(20) NOT NULL,
    `nom` VARCHAR(80) NOT NULL,
    `capacite` TINYINT UNSIGNED NOT NULL,
    `zone` ENUM('salle', 'terrasse', 'salon') NOT NULL DEFAULT 'salle',
    `statut` ENUM('active', 'maintenance') NOT NULL DEFAULT 'active',
    `description` VARCHAR(255) DEFAULT NULL,
    `cree_le` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tables_numero` (`numero`),
    KEY `idx_tables_capacite_statut` (`capacite`, `statut`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Table des horaires d'ouverture par jour - D08 / D09
-- 1 = lundi ... 7 = dimanche (format ISO-8601 date('N'))
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `horaires_ouverture` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `jour_semaine` TINYINT UNSIGNED NOT NULL,
    `est_ferme` TINYINT(1) NOT NULL DEFAULT 0,
    `midi_ouverture` TIME DEFAULT NULL,
    `midi_fermeture` TIME DEFAULT NULL,
    `soir_ouverture` TIME DEFAULT NULL,
    `soir_fermeture` TIME DEFAULT NULL,
    UNIQUE KEY `uq_horaires_jour` (`jour_semaine`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Table des créneaux de réservation - D08 / D09 / D11
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `creneaux` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `service` ENUM('midi', 'soir') NOT NULL,
    `heure` TIME NOT NULL,
    `actif` TINYINT(1) NOT NULL DEFAULT 1,
    UNIQUE KEY `uq_creneaux_service_heure` (`service`, `heure`),
    KEY `idx_creneaux_actif` (`actif`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. Table des réservations de tables - D10 / D11 / D12 / D18
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `reservations` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `numero_confirmation` VARCHAR(32) NOT NULL,
    `utilisateur_id` INT UNSIGNED DEFAULT NULL,
    `table_id` INT UNSIGNED DEFAULT NULL,
    `date_reservation` DATE NOT NULL,
    `heure_reservation` TIME NOT NULL,
    `nb_personnes` TINYINT UNSIGNED NOT NULL,
    `nom_client` VARCHAR(120) NOT NULL,
    `email_client` VARCHAR(160) NOT NULL,
    `telephone_client` VARCHAR(30) NOT NULL,
    `commentaire` VARCHAR(500) DEFAULT NULL,
    `statut` ENUM('en_attente', 'confirmee', 'terminee', 'annulee') NOT NULL DEFAULT 'confirmee',
    `cree_le` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modifie_le` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_reservations_numero` (`numero_confirmation`),
    KEY `idx_reservations_date_heure` (`date_reservation`, `heure_reservation`, `statut`),
    KEY `idx_reservations_table` (`table_id`),
    KEY `idx_reservations_utilisateur` (`utilisateur_id`),
    KEY `idx_reservations_email` (`email_client`),
    CONSTRAINT `fk_reservations_utilisateur`
        FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_reservations_table`
        FOREIGN KEY (`table_id`) REFERENCES `tables_restaurant` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. Table des commandes en ligne - D13 / D14 / D15 / D17
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `commandes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `numero_confirmation` VARCHAR(32) NOT NULL,
    `utilisateur_id` INT UNSIGNED DEFAULT NULL,
    `mode_reception` ENUM('retrait', 'livraison') NOT NULL DEFAULT 'retrait',
    `nom_client` VARCHAR(120) NOT NULL,
    `email_client` VARCHAR(160) NOT NULL,
    `telephone_client` VARCHAR(30) NOT NULL,
    `adresse_livraison` VARCHAR(255) DEFAULT NULL,
    `heure_souhaitee` TIME DEFAULT NULL,
    `commentaire` VARCHAR(500) DEFAULT NULL,
    `sous_total` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `frais_livraison` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `montant_total` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `mode_paiement` ENUM('sur_place', 'en_ligne') NOT NULL DEFAULT 'sur_place',
    `statut_paiement` ENUM('en_attente', 'paye', 'annule') NOT NULL DEFAULT 'en_attente',
    `statut` ENUM('nouvelle', 'en_preparation', 'prete', 'en_livraison', 'terminee', 'annulee') NOT NULL DEFAULT 'nouvelle',
    `cree_le` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modifie_le` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_commandes_numero` (`numero_confirmation`),
    KEY `idx_commandes_statut` (`statut`),
    KEY `idx_commandes_utilisateur` (`utilisateur_id`),
    KEY `idx_commandes_date` (`cree_le`),
    CONSTRAINT `fk_commandes_utilisateur`
        FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. Table des lignes de commande - D14 / D15
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `commande_lignes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `commande_id` INT UNSIGNED NOT NULL,
    `plat_id` INT UNSIGNED DEFAULT NULL,
    `nom_plat_snapshot` VARCHAR(120) NOT NULL,
    `prix_unitaire` DECIMAL(10, 2) NOT NULL,
    `quantite` INT UNSIGNED NOT NULL,
    `sous_total` DECIMAL(10, 2) NOT NULL,
    KEY `idx_lignes_commande` (`commande_id`),
    KEY `idx_lignes_plat` (`plat_id`),
    CONSTRAINT `fk_lignes_commande`
        FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_lignes_plat`
        FOREIGN KEY (`plat_id`) REFERENCES `plats` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 10. Table des paiements - D14 / D17 (suivi recettes)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `paiements` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `commande_id` INT UNSIGNED NOT NULL,
    `montant` DECIMAL(10, 2) NOT NULL,
    `mode` ENUM('sur_place', 'en_ligne') NOT NULL DEFAULT 'sur_place',
    `statut` ENUM('en_attente', 'paye', 'rembourse', 'annule') NOT NULL DEFAULT 'en_attente',
    `reference` VARCHAR(64) DEFAULT NULL,
    `paye_le` DATETIME DEFAULT NULL,
    `cree_le` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY `idx_paiements_commande` (`commande_id`),
    KEY `idx_paiements_statut` (`statut`),
    CONSTRAINT `fk_paiements_commande`
        FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 11. Table des paramètres du restaurant
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `parametres` (
    `cle` VARCHAR(60) PRIMARY KEY,
    `valeur` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
