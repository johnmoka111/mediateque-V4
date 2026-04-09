<?php
namespace App\Models;

use App\Core\Model;

class User extends Model {

    public function getAllAgents() {
        // Exclure les SuperAdmin de la liste standard (les fantômes)
        $stmt = $this->db->query("SELECT id, nom_agent, username, role, created_at FROM users WHERE role != 'SuperAdmin' ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT id, nom_agent, username, role FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function addAgent($nom_agent, $username, $password, $role) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (nom_agent, username, password, role) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$nom_agent, $username, $hash, $role]);
    }

    public function updateAgent($id, $nom_agent, $username, $role) {
        $stmt = $this->db->prepare("UPDATE users SET nom_agent = ?, username = ?, role = ? WHERE id = ? AND role != 'SuperAdmin'");
        return $stmt->execute([$nom_agent, $username, $role, $id]);
    }

    public function updatePassword($id, $new_password) {
        $hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([$hash, $id]);
    }

    public function deleteAgent($id) {
        // Impossible de supprimer un SuperAdmin
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ? AND role != 'SuperAdmin'");
        return $stmt->execute([$id]);
    }

    // Gestion propre de l'authentification
    public function authenticate($username, $password) {
        $stmt = $this->db->prepare("SELECT id, username, password, nom_agent, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
?>
