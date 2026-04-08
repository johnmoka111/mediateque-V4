<?php
namespace App\Models;

use App\Core\Model;

class Session extends Model {

    /**
     * Sessions actives AUJOURD'HUI uniquement (heure_fin IS NULL + date = aujourd'hui)
     * Les sessions d'hier sont auto-clôturées à 17:00
     */
    public function getActive() {
        // Auto-clôturer les sessions des jours précédents
        $this->db->prepare(
            "UPDATE sessions_machines
             SET heure_fin = CONCAT(date_session, ' 15:30:00')
             WHERE heure_fin IS NULL
               AND date_session < CURDATE()"
        )->execute();

        return $this->db->query(
            "SELECT s.id, s.machine_number, s.heure_debut, s.heure_fin_estimee, s.alerte_envoyee,
                    m.nom, m.postnom, m.photo
             FROM sessions_machines s
             JOIN members m ON s.member_id = m.id
             WHERE s.heure_fin IS NULL
               AND s.date_session = CURDATE()
             ORDER BY s.heure_debut DESC"
        )->fetchAll();
    }

    /**
     * Créer une session simple (ancienne méthode, conservée pour compatibilité)
     */
    public function create($member_id, $machine_num, $date) {
        $stmt = $this->db->prepare(
            "INSERT INTO sessions_machines (member_id, machine_number, date_session) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$member_id, $machine_num, $date]);
    }

    /**
     * Créer une session avec heure de fin estimée
     */
    public function createWithEstimate($member_id, $machine_num, $date, $heure_fin_estimee) {
        $stmt = $this->db->prepare(
            "INSERT INTO sessions_machines 
             (member_id, machine_number, date_session, heure_debut, heure_fin_estimee, alerte_envoyee)
             VALUES (?, ?, ?, NOW(), ?, 0)"
        );
        return $stmt->execute([$member_id, $machine_num, $date, $heure_fin_estimee]);
    }

    /**
     * Clôturer une session (libérer le poste)
     */
    public function terminate($id) {
        $stmt = $this->db->prepare(
            "UPDATE sessions_machines SET heure_fin = CURRENT_TIMESTAMP WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }

    public function terminateForMemberToday($member_id) {
        return $this->db->prepare("UPDATE sessions_machines SET heure_fin = NOW() WHERE member_id = ? AND heure_fin IS NULL")->execute([$member_id]);
    }

    public function terminateForMachineToday($machine_code) {
        return $this->db->prepare("UPDATE sessions_machines SET heure_fin = NOW() WHERE machine_number = ? AND heure_fin IS NULL")->execute([$machine_code]);
    }

    public function autoClosePastSessions($closingTime = '15:30:00') {
        return $this->db->prepare("UPDATE sessions_machines SET heure_fin = CONCAT(date_session, ' ', ?) WHERE heure_fin IS NULL AND date_session < CURDATE()")->execute([$closingTime]);
    }

    public function closeAllToday() {
        return $this->db->prepare("UPDATE sessions_machines SET heure_fin = NOW() WHERE heure_fin IS NULL AND date_session = CURDATE()")->execute();
    }

    public function hasScannedToday($member_id) {
        $stmt = $this->db->prepare("SELECT heure_debut FROM sessions_machines WHERE member_id = ? AND date_session = CURDATE() ORDER BY id DESC LIMIT 1");
        $stmt->execute([$member_id]);
        return $stmt->fetch();
    }

    /**
     * Vérifier si un poste est occupé
     */
    public function isMachineOccupied($machine_num) {
        $stmt = $this->db->prepare(
            "SELECT id FROM sessions_machines WHERE machine_number = ? AND heure_fin IS NULL"
        );
        $stmt->execute([$machine_num]);
        return $stmt->fetch() !== false;
    }

    /**
     * Historique des sessions avec filtres date / machine
     */
    public function getHistory($date, $machine = '') {
        $query  = "SELECT s.*, m.nom, m.postnom, m.categorie 
                   FROM sessions_machines s 
                   JOIN members m ON s.member_id = m.id 
                   WHERE s.date_session = ?";
        $params = [$date];
        if ($machine) {
            $query  .= " AND s.machine_number = ?";
            $params[] = $machine;
        }
        $query .= " ORDER BY s.heure_debut DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Sessions dont le temps estimé est écoulé et l'alerte non encore envoyée
     */
    public function getExpiredEstimates($closingTime = '15:30:00') {
        $now  = date('H:i:s');
        $stmt = $this->db->prepare(
            "SELECT sm.id, sm.machine_number, sm.heure_debut, sm.heure_fin_estimee,
                    m.nom, m.postnom, m.photo
             FROM sessions_machines sm
             JOIN members m ON m.id = sm.member_id
             WHERE sm.heure_fin IS NULL
               AND sm.alerte_envoyee = 0
               AND sm.date_session = CURDATE()
               AND (
                   (sm.heure_fin_estimee IS NOT NULL AND sm.heure_fin_estimee <= ?)
                   OR
                   (sm.heure_fin_estimee IS NULL AND ? >= ?)
               )"
        );
        $stmt->execute([$now, $now, $closingTime]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Marquer les alertes comme envoyées
     */
    public function markAlertsAsSent(array $ids) {
        if (empty($ids)) return;
        $ph = implode(',', array_fill(0, count($ids), '?'));
        $this->db->prepare("UPDATE sessions_machines SET alerte_envoyee = 1 WHERE id IN ($ph)")
                 ->execute($ids);
    }
}
?>
