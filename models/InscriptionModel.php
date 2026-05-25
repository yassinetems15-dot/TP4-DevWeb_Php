<?php
// ============================================
// models/InscriptionModel.php
// Gère les opérations sur la table de liaison 'inscriptions_modules'
// ============================================

class InscriptionModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Récupérer les IDs des modules choisis par un étudiant
    public function getModulesByEtudiant($etudiant_id) {
        $sql = "SELECT Module_id FROM inscriptions_modules WHERE Etudiant_id = '$etudiant_id'";
        $resultat = $this->conn->query($sql);

        $modules = [];
        while ($ligne = $resultat->fetch_assoc()) {
            $modules[] = $ligne['Module_id'];
        }
        return $modules;
    }

    // Ajouter une inscription (un module choisi par un étudiant)
    public function add($etudiant_id, $module_id) {
        $sql = "INSERT INTO inscriptions_modules (Etudiant_id, Module_id) 
                VALUES ('$etudiant_id', '$module_id')";
        return $this->conn->query($sql);
    }

    // Supprimer toutes les inscriptions d'un étudiant
    public function deleteByEtudiant($etudiant_id) {
        $sql = "DELETE FROM inscriptions_modules WHERE Etudiant_id = '$etudiant_id'";
        return $this->conn->query($sql);
    }
}
?>
