<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Models\Member;
use App\Models\Session;
use App\Models\Book;

require_once __DIR__ . '/../../vendor/fpdf/fpdf.php';

// Custom Class for Opacity (Moved outside to avoid nesting error)
class AlphaPDF extends \FPDF {
    var $extgstates = array();
    function SetAlpha($alpha, $bm='Normal') {
        $gs = $this->AddExtGState(array('ca'=>$alpha, 'CA'=>$alpha, 'BM'=>'/'.$bm));
        $this->SetExtGState($gs);
    }
    function AddExtGState($parms) {
        $n = count($this->extgstates)+1;
        $this->extgstates[$n]['parms'] = $parms;
        return $n;
    }
    function SetExtGState($gs) { $this->_out(sprintf('/GS%d gs', $gs)); }
    function _putextgstates() {
        for($i=1;$i<=count($this->extgstates);$i++) {
            $this->_newobj(); $this->extgstates[$i]['n'] = $this->n;
            $this->_put('<</Type /ExtGState');
            $parms = $this->extgstates[$i]['parms'];
            $this->_put(sprintf(' /ca %.3F', $parms['ca']));
            $this->_put(sprintf(' /CA %.3F', $parms['CA']));
            $this->_put(' /BM '.$parms['BM']);
            $this->_put('>>'); $this->_put('endobj');
        }
    }
    function _putresourcedict() {
        parent::_putresourcedict(); $this->_put(' /ExtGState <<');
        foreach($this->extgstates as $k=>$v) $this->_put('/GS'.$k.' '.$v['n'].' 0 R');
        $this->_put('>>');
    }
    function _putresources() { $this->_putextgstates(); parent::_putresources(); }

    // CIRCULAR CLIPPING
    function ClippingCircle($x, $y, $r) {
        $x *= $this->k; $y = ($this->h-$y)*$this->k; $r *= $this->k;
        $this->_out(sprintf('q %.2F %.2F m %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c W n',
            $x+$r, $y, $x+$r, $y+$r*0.552, $x+$r*0.552, $y+$r, $x, $y+$r, 
            $x-$r*0.552, $y+$r, $x-$r, $y+$r*0.552, $x-$r, $y, 
            $x-$r, $y-$r*0.552, $x-$r*0.552, $y-$r, $x, $y-$r, 
            $x+$r*0.552, $y-$r, $x+$r, $y-$r*0.552, $x+$r, $y));
    }
    function UnsetClipping() { $this->_out('Q'); }

    function Circle($x, $y, $r, $style='D') {
        $this->Ellipse($x, $y, $r, $r, $style);
    }

    function Ellipse($x, $y, $rx, $ry, $style='D') {
        if($style=='F') $op='f';
        elseif($style=='FD' || $style=='DF') $op='B';
        else $op='S';
        $lx=4/3*(M_SQRT2-1)*$rx; $ly=4/3*(M_SQRT2-1)*$ry;
        $k=$this->k; $h=$this->h;
        $this->_out(sprintf('%.2F %.2F m %.2F %.2F %.2F %.2F %.2F %.2F c',
            ($x+$rx)*$k, ($h-$y)*$k,
            ($x+$rx)*$k, ($h-($y-$ly))*$k,
            ($x+$lx)*$k, ($h-($y-$ry))*$k,
            $x*$k, ($h-($y-$ry))*$k));
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
            ($x-$lx)*$k, ($h-($y-$ry))*$k,
            ($x-$rx)*$k, ($h-($y-$ly))*$k,
            ($x-$rx)*$k, ($h-$y)*$k));
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
            ($x-$rx)*$k, ($h-($y+$ly))*$k,
            ($x-$lx)*$k, ($h-($y+$ry))*$k,
            $x*$k, ($h-($y+$ry))*$k));
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c %s',
            ($x+$lx)*$k, ($h-($y+$ry))*$k,
            ($x+$rx)*$k, ($h-($y+$ly))*$k,
            ($x+$rx)*$k, ($h-$y)*$k,
            $op));
    }
}

