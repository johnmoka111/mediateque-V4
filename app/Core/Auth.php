<?php
namespace App\Core;

class Auth {
    public static function check() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: login");
            exit();
        }
    }

    public static function login($user) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'] ?? 'Admin';
        $_SESSION['nom_agent'] = $user['nom_agent'] ?? $user['username'];
        $_SESSION['photo'] = $user['photo'] ?? 'default_admin.png';
    }

    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        header("Location: login");
    }
}
?>
