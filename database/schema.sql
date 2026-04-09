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
    categorie ENUM('Étudiant', 'Artiste', 'Chercheur', 'Scientifique', 'Autre') NOT NULL,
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
    -- Statut du membre dans la médiathèque
    statut_session ENUM('En attente', 'Sur Machine', 'En Lecture Interne', 'Terminé') DEFAULT 'En attente',
    -- Passe à 1 dès que l'alerte a été déclenchée au tableau de bord
    alerte_envoyee TINYINT(1) DEFAULT 0,
    -- Livre associé si formule 3$
    book_id INT NULL,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
    -- On rajoutera la FOREIGN KEY vers books plus bas car books est créé après
);

-- Migration : ajouter les colonnes si la table existe déjà (idempotent)
ALTER TABLE sessions_machines
    ADD COLUMN IF NOT EXISTS heure_fin_estimee TIME NULL AFTER heure_fin,
    ADD COLUMN IF NOT EXISTS alerte_envoyee TINYINT(1) DEFAULT 0 AFTER heure_fin_estimee;

-- Table des utilisateurs (pour la connexion de l'admin et du personnel)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_agent VARCHAR(100),
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('SuperAdmin', 'Admin', 'Gestionnaire', 'Securite') DEFAULT 'Admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertion du superAdmin (vous le développeur fantôme)
INSERT IGNORE INTO users (nom_agent, username, password, role) VALUES ('Super Développeur', 'admin', '$2y$10$lHah/wz1BgK5XxcA3UBZE.HkGn57vxlvgGl0ZFwRA1aHbEfSl0UH.', 'SuperAdmin');

-- Table des paramètres de configuration de l'application
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY DEFAULT 1,
    logo_watermark VARCHAR(255) DEFAULT 'default_watermark.png',
    closing_time TIME DEFAULT '15:30:00'
);

INSERT IGNORE INTO settings (id, closing_time) VALUES (1, '15:30:00');

-- Table de la Bibliothèque Virtuelle (Livres)
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    numero_edition VARCHAR(50),
    description TEXT,
    type VARCHAR(50),
    couverture VARCHAR(255) DEFAULT 'book_default.png',
    qr_token VARCHAR(255) UNIQUE,
    status ENUM('Disponible', 'En Lecture Interne', 'Emprunté à Domicile') DEFAULT 'Disponible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table de la traçabilité des Emprunts (Sortants)
CREATE TABLE IF NOT EXISTS book_loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    member_id INT NOT NULL,
    date_emprunt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_retour_prevue DATE NOT NULL,
    date_retour_effectif TIMESTAMP NULL,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

-- Liaison entre la lecture interne (session) et le livre
ALTER TABLE sessions_machines ADD FOREIGN KEY IF NOT EXISTS (book_id) REFERENCES books(id) ON DELETE SET NULL;