class AdminController extends Controller {
    public function dashboard() {
        \App\Core\Auth::check();
        
        if ($_SESSION['role'] === 'Securite') {
            header('Location: scan');
            exit;
        }

        $memberModel = new Member();
        $sessionModel = new Session();
        
        // Membres considérés comme "En ligne" (activité < 5 min)
        $stmt = $sessionModel->db->query("SELECT * FROM members WHERE last_activity > DATE_SUB(NOW(), INTERVAL 5 MINUTE) AND status = 'Actif'");
        $online_members = $stmt->fetchAll();

        $data = [
            'members' => $memberModel->getAll(10),
            'stats_cats' => $memberModel->getStatsByCategory(),
            'total_members' => $memberModel->getTotalCount(),
            'active_sessions' => $sessionModel->getActive(),
            'pending_sessions' => $sessionModel->getPendingEntrance(),
            'active_loans' => (new \App\Models\Book())->getActiveLoans(),
            'occupancy_rate' => $sessionModel->getOccupancyRate(),
            'online_members' => $online_members,
            'Security' => \App\Core\Security::class
        ];

        $this->view('dashboard', $data);
    }

    public function auditLogs() {
        \App\Core\Auth::check();
        if ($_SESSION['role'] !== 'SuperAdmin') {
            header('Location: dashboard?err=Accès réservé au SuperAdmin');
            exit;
        }

        $sessionModel = new Session(); // Using shared DB connection
        $logs = $sessionModel->db->query("SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT 500")->fetchAll();
        
        $this->view('admin_audit', ['logs' => $logs]);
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
        \App\Core\Auth::check();
        $sessionModel = new Session();
        $memberModel  = new Member();
        $bookModel    = new Book();

        $date    = $_GET['date'] ?? date('Y-m-d');
        $machine = $_GET['machine'] ?? '';

        $data = [
            'sessions'       => $sessionModel->getHistory($date, $machine),
            'daily_trend'    => $sessionModel->getDailyTrend(30),
            'peak_hours'     => $sessionModel->getPeakHours(),
            'categories'     => $memberModel->getStatsByCategory(),
            'popular_books'  => $bookModel->getPopularBooks(5),
            'top_member'     => $memberModel->getTopMember(),
            'occupancy_rate' => $sessionModel->getOccupancyRate(), // DYNAMIQUE
            'date_filter'    => $date,
            'machine_filter' => $machine
        ];

        $this->view('reports', $data);
    }

