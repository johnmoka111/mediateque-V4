<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Member;

class ScanController extends Controller {

    // Les heures de fermeture sont désormais ramenées via App\Models\Setting

    public function showScanner() {
        $this->view('scan');
    }

    /**
     * Valide le QR code et retourne les infos du membre
     */
    public function validate() {
        $token = $_GET['token'] ?? '';
        $memberModel = new Member();

        $stmt = $memberModel->db->prepare(
            "SELECT id, nom, postnom, categorie, status, photo, date_expiration
             FROM members WHERE qr_token = ?"
        );
        $stmt->execute([$token]);
        $member = $stmt->fetch();

        if ($member) {
            if ($member['status'] === 'Suspendu') {
                $this->json([
                    'status'  => 'error',
                    'message' => 'COMPTE SUSPENDU (Fraude ou Sanction)',
                    'photo'   => $member['photo']
                ]);
                return;
            }

            $settingModel = new \App\Models\Setting();
            $closingTimeStr = $settingModel->getSettings()['closing_time'];
            $closingTs = strtotime(date('Y-m-d') . ' ' . $closingTimeStr);
            // On refuse l'accès 10 min avant la fermeture
            if (time() >= ($closingTs - 600)) {
                $this->json([
                    'status'  => 'error',
                    'message' => 'ACCÈS REFUSÉ ! Fermeture proche (' . date('H:i', $closingTs) . ')',
                    'photo'   => $member['photo']
                ]);
                return;
            }

            $days = ceil((strtotime($member['date_expiration']) - time()) / 86400);
            if ($days > 0) {
                // Vérification anti-fraude: Un seul scan par jour
                $sessionModel = new \App\Models\Session();
                $alreadyScanned = $sessionModel->hasScannedToday($member['id']);

                if ($alreadyScanned) {
                    $this->json([
                        'status'  => 'error',
                        'message' => "Déjà scanné aujourd'hui à " . date('H:i', strtotime($alreadyScanned['heure_debut'])) . " !",
                        'photo'   => $member['photo']
                    ]);
                } else {
                    $this->json(['status' => 'success', 'days' => $days] + $member);
                }
            } else {
                $this->json([
                    'status'  => 'error',
                    'message' => 'Carte expirée (' . $member['date_expiration'] . ')',
                    'photo'   => $member['photo']
                ]);
            }
        } else {
            $this->json(['status' => 'error', 'message' => 'Membre non trouvé']);
        }
    }

