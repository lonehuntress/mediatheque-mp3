-- ============================================================
-- Médiathèque IPNET - TP 3 - IT 231
-- Script de création de la base, des tables et des données de test
-- Compatible MySQL 8 / MariaDB 10+
-- ============================================================

CREATE DATABASE IF NOT EXISTS mediatheque
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mediatheque;

-- Suppression dans l'ordre inverse des dépendances (réexécution possible)
DROP TABLE IF EXISTS livres;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS utilisateurs;

-- ------------------------------------------------------------
-- Table categories
-- ------------------------------------------------------------
CREATE TABLE categories (
    id  INT          NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_nom (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table livres
-- ------------------------------------------------------------
CREATE TABLE livres (
    id           INT           NOT NULL AUTO_INCREMENT,
    titre        VARCHAR(255)  NOT NULL,
    auteur       VARCHAR(150)  NOT NULL,
    annee        INT           NOT NULL,
    categorie_id INT           NULL,
    prix         DECIMAL(8,2)  NOT NULL,
    disponible   TINYINT(1)    DEFAULT 1,
    PRIMARY KEY (id),
    CONSTRAINT fk_livres_categorie
        FOREIGN KEY (categorie_id) REFERENCES categories (id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table utilisateurs
-- ------------------------------------------------------------
CREATE TABLE utilisateurs (
    id           INT          NOT NULL AUTO_INCREMENT,
    login        VARCHAR(50)  NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role         VARCHAR(20)  DEFAULT 'admin',
    PRIMARY KEY (id),
    UNIQUE KEY uq_utilisateurs_login (login)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Données de test
-- ------------------------------------------------------------
INSERT INTO categories (nom) VALUES
    ('Roman'),
    ('Science-fiction'),
    ('Informatique'),
    ('Histoire');

INSERT INTO livres (titre, auteur, annee, categorie_id, prix, disponible) VALUES
    ('Les Soleils des indépendances', 'Ahmadou Kourouma', 1968, 1, 6500.00, 1),
    ('Une si longue lettre', 'Mariama Bâ', 1979, 1, 5000.00, 1),
    ('L''Enfant noir', 'Camara Laye', 1953, 1, 4500.00, 0),
    ('Le Vieux Nègre et la médaille', 'Ferdinand Oyono', 1956, 1, 4800.00, 1),
    ('Dune', 'Frank Herbert', 1965, 2, 9500.00, 1),
    ('Fondation', 'Isaac Asimov', 1951, 2, 8200.00, 1),
    ('Clean Code', 'Robert C. Martin', 2008, 3, 28000.00, 1),
    ('PHP et MySQL pour les nuls', 'Janet Valade', 2017, 3, 21000.00, 0),
    ('Algorithmique', 'Thomas H. Cormen', 2010, 3, 35000.00, 1),
    ('Histoire générale de l''Afrique', 'Joseph Ki-Zerbo', 1978, 4, 15000.00, 1),
    ('Sapiens : une brève histoire de l''humanité', 'Yuval Noah Harari', 2011, 4, 12500.00, 1),
    ('Les Misérables', 'Victor Hugo', 1862, 1, 7000.00, 1);

-- Compte administrateur de test
-- login : admin   |   mot de passe : Admin@2026   (hash bcrypt via password_hash)
INSERT INTO utilisateurs (login, mot_de_passe, role) VALUES
    ('admin', '$2y$10$9M5QWl1gTC89xhfC90aOmeJGvX1jTy3DDNWtk9Zj15YoQnnoGDt6S', 'admin');
