-- ============================================================
-- CONFIGURATION — Paramètres d'exécution du seeder
-- Modifier le nom de la base si l'environnement cible diffère.
-- ============================================================
SET NAMES utf8mb4;                -- Force l'encodage UTF-8 complet (accents & caractères spéciaux)
SET SQL_SAFE_UPDATES = 0;         -- Autorise les DELETE globaux de réinitialisation sans clause WHERE
USE `crud_mvc`;                   -- Base de données cible du projet TP CRUD PHP

-- ============================================================
-- 1. NETTOYAGE RÉEXÉCUTABLE (Ordre inverse des clés étrangères)
-- Note : InnoDB interdit TRUNCATE sur une table parente référencée
-- par une clé étrangère. On utilise donc DELETE du Niveau 3 au Niveau 1,
-- puis on réinitialise les compteurs AUTO_INCREMENT.
-- ============================================================

-- Niveau 3 : Tables d'association (dépendent de produit, tag, role, personne)
DELETE FROM `participation`;
DELETE FROM `ass_prod_tag`;

-- Niveau 2 : Tables principales avec clé étrangère (dépendent de categorie / roles)
DELETE FROM `produit`;
ALTER TABLE `produit` AUTO_INCREMENT = 1;

DELETE FROM `users`;
ALTER TABLE `users` AUTO_INCREMENT = 1;

-- Niveau 1 : Tables indépendantes
DELETE FROM `roles`;
ALTER TABLE `roles` AUTO_INCREMENT = 1;

DELETE FROM `tag`;
ALTER TABLE `tag` AUTO_INCREMENT = 1;

DELETE FROM `role`;
ALTER TABLE `role` AUTO_INCREMENT = 1;

DELETE FROM `personne`;
ALTER TABLE `personne` AUTO_INCREMENT = 1;

DELETE FROM `categorie`;
ALTER TABLE `categorie` AUTO_INCREMENT = 1;

-- ============================================================
-- 2. PEUPLEMENT NIVEAU 1 — Tables indépendantes
-- ============================================================

-- Catégories de films
INSERT INTO `categorie` (`id_categ`, `nom_categ`) VALUES
(1, 'Science-Fiction'),
(2, 'Thriller'),
(3, 'Animation'),
(4, 'Drame'),
(5, 'Action'),
(6, 'Aventure');

-- Personnalités du cinéma (réalisateurs, acteurs, compositeurs)
INSERT INTO `personne` (`id_pers`, `nom_pers`, `prenom_pers`) VALUES
(1, 'Nolan', 'Christopher'),
(2, 'Villeneuve', 'Denis'),
(3, 'Miyazaki', 'Hayao'),
(4, 'Bong', 'Joon-ho'),
(5, 'DiCaprio', 'Leonardo'),
(6, 'McConaughey', 'Matthew'),
(7, 'Chalamet', 'Timothée'),
(8, 'Zimmer', 'Hans'),
(9, 'Hisaishi', 'Joe'),
(10, 'Song', 'Kang-ho');

-- Rôles métiers
INSERT INTO `role` (`id_role`, `nom_role`) VALUES
(1, 'Réalisateur'),
(2, 'Acteur principal'),
(3, 'Scénariste'),
(4, 'Compositeur');

-- Tags thématiques
INSERT INTO `tag` (`id_tag`, `nom_tag`) VALUES
(1, 'Espace'),
(2, 'Rêves'),
(3, 'Oscarisé'),
(4, 'Écologie'),
(5, 'Dystopie'),
(6, 'Voyage temporel'),
(7, 'Satire sociale'),
(8, 'Culte');

-- Rôles applicatifs (authentification)
INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'admin'),
(2, 'user');

-- ============================================================
-- 3. PEUPLEMENT NIVEAU 2 — Table principale `produit`
-- Note pédagogique : Les films 7 et 8 n'ont volontairement aucune
-- ligne dans `ass_prod_tag` ni `participation` afin de faciliter
-- les premiers tests de suppression simple (DELETE) sans blocage FK.
-- ============================================================