    /**
     * Signe la présence :
     *  1. Termine toute session ouverte AUJOURD'HUI pour ce membre (rescan)
     *  2. Termine toute session ouverte AUJOURD'HUI pour cette machine (libération)
     *  3. Crée une nouvelle session avec heure_debut = NOW()
     *     et heure_fin_estimee = saisie || 17:00 par défaut
     */
    public function signPresence() {
        \App\Core\Auth::check();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['status' => 'error', 'message' => 'Méthode non autorisée']);
            return;
        }

        $member_id     = (int) ($_POST['member_id']        ?? 0);
        $machine_code  = trim($_POST['machine_code']       ?? '');
        $heure_fin_est = trim($_POST['heure_fin_estimee']  ?? '');

        if (!$member_id) {
            $this->json(['status' => 'error', 'message' => 'Membre non identifié']);
            return;
        }

        $sessionModel = new \App\Models\Session();
        $settingModel = new \App\Models\Setting();
        $closingTime = $settingModel->getSettings()['closing_time'];

        // SCÉNARIO A : Agent de Sécurité (Simple Enregistrement d'Entrée)
        if ($_SESSION['role'] === 'Securite') {
            $alreadyIn = $sessionModel->getPendingEntrance();
            foreach($alreadyIn as $p) {
                if($p['member_id'] == $member_id) {
                    $this->json(['status' => 'error', 'message' => 'Membre déjà marqué comme entré']);
                    return;
                }
            }
            
            $sessionModel->createEntrance($member_id, date('Y-m-d'));
            $this->json(['status' => 'success', 'message' => 'Entrée physique validée']);
            return;
        }

        // SCÉNARIO B : Chef de Médiathèque / Admin (Attribution Machine)
        if (!$machine_code) {
            $this->json(['status' => 'error', 'message' => 'Veuillez assigner une machine']);
            return;
        }

        $closingTimeHm = date('H:i', strtotime($closingTime));
        if (!$heure_fin_est) $heure_fin_est = $closingTimeHm;

        if (!preg_match('/^\d{2}:\d{2}$/', $heure_fin_est)) {
            $this->json(['status' => 'error', 'message' => 'Format heure invalide (HH:MM)']);
            return;
        }

        $machineModel = new \App\Models\Machine();
        $sessionModel->autoClosePastSessions($closingTime);
        $sessionModel->terminateForMemberToday($member_id);
        $sessionModel->terminateForMachineToday($machine_code);
        $machineModel->setStatus($machine_code, 'Libre');

        if (!$machineModel->getByCode($machine_code)) {
            $machineModel->autoCreate($machine_code, "Poste $machine_code");
        }

        $sessionModel->createWithEstimate($member_id, $machine_code, date('Y-m-d'), $heure_fin_est . ':00');
        $machineModel->setStatus($machine_code, 'Occupé');

        $this->json(['status' => 'success', 'message' => 'Présence enregistrée']);
    }

    /**
     * Fermeture automatique à 15h30 :
     * Clôture toutes les sessions encore ouvertes de la journée passée ou après 17h
     * Appelé par un cron ou manuellement.
     */
    public function closeDay() {
        $sessionModel = new \App\Models\Session();
        $machineModel = new \App\Models\Machine();
        $settingModel = new \App\Models\Setting();
        $closingTime = $settingModel->getSettings()['closing_time'];
        $closingTimeHm = date('H:i', strtotime($closingTime));

        // Clôturer les sessions d'hier ou antérieures encore ouvertes
        $sessionModel->autoClosePastSessions($closingTime);

        // Clôturer les sessions d'aujourd'hui si heure actuelle >= fermeture
        if (date('H:i') >= $closingTimeHm) {
            $sessionModel->closeAllToday();
            $machineModel->db->prepare("UPDATE machines SET status = 'Libre'")->execute();
        }

        $this->json(['status' => 'success', 'message' => 'Journée clôturée']);
    }

    /**
     * Endpoint AJAX depuis le dashboard :
     * Retourne les sessions dont l'heure estimée (ou 17:00 par défaut) est passée
     * et dont l'alerte n'a pas encore été envoyée.
     */
    public function checkAlerts() {
        $now = date('H:i:s');
        $sessionModel = new \App\Models\Session();
        $settingModel = new \App\Models\Setting();
        $closingTime = $settingModel->getSettings()['closing_time'];

        $alerts = $sessionModel->getExpiredEstimates($closingTime);
        if (!empty($alerts)) {
            $ids = array_column($alerts, 'id');
            $sessionModel->markAlertsAsSent($ids);
        }

        $sessionModel->autoClosePastSessions($closingTime);
        $this->json(['alerts' => $alerts, 'server_time' => $now]);
    }

    public function finalizeSession() {
        \App\Core\Auth::check();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['status' => 'error', 'message' => 'Méthode non autorisée']);
            return;
        }

        $session_id    = (int) ($_POST['session_id'] ?? 0);
        $machine_code  = trim($_POST['machine_code'] ?? '');
        $book_id       = (int) ($_POST['book_id'] ?? 0);
        $heure_fin_est = trim($_POST['heure_fin_estimee'] ?? '');

        if (!$session_id) {
            $this->json(['status' => 'error', 'message' => 'Session introuvable']);
            return;
        }

        $sessionModel = new \App\Models\Session();
        $machineModel = new \App\Models\Machine();

        // Cas PC
        if ($machine_code) {
             if (!$machineModel->getByCode($machine_code)) {
                $machineModel->autoCreate($machine_code, "Poste $machine_code");
            }
            $sessionModel->assignMachineToSession($session_id, $machine_code, $heure_fin_est);
            $machineModel->setStatus($machine_code, 'Occupé');
            $this->json(['status' => 'success', 'message' => 'Machine attribuée avec succès']);
            return;
        }

        // Cas Livre
        if ($book_id) {
            $bookModel = new \App\Models\Book();
            $sessionModel->assignBookToSession($session_id, $book_id);
            $bookModel->setStatus($book_id, 'En Lecture Interne'); 
            $this->json(['status' => 'success', 'message' => 'Livre attribué avec succès']);
            return;
        }

        $this->json(['status' => 'error', 'message' => 'Veuillez choisir une ressource']);
    }
}
?>
