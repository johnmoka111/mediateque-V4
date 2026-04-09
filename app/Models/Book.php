<?php
namespace App\Models;

use App\Core\Model;

class Book extends Model {

    public function getAll($limit = 100) {
        $stmt = $this->db->prepare("SELECT * FROM books ORDER BY titre ASC LIMIT ?");
        $stmt->execute([(int)$limit]);
        return $stmt->fetchAll();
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
