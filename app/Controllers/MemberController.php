<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Member;

class MemberController extends Controller {

    private function checkAuth() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['member_id'])) {
            header('Location: login');
            exit;
        }
    }

    public function profile() {
        $this->checkAuth();
        $memberModel = new Member();
        $member = $memberModel->getById($_SESSION['member_id']);
        
        $this->view('member_profile', ['member' => $member]);
    }

    public function updateProfile() {
        $this->checkAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $memberModel = new Member();
            $id = $_SESSION['member_id'];
            
            // Name update
            $nom = trim($_POST['nom'] ?? '');
            $postnom = trim($_POST['postnom'] ?? '');
            if ($nom && $postnom) {
                $memberModel->updateBasicInfo($id, $nom, $postnom);
                $_SESSION['member_name'] = $nom . ' ' . $postnom;
            }

            // Password change
            if (!empty($_POST['new_password'])) {
                $memberModel->setInitialPassword($id, $_POST['new_password']);
            }

            // Photo change
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
                $photo = 'member_' . time() . '.jpg';
                move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo);
                $memberModel->updatePhoto($id, $photo);
            }

            \App\Core\Audit::log("Mise à jour Profil", "Membre a modifié ses informations d'identité");
            header('Location: e-library?msg=Profil mis à jour');
            exit;
        }
    }
}
?>
