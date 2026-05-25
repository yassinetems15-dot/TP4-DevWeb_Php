<?php
// ============================================
// controllers/EtudiantController.php
// Gère toutes les actions liées aux étudiants
// (inscription, listing, modification, suppression)
// ============================================

require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../models/EtudiantModel.php";
require_once __DIR__ . "/../models/ModuleModel.php";
require_once __DIR__ . "/../models/InscriptionModel.php";

// Instanciation des modèles avec la connexion
$etudiantModel    = new EtudiantModel($conn);
$moduleModel      = new ModuleModel($conn);
$inscriptionModel = new InscriptionModel($conn);

// Récupérer l'action demandée (défaut : afficher le formulaire d'inscription)
$action = $_GET['action'] ?? 'inscription';

switch ($action) {

    // ---------- AFFICHAGE DU FORMULAIRE D'INSCRIPTION ----------
    case 'inscription':
        $tous_modules = $moduleModel->getAll();
        require_once __DIR__ . "/../views/inscription_view.php";
        break;

    // ---------- TRAITEMENT DE L'INSCRIPTION ----------
    case 'inscrire':
        $nom            = trim($_POST['nom']);
        $prenom         = trim($_POST['prenom']);
        $email          = trim($_POST['email']);
        $password       = trim($_POST['password']);
        $date_naissance = $_POST['date_naissance'];
        $filiere        = $_POST['filiere'];
        $genre          = $_POST['genre'];
        $modules        = $_POST['modules'] ?? [];

        // Validation
        if (empty($nom) || empty($prenom) || empty($email) || empty($password) 
            || empty($date_naissance) || empty($filiere) || empty($genre) || empty($modules)) {
            die("Erreur : tous les champs sont obligatoires. <a href='../index.php'>Retour</a>");
        }

        // Hachage du mot de passe
        $mdp_hache = password_hash($password, PASSWORD_DEFAULT);

        // Insertion étudiant
        $etudiant_id = $etudiantModel->insert($nom, $prenom, $email, $mdp_hache, $date_naissance, $filiere, $genre);

        // Insertion des modules choisis
        foreach ($modules as $module_id) {
            $inscriptionModel->add($etudiant_id, $module_id);
        }

        require_once __DIR__ . "/../views/succes_view.php";
        break;

    // ---------- LISTER LES ÉTUDIANTS (PAGE ADMIN) ----------
    case 'lister':
        session_start();
        if (!isset($_SESSION["user"])) {
            header("Location: AuthController.php?action=connexion");
            exit();
        }
        $resultat = $etudiantModel->getAll();
        require_once __DIR__ . "/../views/admin_view.php";
        break;

    // ---------- AFFICHER LE FORMULAIRE DE MODIFICATION ----------
    case 'modifier':
        session_start();
        if (!isset($_SESSION["user"])) {
            header("Location: AuthController.php?action=connexion");
            exit();
        }

        if (!isset($_GET['id'])) {
            die("Erreur : aucun étudiant spécifié.");
        }

        $id = $_GET['id'];
        $etudiant         = $etudiantModel->getById($id);
        $modules_choisis  = $inscriptionModel->getModulesByEtudiant($id);
        $tous_modules     = $moduleModel->getAll();

        require_once __DIR__ . "/../views/modifier_view.php";
        break;

    // ---------- TRAITER LA MODIFICATION ----------
    case 'update':
        session_start();
        if (!isset($_SESSION["user"])) {
            header("Location: AuthController.php?action=connexion");
            exit();
        }

        $id             = $_POST['id'];
        $nom            = trim($_POST['nom']);
        $prenom         = trim($_POST['prenom']);
        $email          = trim($_POST['email']);
        $date_naissance = $_POST['date_naissance'];
        $filiere        = $_POST['filiere'];
        $genre          = $_POST['genre'];
        $modules        = $_POST['modules'] ?? [];

        // Mise à jour des infos
        $etudiantModel->update($id, $nom, $prenom, $email, $date_naissance, $filiere, $genre);

        // Recréation des inscriptions de modules (delete + insert)
        $inscriptionModel->deleteByEtudiant($id);
        foreach ($modules as $module_id) {
            $inscriptionModel->add($id, $module_id);
        }

        header("Location: EtudiantController.php?action=lister");
        exit();
        break;

    // ---------- SUPPRIMER UN ÉTUDIANT ----------
    case 'supprimer':
        session_start();
        if (!isset($_SESSION["user"])) {
            header("Location: AuthController.php?action=connexion");
            exit();
        }

        if (!isset($_GET['id'])) {
            die("Erreur : aucun étudiant spécifié.");
        }

        $id = $_GET['id'];
        $inscriptionModel->deleteByEtudiant($id);
        $etudiantModel->delete($id);

        header("Location: EtudiantController.php?action=lister");
        exit();
        break;

    default:
        die("Action inconnue : " . htmlspecialchars($action));
}
?>
