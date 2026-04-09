<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Book;

class BookController extends Controller {

    private function checkAccess() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: login');
            exit;
        }
    }

    public function index() {
        $this->checkAccess();
        $bookModel = new Book();
        $books = $bookModel->getAll();
        $this->view('library', ['books' => $books]);
    }

    public function listView() {
        $this->checkAccess();
        $bookModel = new Book();
        $books = $bookModel->getAll();
        $this->view('books_list', ['books' => $books]);
    }

    public function save() {
        $this->checkAccess();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            $titre = trim($_POST['titre'] ?? '');
            $edition = trim($_POST['numero_edition'] ?? '');
            $type = $_POST['type'] ?? 'Livre';
            $description = $_POST['description'] ?? '';
            
            $photo = null;
            if (isset($_FILES['couverture']) && $_FILES['couverture']['error'] === 0) {
                 $photo = 'cover_' . bin2hex(random_bytes(4)) . '.jpg';
                 move_uploaded_file($_FILES['couverture']['tmp_name'], 'uploads/' . $photo);
            }

            $pdfPath = null;
            if (isset($_FILES['book_file']) && $_FILES['book_file']['error'] === 0) {
                 $pdfName = 'digital_' . bin2hex(random_bytes(8)) . '.pdf';
                 if (move_uploaded_file($_FILES['book_file']['tmp_name'], 'uploads/books/' . $pdfName)) {
                     $pdfPath = $pdfName;
                 }
            }

            $bookModel = new Book();
            if ($id) {
                // Update
                $bookModel->update($id, $titre, $edition, $description, $type, $photo, $pdfPath);
                \App\Core\Audit::log("Modif Livre", "Ouvrage ID: $id ($titre)");
            } else {
                // Create
                if ($titre) {
                    $bookModel->create($titre, $edition, $description, $type, $photo ?? 'book_default.png', $pdfPath);
                    \App\Core\Audit::log("Ajout Livre", "Ouvrage : $titre" . ($pdfPath ? " (version numérique incluse)" : ""));
                }
            }
        }
        header('Location: library');
        exit;
    }

    public function search() {
        $this->checkAccess();
        $q = $_GET['q'] ?? '';
        $bookModel = new Book();
        $books = $bookModel->search($q);
        $this->json($books);
    }

    public function createLoan() {
        $this->checkAccess();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $book_id = (int)$_POST['book_id'];
            $member_id = (int)$_POST['member_id'];
            $date_retour = $_POST['date_retour'];

            if ($book_id && $member_id && $date_retour) {
                $bookModel = new Book();
                $loanId = $bookModel->loan($book_id, $member_id, $date_retour);
                
                // Si le membre avait une session de lecture en cours, on la termine
                $sessionModel = new \App\Models\Session();
                $sessionModel->terminateForMemberToday($member_id);

                $this->json(['status' => 'success', 'loan_id' => $loanId]);
                return;
            }
        }
        $this->json(['status' => 'error', 'message' => 'Données invalides']);
    }

    public function receipt() {
        $this->checkAccess();
        $loanId = (int)($_GET['id'] ?? 0);
        
        $bookModel = new Book();
        $loanData = $bookModel->getLoanDetails($loanId);
        
        if (!$loanData) {
            die("Emprunt non trouvé.");
        }
        
        $this->view('loan_receipt', ['loan' => $loanData]);
    }
    public function delete() {
        $this->checkAccess();
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            $bookModel = new Book();
            $bookModel->delete($id);
            \App\Core\Audit::log("Suppression Livre", "ID: $id");
        }
        header('Location: library?msg=Ouvrage supprimé');
        exit;
    }
    public function readerPortal() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['member_id'])) {
            header('Location: login?err=Session expirée');
            exit;
        }

        $memberModel = new \App\Models\Member();
        $memberModel->updateActivity($_SESSION['member_id']);

        $bookModel = new Book();
        $books = $bookModel->getAll(100); // Plenty for digital shelf
        
        $this->view('reader_dashboard', ['books' => $books]);
    }

    public function readBook() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['member_id'])) {
            header('Location: login?err=Session expirée');
            exit;
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: e-library');
            exit;
        }

        $bookModel = new Book();
        $book = $bookModel->getById($id);

        if (!$book || !$book['file_path']) {
            header('Location: e-library?err=Ce livre n\'est pas disponible au format numérique');
            exit;
        }

        // Audit de lecture
        \App\Core\Audit::log("Lecture Livre", "Ouvrage: " . $book['titre']);

        $this->view('read_book', ['book' => $book]);
    }
}
?>
