-- Migration 2 : Suivi du temps de lecture numérique par livre et par membre
-- Exécuter dans phpMyAdmin sur la base mediatech_db

USE mediatech_db;

-- Colonne file_path dans books (peut déjà exister, idempotent)
ALTER TABLE books
    ADD COLUMN IF NOT EXISTS file_path VARCHAR(255) DEFAULT NULL AFTER couverture;

-- Table de journal de lecture numérique
CREATE TABLE IF NOT EXISTS book_read_logs (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    book_id     INT          NOT NULL,
    member_id   INT          NOT NULL,
    seconds_read INT         NOT NULL DEFAULT 0,
    -- Timestamp de début de session de lecture
    started_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id)   REFERENCES books(id)   ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    INDEX idx_book_member (book_id, member_id)
);
