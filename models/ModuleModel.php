<?php
// ============================================
// models/ModuleModel.php
// Gère les opérations SQL sur la table 'modules'
// ============================================

class ModuleModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Récupérer tous les modules
    public function getAll() {
        $sql = "SELECT * FROM modules";
        return $this->conn->query($sql);
    }
}
?>
