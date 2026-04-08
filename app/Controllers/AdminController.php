<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Models\Member;
use App\Models\Session;

class AdminController extends Controller {
    public function dashboard() {
        \App\Core\Auth::check();
        $memberModel = new Member();
        $sessionModel = new Session();

        $data = [
            'members' => $memberModel->getAll(10), // Limit to 10 latest on dashboard
            'stats_cats' => $memberModel->getStatsByCategory(),
            'total_members' => $memberModel->getTotalCount(),
            'active_sessions' => $sessionModel->getActive(),
            'Security' => \App\Core\Security::class
        ];

        $this->view('dashboard', $data);
    }

    public function membersList() {
        \App\Core\Auth::check();
        $memberModel = new Member();
        $data = [
            'members' => $memberModel->getAll(1000), // Get all
            'Security' => \App\Core\Security::class
        ];
        $this->view('members_list', $data);
    }

    public function editMember() {
        \App\Core\Auth::check();
        $id = \App\Core\Security::dehashId($_GET['h'] ?? '');
        if (!$id) die("ID invalide");
        
        $memberModel = new Member();
        $member = $memberModel->getById($id);
        $this->view('member_edit', ['member' => $member]);
    }

    public function updateMember() {
        \App\Core\Auth::check();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
             $id = $_POST['id'];
             $nom = $_POST['nom'];
             $cat = $_POST['categorie'];
             $status = $_POST['status'];

             $memberModel = new Member();
             
             if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
                 $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                 $finfo = finfo_open(FILEINFO_MIME_TYPE);
                 $mime = finfo_file($finfo, $_FILES['photo']['tmp_name']);
                 finfo_close($finfo);

                 if (in_array($mime, $allowed_mimes)) {
                     $ext = ($mime === 'image/jpeg') ? 'jpg' : explode('/', $mime)[1];
                     $photo = 'upd_' . time() . '.' . $ext;
                     move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo);
                     $memberModel->updatePhoto($id, $photo);
                 } else {
                     header("Location: dashboard?err=Format image invalide");
                     exit();
                 }
             }

             $memberModel->update($id, $nom, $cat, $status);
             header("Location: dashboard");
             exit();
        }
    }

    public function renewMember() {
        \App\Core\Auth::check();
        $id = \App\Core\Security::dehashId($_GET['h'] ?? '');
        $months = (int)($_GET['m'] ?? 1);
        
        $memberModel = new Member();
        $memberModel->renew($id, $months);
        
        header("Location: member-view?h=" . \App\Core\Security::hashId($id));
    }

    public function viewMember() {
        \App\Core\Auth::check();
        $id = \App\Core\Security::dehashId($_GET['h'] ?? '');
        if (!$id) die("ID invalide");
        
        $memberModel = new Member();
        $member = $memberModel->getById($id);
        $this->view('member_details', ['member' => $member]);
    }

    public function deleteMember() {
        \App\Core\Auth::check();
        $id = \App\Core\Security::dehashId($_GET['h'] ?? '');
        if ($id) {
             $memberModel = new Member();
             $memberModel->delete($id);
        }
        header("Location: members-list");
        exit();
    }

    public function bulkDeleteMembers() {
        \App\Core\Auth::check();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ids'])) {
            $ids = array_map(function($h) {
                return \App\Core\Security::dehashId($h);
            }, $_POST['ids']);
            
            $memberModel = new Member();
            $memberModel->bulkDelete(array_filter($ids));
        }
        header("Location: members-list");
        exit();
    }

    public function printBatch() {
        \App\Core\Auth::check();
        $memberModel = new Member();
        $members = $memberModel->getAll(100); // Get more for batch
        
        require_once __DIR__ . '/../Views/batch_print_logic.php';
    }

    public function reports() {
        $sessionModel = new Session();
        $date = $_GET['date'] ?? date('Y-m-d');
        $machine = $_GET['machine'] ?? '';

        $data = [
            'sessions' => $sessionModel->getHistory($date, $machine),
            'date_filter' => $date,
            'machine_filter' => $machine
        ];

        $this->view('usage_report', $data);
    }

    public function toggleSuspend() {
        \App\Core\Auth::check();
        $id = \App\Core\Security::dehashId($_GET['h'] ?? '');
        if ($id) {
            $memberModel = new Member();
            $memberModel->toggleStatus($id);
        }
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }

    public function generateCard() {
        $hash = $_GET['h'] ?? '';
        $id = Security::dehashId($hash);
        if (!$id) die("ID invalide");

        $memberModel = new Member();
        $member = $memberModel->getById($id);
        if (!$member) die("Membre non trouvé");

        // Logic from generate_card.php
        require_once __DIR__ . '/../Views/generate_card_logic.php'; 
    }
}
?>
