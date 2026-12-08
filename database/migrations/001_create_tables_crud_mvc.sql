-- ============================================================
-- 1. CRÉATION ET SÉLECTION DE LA BASE
-- ============================================================
CREATE DATABASE IF NOT EXISTS `crud_mvc`
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE `crud_mvc`;

-- ============================================================
-- 2. TABLES INDÉPENDANTES (Niveau 1)
-- ============================================================

-- Nettoyage dans l'ordre inverse des clés étrangères
DROP TABLE IF EXISTS `ass_prod_tag`;
DROP TABLE IF EXISTS `participation`;
DROP TABLE IF EXISTS `produit`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `tag`;
DROP TABLE IF EXISTS `role`;
DROP TABLE IF EXISTS `personne`;
DROP TABLE IF EXISTS `categorie`;

CREATE TABLE `categorie` (
  `id_categ` INT NOT NULL AUTO_INCREMENT,
  `nom_categ` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_categ`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table : personne
CREATE TABLE `personne` (
  `id_pers` INT NOT NULL AUTO_INCREMENT,
  `nom_pers` VARCHAR(100) NOT NULL,
  `prenom_pers` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_pers`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table : role
CREATE TABLE `role` (
  `id_role` INT NOT NULL AUTO_INCREMENT,
  `nom_role` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table : tag
CREATE TABLE `tag` (
  `id_tag` INT NOT NULL AUTO_INCREMENT,
  `nom_tag` VARCHAR(1000) NOT NULL,
  PRIMARY KEY (`id_tag`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table : roles (rôles applicatifs pour l'authentification)
CREATE TABLE `roles` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 3. TABLES PRINCIPALES AVEC CLÉ ÉTRANGÈRE (Niveau 2)
-- ============================================================

-- Table : produit
CREATE TABLE `produit` (
  `id_produit` INT NOT NULL AUTO_INCREMENT,
  `nom_produit` VARCHAR(100) NOT NULL,
  `desc_produit` VARCHAR(1000) NOT NULL,
  `fk_categ` INT NOT NULL,
  PRIMARY KEY (`id_produit`),
  KEY `fk_categ` (`fk_categ`),
  CONSTRAINT `produit_ibfk_1` 
    FOREIGN KEY (`fk_categ`) 
    REFERENCES `categorie` (`id_categ`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table : users (comptes utilisateurs liés à un rôle applicatif)
CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1`
    FOREIGN KEY (`role_id`)
    REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 4. TABLES D'ASSOCIATION (Niveau 3)
-- ============================================================

-- Table d'association : ass_prod_tag
CREATE TABLE `ass_prod_tag` (
  `fk_prod` INT NOT NULL,
  `fk_tag` INT NOT NULL,
  PRIMARY KEY (`fk_prod`, `fk_tag`),
  KEY `fk_tag` (`fk_tag`),
  CONSTRAINT `ass_prod_tag_ibfk_1` 
    FOREIGN KEY (`fk_prod`) 
    REFERENCES `produit` (`id_produit`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `ass_prod_tag_ibfk_2` 
    FOREIGN KEY (`fk_tag`) 
    REFERENCES `tag` (`id_tag`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table d'association ternaire : participation
CREATE TABLE `participation` (
  `fk_produit` INT NOT NULL,
  `fk_role` INT NOT NULL,
  `fk_pers` INT NOT NULL,
  PRIMARY KEY (`fk_produit`, `fk_role`, `fk_pers`),
  KEY `fk_pers` (`fk_pers`),
  KEY `fk_role` (`fk_role`),
  CONSTRAINT `participation_ibfk_1` 
    FOREIGN KEY (`fk_pers`) 
    REFERENCES `personne` (`id_pers`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `participation_ibfk_2` 
    FOREIGN KEY (`fk_role`) 
    REFERENCES `role` (`id_role`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `participation_ibfk_3` 
    FOREIGN KEY (`fk_produit`) 
    REFERENCES `produit` (`id_produit`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;