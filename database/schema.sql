-- Fournil D'or : structure de la base. À importer en premier.
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS boulangerie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE boulangerie;

CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prix INT NOT NULL,
    image TEXT NULL,
    categorie VARCHAR(100) NOT NULL,
    description TEXT NULL,
    stock INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_nom VARCHAR(255) NOT NULL,
    client_telephone VARCHAR(50) NOT NULL,
    produits_details TEXT NOT NULL,
    total INT NOT NULL,
    statut VARCHAR(50) DEFAULT 'En attente',
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_nom VARCHAR(255) NOT NULL,
    client_telephone VARCHAR(50) NOT NULL,
    date_reservation DATE NOT NULL,
    heure_reservation TIME NOT NULL,
    nombre_personnes INT NOT NULL DEFAULT 1,
    details TEXT NULL,
    statut VARCHAR(50) DEFAULT 'En attente',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_nom VARCHAR(255) NOT NULL,
    commentaire TEXT NOT NULL,
    note INT NOT NULL DEFAULT 5,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
