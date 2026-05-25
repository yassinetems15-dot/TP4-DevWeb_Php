<?php
// ============================================
// controllers/AuthController.php
// Gère la connexion et déconnexion de l'administrateur
// ============================================

session_start();

$action = $_GET['action'] ?? 'connexion';

switch ($action) {

    // ---------- AFFICHAGE PAGE DE CONNEXION ----------
    case 'connexion':
        $erreur = "";
        $nom_memorise = $_COOKIE['dernier_utilisateur'] ?? "";
        require_once __DIR__ . "/../views/connexion_view.php";
        break;

    // ---------- TRAITEMENT CONNEXION ----------
    case 'login':
        $utilisateur = trim($_POST['utilisateur']);
        $motdepasse  = trim($_POST['motdepasse']);

        // Identifiants admin codés en dur (simple pour ce TP)
        $admin_user = "admin";
        $admin_pass = "admin";

        if ($utilisateur === $admin_user && $motdepasse === $admin_pass) {
            // Authentification réussie : créer la session
            $_SESSION['user'] = $utilisateur;
            // Créer un cookie qui mémorise l'utilisateur (24h)
            setcookie("dernier_utilisateur", $utilisateur, time() + 86400);
            // Rediriger vers la page admin
            header("Location: EtudiantController.php?action=lister");
            exit();
        } else {
            $erreur = "Identifiants incorrects.";
            $nom_memorise = $utilisateur;
            require_once __DIR__ . "/../views/connexion_view.php";
        }
        break;

    // ---------- DÉCONNEXION ----------
    case 'logout':
        $_SESSION = [];
        session_destroy();
        setcookie("dernier_utilisateur", "", time() - 3600);
        header("Location: AuthController.php?action=connexion");
        exit();
        break;

    default:
        die("Action inconnue : " . htmlspecialchars($action));
}
?>