    public function exportPDF() {
        \App\Core\Auth::check();
        $sessionModel = new Session();
        $type = $_GET['type'] ?? 'daily';
        
        $labels = ['daily' => 'Journalier', 'weekly' => 'Hebdomadaire', 'monthly' => 'Mensuel'];
        $typeLabel = $labels[$type] ?? 'Personnalisé';

        $dateStart = date('Y-m-d');
        if ($type === 'weekly') $dateStart = date('Y-m-d', strtotime('-7 days'));
        if ($type === 'monthly') $dateStart = date('Y-m-d', strtotime('-30 days'));

        $query = "SELECT s.*, m.nom, m.postnom, m.categorie FROM sessions_machines s JOIN members m ON s.member_id = m.id WHERE s.date_session >= ? ORDER BY s.date_session DESC";
        $stmt = $sessionModel->db->prepare($query);
        $stmt->execute([$dateStart]);
        $rows = $stmt->fetchAll();

        $pdf = new \App\Controllers\AlphaPDF('P', 'mm', 'A4');
        $pdf->SetMargins(15, 15, 15);
        $pdf->AddPage();
        
        // --- 0. BORDURE DE PAGE (Cadre Pro) ---
        $pdf->SetDrawColor(203, 213, 225); // Slate 300
        $pdf->SetLineWidth(0.1);
        $pdf->Rect(10, 10, 190, 277);

        // --- 1. HEADER INSTITUTIONNEL ---
        $logoPath = 'assets/logo.png';
        if (file_exists($logoPath)) {
            $pdf->Image($logoPath, 15, 15, 22);
        }
        
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->SetXY(45, 15);
        $pdf->Cell(100, 8, utf8_decode('ECKA MÉDIATHÈQUE'), 0, 0, 'L');
        
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetTextColor(100, 116, 139);
        $pdf->SetXY(145, 15);
        $pdf->Cell(50, 4, utf8_decode('RÉF: RPT-' . date('Ymd-Hi')), 0, 1, 'R');
        $pdf->SetX(145);
        $pdf->Cell(50, 4, utf8_decode('ÉDITION: ' . date('d/m/Y')), 0, 1, 'R');
        
        $pdf->Ln(15);
        $pdf->SetDrawColor(15, 23, 42);
        $pdf->SetLineWidth(0.5);
        $pdf->Line(15, 40, 195, 40);

        // --- 2. RÉSUMÉ ANALYTIQUE ---
        $totalSessions = count($rows);
        $uniqueMembers = count(array_unique(array_column($rows, 'member_id')));
        
        $pdf->SetXY(15, 45);
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->Cell(0, 10, utf8_decode('RAPPORT D\'ACTIVITÉ ' . strtoupper($typeLabel)), 0, 1, 'L');
        
        // Stats Boxes
        $pdf->SetFillColor(248, 250, 252);
        $pdf->Rect(15, 58, 180, 20, 'F');
        
        $pdf->SetXY(20, 62);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetTextColor(100, 116, 139);
        $pdf->Cell(40, 4, 'TOTAL DES SESSIONS', 0, 0, 'L');
        $pdf->Cell(40, 4, 'MEMBRES UNIQUES', 0, 0, 'L');
        $pdf->Cell(40, 4, utf8_decode('PÉRIODE'), 0, 1, 'L');
        
        $pdf->SetX(20);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->SetTextColor(79, 70, 229);
        $pdf->Cell(40, 8, $totalSessions, 0, 0, 'L');
        $pdf->Cell(40, 8, $uniqueMembers, 0, 0, 'L');
        $pdf->Cell(40, 8, $typeLabel, 0, 1, 'L');
        
        $pdf->Ln(10);

        // --- 3. WATERMARK DISCRET ---
        if (file_exists($logoPath)) {
            $pdf->SetAlpha(0.04);
            $pdf->Image($logoPath, 55, 100, 100, 100); 
            $pdf->SetAlpha(1);
        }

        // --- 4. TABLEAU DES DONNÉES ---
        $pdf->SetFillColor(15, 23, 42); 
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Arial', 'B', 8);
        
        $pdf->Cell(55, 9, 'MEMBRE / ADHERENT', 0, 0, 'L', true);
        $pdf->Cell(25, 9, 'POSTE', 0, 0, 'C', true);
        $pdf->Cell(25, 9, 'DATE', 0, 0, 'C', true);
        $pdf->Cell(20, 9, 'ENTREE', 0, 0, 'C', true);
        $pdf->Cell(20, 9, 'SORTIE', 0, 0, 'C', true);
        $pdf->Cell(35, 9, 'STATUT', 0, 1, 'C', true);

        $pdf->SetFont('Arial', '', 8);
        $pdf->SetTextColor(51, 65, 85);
        $fill = false;

        foreach ($rows as $r) {
            $pdf->Cell(55, 7, utf8_decode(strtoupper($r['nom'] . ' ' . $r['postnom'])), 'B', 0, 'L', $fill);
            $pdf->Cell(25, 7, ($r['machine_number'] ?: 'LIVRE'), 'B', 0, 'C', $fill);
            $pdf->Cell(25, 7, date('d/m/y', strtotime($r['date_session'])), 'B', 0, 'C', $fill);
            $pdf->Cell(20, 7, substr($r['heure_debut'], 11, 5), 'B', 0, 'C', $fill);
            $pdf->Cell(20, 7, ($r['heure_fin'] ? substr($r['heure_fin'], 11, 5) : '--:--'), 'B', 0, 'C', $fill);
            $pdf->Cell(35, 7, utf8_decode($r['statut_session']), 'B', 1, 'C', $fill);
            $fill = !$fill;
        }

        // --- 5. BLOC DE SIGNATURE ---
        $pdf->Ln(20);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->Cell(90, 5, utf8_decode('Le Responsable de la Bibliothèque'), 0, 0, 'C');
        $pdf->Cell(90, 5, utf8_decode('Le Contrôleur Qualité'), 0, 1, 'C');
        
        $pdf->Ln(15);
        $pdf->Cell(90, 5, '......................................................', 0, 0, 'C');
        $pdf->Cell(90, 5, '......................................................', 0, 1, 'C');

        // --- 6. FOOTER ---
        $pdf->SetY(-15);
        $pdf->SetFont('Arial', 'I', 7);
        $pdf->SetTextColor(148, 163, 184);
        $pdf->Cell(0, 10, utf8_decode('Document Certifié - ECKA Médiathèque © ' . date('Y') . ' - Page 1/1'), 0, 0, 'C');

        $pdf->Output('D', 'Rapport_' . $type . '_' . date('Y-m-d') . '.pdf');
        exit();
    }

