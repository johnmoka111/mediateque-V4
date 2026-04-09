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
    public function myFavorites() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['member_id'])) {
            header('Location: login'); exit;
        }

        $bookModel = new Book();
        // Fetch strictly manual favorites for this screen
        $stmt = $bookModel->db->prepare("
            SELECT b.* 
            FROM books b 
            JOIN member_favorites mf ON mf.book_id = b.id 
            WHERE mf.member_id = ? 
            ORDER BY mf.created_at DESC
        ");
        $stmt->execute([$_SESSION['member_id']]);
        $favorites = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('my_favorites', ['favorites' => $favorites]);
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
        $mostRead = $bookModel->getMostReadByType(8);
        $myFavorites = $bookModel->getPersonalFavorites($_SESSION['member_id'], 6);
        
        $this->view('reader_dashboard', [
            'books' => $books,
            'mostRead' => $mostRead,
            'myFavorites' => $myFavorites
        ]);
    }

    public function logReadingTime() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['member_id'])) {
            $this->json(['status' => 'error', 'message' => 'Unauthorized']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bookId = (int)$_POST['book_id'];
            $seconds = (int)$_POST['seconds'];
            $currentPage = $_POST['current_page'] ?? null;
            $totalPages = $_POST['total_pages'] ?? null;

            if ($bookId && ($seconds > 0 || $currentPage !== null)) {
                $bookModel = new Book();
                $bookModel->logRead($bookId, $_SESSION['member_id'], $seconds, $currentPage, $totalPages);
                $this->json(['status' => 'success']);
                return;
            }
        }
        $this->json(['status' => 'error', 'message' => 'Invalid data']);
    }

    public function toggleFavorite() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['member_id'])) {
            $this->json(['status' => 'error']); return;
        }

        $bookId = (int)($_POST['book_id'] ?? 0);
        $action = $_POST['action'] ?? 'add';

        if ($bookId) {
            $bookModel = new Book();
            if ($action === 'add') {
                $bookModel->addFavorite($_SESSION['member_id'], $bookId);
            } else {
                $bookModel->removeFavorite($_SESSION['member_id'], $bookId);
            }
            $this->json(['status' => 'success']);
            return;
        }
        $this->json(['status' => 'error']);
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

        // Check if favorite
        $isFav = $bookModel->isFavorite($_SESSION['member_id'], $id);

        $this->view('read_book', ['book' => $book, 'isFavorite' => $isFav]);
    }
}
?>
