<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Session;
use App\Models\Machine;
class MachineController extends Controller {
    public function manage() {
        \App\Core\Auth::check();
        $machineModel = new Machine();
        $machines = $machineModel->getAll();
        $this->view('manage_machines', ['machines' => $machines]);
    }

    public function save() {
        \App\Core\Auth::check();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
             $code = $_POST['code'];
             $label = $_POST['label'];
             
             $photo = 'machine_default.png';
             if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
                 $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                 $finfo = finfo_open(FILEINFO_MIME_TYPE);
                 $mime = finfo_file($finfo, $_FILES['photo']['tmp_name']);
                 finfo_close($finfo);

                 if (in_array($mime, $allowed_mimes)) {
                     $ext = ($mime === 'image/jpeg') ? 'jpg' : explode('/', $mime)[1];
                     $photo = 'mach_' . time() . '.' . $ext;
                     move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo);
                 } else {
                     header("Location: machines?err=Format image invalide");
                     exit();
                 }
             }
             
             $machineModel = new Machine();
             $machineModel->create($code, $label, $photo);
             header("Location: machines?msg=Poste créé avec succès&success_qr=" . $code);
             exit();
        }
        header("Location: machines");
    }

    public function assign() {
        \App\Core\Auth::check();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $member_id = $_POST['member_id'];
            $machine_code = $_POST['machine_code'];

            $machineModel = new Machine();
            $sessionModel = new Session();

            // Check if machine code exists
            $machine = $machineModel->getByCode($machine_code);

            if (!$machine) {
                // Auto-create machine if not exists
                $machineModel->autoCreate($machine_code, "Poste $machine_code");
            }
            
            // Assign session (supposant que la méthode existe dans Session, sinon l'ajoutons à l'étape suivante, pour le moment injectons la DB ici ou utilisons le Model)
            // On le fera propre :
            require_once __DIR__ . '/../Core/db.php';
            global $pdo; // Gardé temporairement juste pour insérer la session avant de refacto Session
            $stmt = $pdo->prepare("INSERT INTO sessions_machines (member_id, machine_number, date_session) VALUES (?, ?, ?)");
            $stmt->execute([$member_id, $machine_code, date('Y-m-d')]);
            
            // Update status
            $machineModel->setStatus($machine_code, 'Occupé');
            
            $this->json(['status' => 'success']);
        }
    }

    public function liberate() {
        $id = $_GET['id'] ?? '';
        if ($id) {
            $machineModel = new Machine();
            require_once __DIR__ . '/../Core/db.php';
            global $pdo; // Gardé temporairement pour retrouver la machine_number avant de refacto Session

            // Retrouver la machine de cette session
            $stmt = $pdo->prepare("SELECT machine_number FROM sessions_machines WHERE id = ?");
            $stmt->execute([$id]);
            $machine_num = $stmt->fetchColumn();

            $sessionModel = new Session();
            $sessionModel->terminate($id);

            if ($machine_num) {
                $machineModel->setStatus($machine_num, 'Libre');
            }
        }
        header("Location: dashboard");
        exit();
    }
    public function edit() {
        \App\Core\Auth::check();
        $code = $_GET['code'] ?? '';
        $machineModel = new Machine();
        $machine = $machineModel->getByCode($code);
        $this->view('machine_edit', ['machine' => $machine]);
    }

    public function update() {
        \App\Core\Auth::check();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
             $machineModel = new Machine();

             if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
                 $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                 $finfo = finfo_open(FILEINFO_MIME_TYPE);
                 $mime = finfo_file($finfo, $_FILES['photo']['tmp_name']);
                 finfo_close($finfo);

                 if (in_array($mime, $allowed_mimes)) {
                     $ext = ($mime === 'image/jpeg') ? 'jpg' : explode('/', $mime)[1];
                     $photo = 'mach_' . time() . '.' . $ext;
                     move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo);
                     $machineModel->updatePhoto($old_code, $photo);
                 } else {
                     header("Location: machines?err=Format image invalide");
                     exit();
                 }
             }

             $machineModel->update($old_code, $code, $label);
        }
        header("Location: machines");
        exit();
    }

    public function delete() {
        \App\Core\Auth::check();
        $code = $_GET['code'] ?? '';
        $machineModel = new Machine();
        $machineModel->delete($code);
        header("Location: machines?msg=Poste supprimé avec succès");
        exit();
    }
}
?>
