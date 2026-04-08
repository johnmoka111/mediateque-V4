CREATE DATABASE IF NOT EXISTS mediatech_db;
USE mediatech_db;

CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    universal_id VARCHAR(10) UNIQUE,
    nom VARCHAR(100) NOT NULL,
    postnom VARCHAR(100) NOT NULL,
    email VARCHAR(150),
    telephone VARCHAR(20),
    photo VARCHAR(255),
    categorie ENUM('Étudiant', 'Artiste', 'Chercheur', 'Autre') NOT NULL,
    formule_abonnement ENUM('5 USD - Ordinateur & Internet', '3 USD - Livres & Connexion', 'Autre') DEFAULT '5 USD - Ordinateur & Internet',
    date_inscription DATE NOT NULL,
    date_expiration DATE NOT NULL,
    qr_token VARCHAR(255) UNIQUE NOT NULL,
    status ENUM('Actif', 'Expiré', 'Suspendu') DEFAULT 'Actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS machines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(10) NOT NULL UNIQUE,
    label VARCHAR(100),
    photo VARCHAR(255) DEFAULT 'machine_default.png',
    status ENUM('Libre', 'Occupé') DEFAULT 'Libre',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS sessions_machines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    machine_number VARCHAR(10) NOT NULL,
    date_session DATE NOT NULL,
    -- Enregistré automatiquement lors du scan QR
    heure_debut TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- Rempli manuellement lors du scan (heure estimée de départ)
    heure_fin_estimee TIME NULL,
    -- Mis à jour lorsque le secrétaire/sécurité libère le poste
    heure_fin TIMESTAMP NULL,
    -- Passe à 1 dès que l'alerte a été déclenchée au tableau de bord
    alerte_envoyee TINYINT(1) DEFAULT 0,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

-- Migration : ajouter les colonnes si la table existe déjà (idempotent)
ALTER TABLE sessions_machines
    ADD COLUMN IF NOT EXISTS heure_fin_estimee TIME NULL AFTER heure_fin,
    ADD COLUMN IF NOT EXISTS alerte_envoyee TINYINT(1) DEFAULT 0 AFTER heure_fin_estimee;

-- Table des utilisateurs (pour la connexion de l'admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertion d'un compte administrateur par défaut (mot de passe : admin)
INSERT IGNORE INTO users (username, password) VALUES ('admin', '$2y$10$lHah/wz1BgK5XxcA3UBZE.HkGn57vxlvgGl0ZFwRA1aHbEfSl0UH.');

-- Table des paramètres de configuration de l'application
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY DEFAULT 1,
    logo_watermark VARCHAR(255) DEFAULT 'default_watermark.png',
    closing_time TIME DEFAULT '15:30:00'
);

INSERT IGNORE INTO settings (id, closing_time) VALUES (1, '15:30:00');
