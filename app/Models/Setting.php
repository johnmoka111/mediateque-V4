<?php
namespace App\Models;

use App\Core\Model;

class Setting extends Model {
    public function getSettings() {
        $stmt = $this->db->prepare("SELECT * FROM settings WHERE id = 1");
        $stmt->execute();
        $res = $stmt->fetch();
        // Fallback si la table est vide pour une raison quelconque
        if (!$res) {
            $this->db->query("INSERT IGNORE INTO settings (id, closing_time) VALUES (1, '15:30:00')");
            return ['id' => 1, 'logo_watermark' => 'default_watermark.png', 'closing_time' => '15:30:00'];
        }
        return $res;
    }

    public function updateLogo($logo) {
        $stmt = $this->db->prepare("UPDATE settings SET logo_watermark = ? WHERE id = 1");
        return $stmt->execute([$logo]);
    }

    public function updateClosingTime($time) {
        $stmt = $this->db->prepare("UPDATE settings SET closing_time = ? WHERE id = 1");
        return $stmt->execute([$time]);
    }
}
?>
