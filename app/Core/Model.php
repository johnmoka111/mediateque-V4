<?php
namespace App\Core;

class Model {
    public $db;

    public function __construct() {
        require_once __DIR__ . '/db.php';
        global $pdo;
        $this->db = $pdo;
    }

    public function getLastId() {
        return $this->db->lastInsertId();
    }
}
?>
