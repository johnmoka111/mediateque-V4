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
             $username = $_POST['username'];
             $password = $_POST['password'];

             require_once __DIR__ . '/../Core/db.php';
             global $pdo;
             
             $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
             $stmt->execute([$username]);
             $user = $stmt->fetch();

             if ($user && password_verify($password, $user['password'])) {
                 Auth::login($user);
                 header("Location: dashboard");
                 exit();
             } else {
                 header("Location: login?err=Invalid credentials");
             }
        }
    }

    public function logout() {
        Auth::logout();
    }
}
?>
