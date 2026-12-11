-- Base de données pour la plateforme PHP Mario TPs
-- Cours : Développement Web Dynamique PHP (ENSA Safi - Pr. Mustapha Oujaoura)

CREATE DATABASE IF NOT EXISTS mario_php_tp
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE mario_php_tp;

CREATE TABLE IF NOT EXISTS joueurs (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(50) NOT NULL,
    nom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    score INT(10) DEFAULT 0,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Données de démonstration
INSERT INTO joueurs (prenom, nom, email, score) VALUES
('Mario', 'Bros', 'mario@kingdom.ma', 9500),
('Luigi', 'Bros', 'luigi@kingdom.ma', 8200),
('Peach', 'Toadstool', 'peach@kingdom.ma', 7400);
