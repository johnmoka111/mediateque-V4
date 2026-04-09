<?php
namespace App\Core;

class Audit {
    public static function log($action, $details = '') {
        try {
            if (session_status() === PHP_SESSION_NONE) session_start();
            require_once __DIR__ . '/db.php';
            global $pdo;
            
            $userId = $_SESSION['user_id'] ?? ($_SESSION['member_id'] ?? null);
            $userName = $_SESSION['username'] ?? ($_SESSION['member_name'] ?? 'Système');
            $role = $_SESSION['role'] ?? ($_SESSION['member_id'] ? 'Lecteur' : 'Visiteur');
            
            $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, user_name, user_role, action, details, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $userId,
                $userName,
                $role,
                $action,
                $details,
                $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
            ]);
        } catch (\Exception $e) {
            // Silently fail to not block main app execution
            error_log("Audit Error: " . $e->getMessage());
        }
    }
}
?>
