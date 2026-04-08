<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Member;

class EnrollmentController extends Controller {
    public function showForm() {
        \App\Core\Auth::check();
        $this->view('enroll');
    }

    public function save() {
        \App\Core\Auth::check();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
             $memberModel = new Member();
             
             require_once __DIR__ . '/../Core/db.php';
             global $pdo;

             // Check if already exists
             $stmt = $pdo->prepare("SELECT id FROM members WHERE email = ? OR telephone = ?");
             $stmt->execute([$_POST['email'], $_POST['telephone']]);
             if ($stmt->fetch()) {
                 header("Location: enroll?err=Duplicate");
                 exit();
             }

             require_once __DIR__ . '/../Core/functions.php';
            $qr_token = \App\Core\generateQRToken();
            $categorie = $_POST['categorie'] ?? 'O'; // 'O' pour Other par défaut
            $universal_id = \App\Core\generateUniversalId($categorie);
            $validite_mois = isset($_POST['validite_mois']) ? (int)$_POST['validite_mois'] : 1;
            $date_inscription = date('Y-m-d');
            $date_expiration = date('Y-m-d', strtotime($date_inscription . " + $validite_mois months"));
            
            // Photo upload: Sécurisation MIME type
            $photo_name = '';
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
                $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $_FILES['photo']['tmp_name']);
                finfo_close($finfo);

                if (in_array($mime, $allowed_mimes)) {
                    $ext = ($mime === 'image/jpeg') ? 'jpg' : explode('/', $mime)[1];
                    $photo_name = 'mem_' . time() . '_' . $qr_token . '.' . $ext;
                    move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo_name);
                } else {
                    header("Location: enroll?err=Invalid Photo Format");
                    exit();
                }
            }

            $data = [
                'universal_id' => $universal_id,
                'nom' => $_POST['nom'],
                'postnom' => $_POST['postnom'],
                'email' => $_POST['email'],
                'telephone' => $_POST['telephone'],
                'categorie' => $_POST['categorie'],
                'formule_abonnement' => $_POST['formule_abonnement'] ?? '5 USD - Ordinateur & Internet',
                'date_inscription' => $date_inscription,
                'date_expiration' => $date_expiration,
                'qr_token' => $qr_token,
                'photo' => $photo_name
            ];

            if ($memberModel->save($data)) {
                $member_id = $memberModel->db->lastInsertId();
                
                // Welcome email
                require_once __DIR__ . '/../Core/mailer.php';
                $host = $_SERVER['HTTP_HOST'];
                $subject = "Bienvenue à la MEDIATECH !";
                $body = "Bonjour {$data['nom']},<br><br>Votre inscription est validée. Vous pouvez télécharger votre carte ici: <a href='http://$host/MEDIATEQUE-eckart/generate-card?h=" . \App\Core\Security::hashId($member_id) . "'>Télécharger ma carte PDF</a>";
                \App\Core\sendMediatechEmail($data['email'], $subject, $body);

                header("Location: dashboard?msg=Member added successfully");
                exit();
            }
        }
    }
}
?>