    public function usageLog() {
        \App\Core\Auth::check();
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
    public function printMachinesQR() {
        \App\Core\Auth::check();
        $machineModel = new \App\Models\Machine();
        $machines = $machineModel->getAll();
        $this->view('machines_print', ['machines' => $machines]);
    }

    public function machineQRPDF() {
        \App\Core\Auth::check();
        $code = $_GET['code'] ?? '';
        $this->view('machine_qr_single', ['code' => $code]);
    }

    public function printBooksQR() {
        \App\Core\Auth::check();
        $bookModel = new \App\Models\Book();
        $books = $bookModel->getAll(500); 
        $this->view('books_print', ['books' => $books]);
    }

    public function usagePrint() {
        \App\Core\Auth::check();
        $sessionModel = new Session();
        $type = $_GET['type'] ?? 'daily';
        
        $labels = ['daily' => 'Journalier', 'weekly' => 'Hebdomadaire', 'monthly' => 'Mensuel'];
        $typeLabel = $labels[$type] ?? 'Personnalisé';

        $dateStart = date('Y-m-d');
        if ($type === 'weekly') $dateStart = date('Y-m-d', strtotime('-7 days'));
        if ($type === 'monthly') $dateStart = date('Y-m-d', strtotime('-30 days'));

        $query = "SELECT s.*, m.nom, m.postnom, m.categorie FROM sessions_machines s JOIN members m ON s.member_id = m.id WHERE s.date_session >= ? ORDER BY s.date_session DESC";
        $stmt = $sessionModel->db->prepare($query);
        $stmt->execute([$dateStart]);
        $rows = $stmt->fetchAll();

        $this->view('usage_print', [
            'rows' => $rows, 
            'typeLabel' => $typeLabel, 
            'dateStart' => $dateStart
        ]);
    }

    public function profile() {
        \App\Core\Auth::check();
        $db = (new \App\Core\Model())->db;
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        $this->view('admin_profile', ['user' => $user]);
    }

    public function updateProfile() {
        \App\Core\Auth::check();
        $db = (new \App\Core\Model())->db;
        $name = $_POST['nom_agent'];
        $username = $_POST['username'];
        $pass = $_POST['new_password'];
        $id = $_SESSION['user_id'];
        
        $photoName = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES['photo']['tmp_name'];
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $photoName = 'admin_' . $id . '_' . time() . '.' . $ext;
            move_uploaded_file($tmp, __DIR__ . '/../../uploads/' . $photoName);
        }

        if ($photoName) {
            if (!empty($pass)) {
                $hashed = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE users SET nom_agent = ?, username = ?, password = ?, photo = ? WHERE id = ?");
                $stmt->execute([$name, $username, $hashed, $photoName, $id]);
            } else {
                $stmt = $db->prepare("UPDATE users SET nom_agent = ?, username = ?, photo = ? WHERE id = ?");
                $stmt->execute([$name, $username, $photoName, $id]);
            }
            $_SESSION['photo'] = $photoName;
        } else {
            if (!empty($pass)) {
                $hashed = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE users SET nom_agent = ?, username = ?, password = ? WHERE id = ?");
                $stmt->execute([$name, $username, $hashed, $id]);
            } else {
                $stmt = $db->prepare("UPDATE users SET nom_agent = ?, username = ? WHERE id = ?");
                $stmt->execute([$name, $username, $id]);
            }
        }

        $_SESSION['nom_agent'] = $name;
        $_SESSION['username'] = $username;
        header('Location: admin-profile?success=1');
        exit();
    }
}
?>
