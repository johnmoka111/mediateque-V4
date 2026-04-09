<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Model;

class LoginController extends Controller {
    public function showLogin() {
        $this->view('login');
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
             $id_input = trim($_POST['username'] ?? '');
             $password = $_POST['password'] ?? '';

             // 1. Essayer Identifiant Admin/Agent
             $userModel = new \App\Models\User();
             $user = $userModel->authenticate($id_input, $password);

             if ($user) {
                 Auth::login($user);
                 \App\Core\Audit::log("Connexion Admin", "Utilisateur: $id_input");
                 header("Location: dashboard");
                 exit();
             } 

             // 2. Sinon, Essayer Identifiant Membre (ID Universel)
             $memberModel = new \App\Models\Member();
             $member = $memberModel->authenticate($id_input, $password);

             if ($member) {
                 // Vérifier éligibilité (Catégorie + Statut + Expiration)
                 $eligibleCats = ['Étudiant', 'Chercheur', 'Scientifique'];
                 $isExpired = strtotime($member['date_expiration']) < time();

                 if (!in_array($member['categorie'], $eligibleCats)) {
                     header("Location: login?err=Accès E-Library réservé aux Étudiants/Chercheurs");
                     exit();
                 }
                 if ($member['status'] !== 'Actif' || $isExpired) {
                     header("Location: login?err=Votre carte est expirée ou suspendue");
                     exit();
                 }

                 // Connecter comme membre
                 if (session_status() === PHP_SESSION_NONE) session_start();
                 $_SESSION['member_id'] = $member['id'];
                 $_SESSION['member_uid'] = $member['universal_id'];
                 $_SESSION['member_name'] = $member['nom'] . ' ' . $member['postnom'];
                 $_SESSION['role'] = 'Lecteur';
                 
                 $memberModel->updateActivity($member['id']);
                 \App\Core\Audit::log("Connexion Lecteur", "Membre: " . $member['universal_id']);
                 
                 header("Location: e-library");
                 exit();
             }

             header("Location: login?err=Identifiants invalides");
             exit();
        }
    }

    public function logout() {
        Auth::logout();
    }
}
?>