INSERT INTO `produit` (`id_produit`, `nom_produit`, `desc_produit`, `fk_categ`) VALUES
(1, 'Inception', 'Dom Cobb est un voleur expérimenté dans l''art périlleux de l''extraction : s''approprier les secrets les plus précieux d''un individu pendant qu''il rêve.', 1),
(2, 'Interstellar', 'Une équipe d''explorateurs franchit un trou de ver récemment découvert afin de dépasser les limites du voyage spatial humain et sauver l''humanité.', 1),
(3, 'Dune', 'L''histoire de Paul Atréides, jeune homme brillant voué à un destin hors du commun sur la planète désertique Arrakis, unique source de l''Épice.', 1),
(4, 'Le Voyage de Chihiro', 'Chihiro, dix ans, se retrouve piégée dans un monde peuplé d''esprits et de créatures fantastiques après la transformation de ses parents.', 3),
(5, 'Parasite', 'Toute la famille de Ki-taek est au chômage et s''intéresse de très près au train de vie de la richissime famille Park, jusqu''à un engrenage incontrôlable.', 2),
(6, 'Premier Contact', 'Lorsque douze mystérieux vaisseaux extraterrestres apparaissent à travers le monde, une experte en linguistique est recrutée par l''armée pour établir le dialogue.', 4),
(7, 'Le Château ambulant', 'La jeune Sophie, frappée par un sort qui la vieillit prématurément, trouve refuge dans le château mécanique errant du mystérieux sorcier Hauru.', 3),
(8, 'Memento', 'Atteint d''amnésie antérograde, Leonard Shelby traque l''assassin de sa femme à l''aide de polaroïds annotés et de tatouages sur son propre corps.', 2);

-- Comptes utilisateurs de test (mots de passe hachés via password_hash : 'admin' et 'user')
INSERT INTO `users` (`id`, `username`, `password`, `role_id`) VALUES
(1, 'admin', '$2y$12$jfXlaOwxS34tN22hP9CRB.ETIP1WVjsj9MX.BhF5DBHcLPUxJYul6', 1),
(2, 'user', '$2y$12$rK4hm0Ke7/CkvmK9NixYX.HrBrijO/VC65jv5kxaFPrKzMSTwzu2C', 2);

-- ============================================================
-- 4. PEUPLEMENT NIVEAU 3 — Tables d'association
-- ============================================================

-- Association produit <-> tag (attention au nom de colonne `fk_prod`)
INSERT INTO `ass_prod_tag` (`fk_prod`, `fk_tag`) VALUES
(1, 2), -- Inception : Rêves
(1, 3), -- Inception : Oscarisé
(1, 8), -- Inception : Culte
(2, 1), -- Interstellar : Espace
(2, 6), -- Interstellar : Voyage temporel
(2, 8), -- Interstellar : Culte
(3, 1), -- Dune : Espace
(3, 3), -- Dune : Oscarisé
(3, 5), -- Dune : Dystopie
(4, 3), -- Le Voyage de Chihiro : Oscarisé
(4, 4), -- Le Voyage de Chihiro : Écologie
(4, 8), -- Le Voyage de Chihiro : Culte
(5, 3), -- Parasite : Oscarisé
(5, 7), -- Parasite : Satire sociale
(6, 1), -- Premier Contact : Espace
(6, 6); -- Premier Contact : Voyage temporel

-- Association ternaire film <-> rôle <-> personne
INSERT INTO `participation` (`fk_produit`, `fk_role`, `fk_pers`) VALUES
(1, 1, 1),  -- Inception : Christopher Nolan (Réalisateur)
(1, 3, 1),  -- Inception : Christopher Nolan (Scénariste)
(1, 2, 5),  -- Inception : Leonardo DiCaprio (Acteur principal)
(1, 4, 8),  -- Inception : Hans Zimmer (Compositeur)
(2, 1, 1),  -- Interstellar : Christopher Nolan (Réalisateur)
(2, 2, 6),  -- Interstellar : Matthew McConaughey (Acteur principal)
(2, 4, 8),  -- Interstellar : Hans Zimmer (Compositeur)
(3, 1, 2),  -- Dune : Denis Villeneuve (Réalisateur)
(3, 2, 7),  -- Dune : Timothée Chalamet (Acteur principal)
(3, 4, 8),  -- Dune : Hans Zimmer (Compositeur)
(4, 1, 3),  -- Le Voyage de Chihiro : Hayao Miyazaki (Réalisateur)
(4, 3, 3),  -- Le Voyage de Chihiro : Hayao Miyazaki (Scénariste)
(4, 4, 9),  -- Le Voyage de Chihiro : Joe Hisaishi (Compositeur)
(5, 1, 4),  -- Parasite : Bong Joon-ho (Réalisateur)
(5, 3, 4),  -- Parasite : Bong Joon-ho (Scénariste)
(5, 2, 10), -- Parasite : Song Kang-ho (Acteur principal)
(6, 1, 2);  -- Premier Contact : Denis Villeneuve (Réalisateur)

-- Restauration du mode sécurisé par défaut
SET SQL_SAFE_UPDATES = 1;
