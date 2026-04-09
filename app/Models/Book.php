<?php
namespace App\Models;

use App\Core\Model;

class Book extends Model {

    public function getAll($limit = 100) {
        $stmt = $this->db->prepare("SELECT * FROM books ORDER BY titre ASC LIMIT ?");
        $stmt->execute([(int)$limit]);
        return $stmt->fetchAll();
    }

    public function getTotalCount() {
        return (int)$this->db->query("SELECT COUNT(*) FROM books")->fetchColumn();
    }

    public function search($query) {
        $stmt = $this->db->prepare("SELECT * FROM books WHERE titre LIKE ? OR type LIKE ? LIMIT 10");
        $stmt->execute(["%$query%", "%$query%"]);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($titre, $edition, $description, $type, $photo = 'book_default.png', $file_path = NULL) {
        $token = 'BK_' . bin2hex(random_bytes(6)); 
        $stmt = $this->db->prepare("INSERT INTO books (titre, numero_edition, description, type, couverture, file_path, qr_token) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$titre, $edition, $description, $type, $photo, $file_path, $token]);
    }

    public function setStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE books SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function loan($book_id, $member_id, $date_retour) {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("INSERT INTO book_loans (book_id, member_id, date_retour_prevue) VALUES (?, ?, ?)");
            $stmt->execute([$book_id, $member_id, $date_retour]);
            $loanId = $this->db->lastInsertId();
            
            $this->setStatus($book_id, 'Emprunté à Domicile');
            
            $this->db->commit();
            return $loanId;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getLoanDetails($loanId) {
        $stmt = $this->db->prepare("
            SELECT bl.*, b.titre, b.numero_edition, b.couverture,
                   m.nom, m.postnom, m.universal_id, m.telephone
            FROM book_loans bl
            JOIN books b ON bl.book_id = b.id
            JOIN members m ON bl.member_id = m.id
            WHERE bl.id = ?
        ");
        $stmt->execute([$loanId]);
        return $stmt->fetch();
    }

    public function getActiveLoans() {
        $stmt = $this->db->prepare("
            SELECT bl.*, b.titre, b.couverture,
                   m.nom, m.postnom, m.photo as member_photo,
                   DATEDIFF(date_retour_prevue, CURDATE()) as days_left
            FROM book_loans bl
            JOIN books b ON bl.book_id = b.id
            JOIN members m ON bl.member_id = m.id
            WHERE bl.date_retour_effectif IS NULL
            ORDER BY bl.date_retour_prevue ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    /**
     * Top des livres les plus empruntés
     */
    public function getPopularBooks($limit = 5) {
        return $this->db->query(
            "SELECT b.titre, b.couverture, COUNT(bl.id) as total 
             FROM book_loans bl 
             JOIN books b ON bl.book_id = b.id 
             GROUP BY b.id 
             ORDER BY total DESC 
             LIMIT $limit"
        )->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Enregistre une session de lecture numérique.
     */
    public function logRead(int $bookId, int $memberId, int $secondsRead, $currentPage = null, $totalPages = null): bool {
        if ($secondsRead < 3 && !$currentPage) return false; 
        
        // Log temporel
        $stmt = $this->db->prepare("INSERT INTO book_read_logs (book_id, member_id, seconds_read) VALUES (?, ?, ?)");
        $stmt->execute([$bookId, $memberId, $secondsRead]);

        // Mise à jour de la progression réelle
        if ($currentPage !== null && $totalPages !== null) {
            $this->saveProgress($bookId, $memberId, (int)$currentPage, (int)$totalPages);
        }
        return true;
    }

    public function saveProgress(int $bookId, int $memberId, int $page, int $total) {
        // Table: member_reading_progress (id, member_id, book_id, last_page, total_pages, updated_at)
        $stmt = $this->db->prepare("
            INSERT INTO member_reading_progress (member_id, book_id, last_page, total_pages) 
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE last_page = VALUES(last_page), total_pages = VALUES(total_pages), updated_at = CURRENT_TIMESTAMP
        ");
        return $stmt->execute([$memberId, $bookId, $page, $total]);
    }

    public function getReadingProgress(int $memberId, int $bookId) {
        $stmt = $this->db->prepare("SELECT last_page, total_pages FROM member_reading_progress WHERE member_id = ? AND book_id = ?");
        $stmt->execute([$memberId, $bookId]);
        $res = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$res || $res['total_pages'] == 0) return 0;
        return round(($res['last_page'] / $res['total_pages']) * 100);
    }

    public function getMostReadByDomain(int $perDomain = 8): array {
        return $this->getMostReadByType($perDomain);
    }

    /**
     * Top livres les plus lus (en temps cumulé) par type/domaine.
     * Retourne un tableau [ type => [ livre, ... ], ... ]
     */
    public function getMostReadByType(int $perType = 8): array {
        // Livres ayant des stats de lecture
        $stmt = $this->db->query(
            "SELECT b.id, b.titre, b.type, b.couverture, b.file_path,
                    COALESCE(SUM(brl.seconds_read), 0) AS total_seconds,
                    COUNT(DISTINCT brl.member_id)      AS readers_count
             FROM books b
             LEFT JOIN book_read_logs brl ON brl.book_id = b.id
             WHERE b.file_path IS NOT NULL AND b.file_path != ''
             GROUP BY b.id
             ORDER BY total_seconds DESC, b.titre ASC"
        );
        $all = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Grouper par type + limiter à $perType par type
        $grouped = [];
        $countPerType = [];
        foreach ($all as $book) {
            $type = $book['type'] ?: 'Général';
            if (!isset($countPerType[$type])) $countPerType[$type] = 0;
            if ($countPerType[$type] < $perType) {
                $grouped[$type][] = $book;
                $countPerType[$type]++;
            }
        }

        // Si aucune stat de lecture, retourner les livres par type (catalogue brut)
        if (empty($grouped)) {
            $stmt2 = $this->db->query(
                "SELECT id, titre, type, couverture, file_path,
                        0 AS total_seconds, 0 AS readers_count
                 FROM books
                 WHERE file_path IS NOT NULL AND file_path != ''
                 ORDER BY titre ASC"
            );
            foreach ($stmt2->fetchAll(\PDO::FETCH_ASSOC) as $book) {
                $type = $book['type'] ?: 'Général';
                if (!isset($countPerType[$type])) $countPerType[$type] = 0;
                if ($countPerType[$type] < $perType) {
                    $grouped[$type][] = $book;
                    $countPerType[$type]++;
                }
            }
        }

        return $grouped;
    }

    /**
     * Top livres les plus lus PAR LE MEMBRE (Favoris personnels)
     */
    public function getPersonalFavorites(int $memberId, int $limit = 6): array {
        // Option A: Livres explicitement mis en favoris (Action manuelle)
        $stmt = $this->db->prepare("
            SELECT b.*, 1 as is_manual_fav
            FROM books b
            JOIN member_favorites mf ON mf.book_id = b.id
            WHERE mf.member_id = ?
            ORDER BY mf.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$memberId, (int)$limit]);
        $favs = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Option B: Si pas assez de favoris manuels, compléter avec les plus lus (Logique automatique)
        if (count($favs) < $limit) {
            $needed = $limit - count($favs);
            $excludeIds = array_column($favs, 'id');
            $placeholders = count($excludeIds) > 0 ? implode(',', array_fill(0, count($excludeIds), '?')) : '0';
            
            $sql = "
                SELECT b.*, 0 as is_manual_fav, SUM(brl.seconds_read) as total_sec
                FROM books b
                JOIN book_read_logs brl ON brl.book_id = b.id
                WHERE brl.member_id = ? AND b.id NOT IN ($placeholders)
                GROUP BY b.id
                ORDER BY total_sec DESC
                LIMIT ?
            ";
            
            $params = array_merge([$memberId], $excludeIds, [$needed]);
            $stmt2 = $this->db->prepare($sql);
            $stmt2->execute($params);
            $more = $stmt2->fetchAll(\PDO::FETCH_ASSOC);
            $favs = array_merge($favs, $more);
        }

        return $favs;
    }

    public function addFavorite(int $memberId, int $bookId) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO member_favorites (member_id, book_id) VALUES (?, ?)");
        return $stmt->execute([$memberId, $bookId]);
    }

    public function removeFavorite(int $memberId, int $bookId) {
        $stmt = $this->db->prepare("DELETE FROM member_favorites WHERE member_id = ? AND book_id = ?");
        return $stmt->execute([$memberId, $bookId]);
    }

    public function isFavorite(int $memberId, int $bookId): bool {
        $stmt = $this->db->prepare("SELECT 1 FROM member_favorites WHERE member_id = ? AND book_id = ?");
        $stmt->execute([$memberId, $bookId]);
        return (bool)$stmt->fetch();
    }

    /**
     * Distribution des types de livres
     */
    public function getStatsByType() {
        return $this->db->query(
            "SELECT type as label, COUNT(*) as value 
             FROM books 
             GROUP BY type"
        )->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function update($id, $titre, $edition, $description, $type, $photo = null, $file_path = null) {
        $sql = "UPDATE books SET titre = ?, numero_edition = ?, description = ?, type = ?";
        $params = [$titre, $edition, $description, $type];

        if ($photo) {
            $sql .= ", couverture = ?";
            $params[] = $photo;
        }
        if ($file_path) {
            $sql .= ", file_path = ?";
            $params[] = $file_path;
        }

        $sql .= " WHERE id = ?";
        $params[] = $id;

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM books WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
