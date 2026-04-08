<?php
namespace App\Models;

use App\Core\Model;

class Machine extends Model {
    public function getAll() {
        return $this->db->query("SELECT * FROM machines ORDER BY code ASC")->fetchAll();
    }

    public function getByCode($code) {
        $stmt = $this->db->prepare("SELECT * FROM machines WHERE code = ?");
        $stmt->execute([$code]);
        return $stmt->fetch();
    }

    public function create($code, $label, $photo = 'machine_default.png') {
        $stmt = $this->db->prepare("INSERT IGNORE INTO machines (code, label, photo) VALUES (?, ?, ?)");
        return $stmt->execute([$code, $label, $photo]);
    }

    public function autoCreate($code, $label) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO machines (code, label) VALUES (?, ?)");
        return $stmt->execute([$code, $label]);
    }

    public function setStatus($code, $status) {
        $stmt = $this->db->prepare("UPDATE machines SET status = ? WHERE code = ?");
        return $stmt->execute([$status, $code]);
    }

    public function updatePhoto($code, $photo) {
        $stmt = $this->db->prepare("UPDATE machines SET photo = ? WHERE code = ?");
        return $stmt->execute([$photo, $code]);
    }

    public function update($old_code, $new_code, $label) {
        $stmt = $this->db->prepare("UPDATE machines SET code = ?, label = ? WHERE code = ?");
        return $stmt->execute([$new_code, $label, $old_code]);
    }

    public function delete($code) {
        $stmt = $this->db->prepare("DELETE FROM machines WHERE code = ?");
        return $stmt->execute([$code]);
    }
}
?>
