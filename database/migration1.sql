USE mediatech_db;

ALTER TABLE users 
ADD COLUMN nom_agent VARCHAR(100) AFTER id, 
MODIFY COLUMN role ENUM('SuperAdmin', 'Admin', 'Gestionnaire', 'Securite') DEFAULT 'Admin';

UPDATE users SET nom_agent = 'Super Développeur', role = 'SuperAdmin' WHERE username = 'admin';

ALTER TABLE sessions_machines 
MODIFY COLUMN machine_number VARCHAR(10) NULL,
ADD COLUMN book_id INT NULL,
ADD COLUMN statut_session ENUM('En attente', 'Sur Machine', 'En Lecture Interne', 'Terminé') DEFAULT 'En attente';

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

ALTER TABLE sessions_machines ADD FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE SET NULL;
