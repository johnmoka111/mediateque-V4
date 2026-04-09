-- Migration 3 : Système de favoris manuels
USE mediatech_db;

CREATE TABLE IF NOT EXISTS member_favorites (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    member_id   INT NOT NULL,
    book_id     INT NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_fav (member_id, book_id),
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id)   REFERENCES books(id)   ON DELETE CASCADE
);
