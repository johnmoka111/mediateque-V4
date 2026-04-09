<?php
namespace App\Models;

use App\Core\Model;

class Member extends Model {
    public function getAll($limit = 10) {
        return $this->db->query("SELECT * FROM members ORDER BY created_at DESC LIMIT $limit")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM members WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByToken($token) {
        $stmt = $this->db->prepare("SELECT * FROM members WHERE qr_token = ?");
        $stmt->execute([$token]);
        return $stmt->fetch();
    }

    public function save($data) {
        $stmt = $this->db->prepare("INSERT INTO members (universal_id, nom, postnom, email, telephone, categorie, formule_abonnement, date_inscription, date_expiration, qr_token, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['universal_id'], $data['nom'], $data['postnom'], $data['email'], $data['telephone'], 
            $data['categorie'], $data['formule_abonnement'], $data['date_inscription'], $data['date_expiration'], 
            $data['qr_token'], $data['photo']
        ]);
    }

    public function getStatsByCategory() {
        return $this->db->query("SELECT categorie, COUNT(*) as total FROM members GROUP BY categorie")->fetchAll();
    }

    public function getTotalCount() {
        return $this->db->query("SELECT COUNT(*) FROM members")->fetchColumn();
    }
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM members WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updatePhoto($id, $photo) {
        $stmt = $this->db->prepare("UPDATE members SET photo = ? WHERE id = ?");
        return $stmt->execute([$photo, $id]);
    }

    public function updateBasicInfo($id, $nom, $postnom) {
        $stmt = $this->db->prepare("UPDATE members SET nom = ?, postnom = ? WHERE id = ?");
        return $stmt->execute([$nom, $postnom, $id]);
    }

    public function update($id, $nom, $cat, $status) {
        $stmt = $this->db->prepare("UPDATE members SET nom = ?, categorie = ?, status = ? WHERE id = ?");
        return $stmt->execute([$nom, $cat, $status, $id]);
    }

    public function renew($id, $months) {
        $stmt = $this->db->prepare("UPDATE members SET date_expiration = DATE_ADD(GREATEST(date_expiration, NOW()), INTERVAL ? MONTH), status = 'Actif' WHERE id = ?");
        return $stmt->execute([$months, $id]);
    }

    public function toggleStatus($id) {
        $stmt = $this->db->prepare("SELECT status FROM members WHERE id = ?");
        $stmt->execute([$id]);
        $current = $stmt->fetchColumn();
        
        $newStatus = ($current === 'Suspendu') ? 'Actif' : 'Suspendu';
        $stmtUpdate = $this->db->prepare("UPDATE members SET status = ? WHERE id = ?");
        return $stmtUpdate->execute([$newStatus, $id]);
    }

    public function bulkDelete($ids) {
        if (empty($ids)) return true;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("DELETE FROM members WHERE id IN ($placeholders)");
        return $stmt->execute($ids);
    }

    public function getTopMember() {
        return $this->db->query("
            SELECT m.*, COUNT(s.id) as session_count 
            FROM members m 
            JOIN sessions_machines s ON m.id = s.member_id 
            GROUP BY m.id 
            ORDER BY session_count DESC 
            LIMIT 1
        ")->fetch();
    }
    public function authenticate($universal_id, $password) {
        $stmt = $this->db->prepare("SELECT * FROM members WHERE universal_id = ?");
        $stmt->execute([$universal_id]);
        $member = $stmt->fetch();

        if ($member) {
            // Si le mot de passe n'est pas encore défini (NULL), on utilise le téléphone comme repli
            $storedPassword = $member['password'];
            if (empty($storedPassword)) {
                if ($password === $member['telephone']) return $member;
            } else {
                if (password_verify($password, $storedPassword)) return $member;
            }
        }
        return false;
    }

    public function updateActivity($id) {
        $stmt = $this->db->prepare("UPDATE members SET last_activity = NOW() WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function setInitialPassword($id, $phone) {
        $hash = password_hash($phone, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE members SET password = ? WHERE id = ?");
        return $stmt->execute([$hash, $id]);
    }
}
?>
