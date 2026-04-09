<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AgentController extends Controller {
    
    // Sécurité stricte: Seuls Admin et SuperAdmin peuvent gérer le personnel.
    private function checkAccess() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: login');
            exit;
        }
        if (!in_array($_SESSION['role'], ['Admin', 'SuperAdmin'])) {
            header('Location: dashboard');
            exit;
        }
    }

    public function index() {
        $this->checkAccess();
        $userModel = new User();
        $agents = $userModel->getAllAgents();
        $this->view('agents', ['agents' => $agents]);
    }

    public function save() {
        $this->checkAccess();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom_agent = trim($_POST['nom_agent'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $role = $_POST['role'] ?? 'Securite';
            
            if ($nom_agent && $username && $password) {
                // S'assurer qu'on ne peut pas créer un SuperAdmin via interface
                if ($role === 'SuperAdmin' && $_SESSION['role'] !== 'SuperAdmin') {
                    $role = 'Admin';
                }
                
                $userModel = new User();
                try {
                    $userModel->addAgent($nom_agent, $username, $password, $role);
                } catch (\PDOException $e) {
                    // Ignorer s'il y a un doublon de nom d'utilisateur et juste rediriger pour l'instant
                }
            }
        }
        header('Location: agents');
        exit;
    }

    public function delete() {
        $this->checkAccess();
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            // L'utilisateur ne peut pas se supprimer lui-même
            if ($id !== $_SESSION['user_id']) {
                $userModel = new User();
                $userModel->deleteAgent($id);
            }
        }
        header('Location: agents');
        exit;
    }
}
?>
