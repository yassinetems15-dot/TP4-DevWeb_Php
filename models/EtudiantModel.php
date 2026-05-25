<?php
// ============================================
// models/EtudiantModel.php
// Gère toutes les opérations SQL sur la table 'etudiants'
// ============================================

class EtudiantModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // READ : récupérer tous les étudiants avec leurs modules
    public function getAll() {
        $sql = "SELECT e.Id, e.Nom, e.Prenom, e.Email, e.Filiere, e.Genre,
                       GROUP_CONCAT(m.Nom_module SEPARATOR ', ') AS modules_choisis
                FROM etudiants e
                LEFT JOIN inscriptions_modules im ON e.Id = im.Etudiant_id
                LEFT JOIN modules m ON im.Module_id = m.Id
                GROUP BY e.Id";
        return $this->conn->query($sql);
    }

    // READ : récupérer un seul étudiant par son ID
    public function getById($id) {
        $sql = "SELECT * FROM etudiants WHERE Id = '$id'";
        $resultat = $this->conn->query($sql);
        return $resultat->fetch_assoc();
    }

    // CREATE : insérer un nouvel étudiant
    public function insert($nom, $prenom, $email, $mdp_hache, $date_naissance, $filiere, $genre) {
        $sql = "INSERT INTO etudiants (Nom, Prenom, Email, Mot_de_passe, Date_naissance, Filiere, Genre) 
                VALUES ('$nom', '$prenom', '$email', '$mdp_hache', '$date_naissance', '$filiere', '$genre')";
        $this->conn->query($sql);
        return $this->conn->insert_id;
    }

    // UPDATE : modifier un étudiant existant
    public function update($id, $nom, $prenom, $email, $date_naissance, $filiere, $genre) {
        $sql = "UPDATE etudiants 
                SET Nom='$nom', Prenom='$prenom', Email='$email', 
                    Date_naissance='$date_naissance', Filiere='$filiere', Genre='$genre' 
                WHERE Id='$id'";
        return $this->conn->query($sql);
    }

    // DELETE : supprimer un étudiant
    public function delete($id) {
        $sql = "DELETE FROM etudiants WHERE Id = '$id'";
        return $this->conn->query($sql);
    }
}
?>
