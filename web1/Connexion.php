<?php
session_start();

// ============================================
// TRAITEMENT DU FORMULAIRE DE CONNEXION
// ============================================
$erreur = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $utilisateur = trim($_POST['utilisateur']);
    $motdepasse  = trim($_POST['motdepasse']);

    // Identifiants admin codés en dur (simple pour ce TP)
    $admin_user = "admin";
    $admin_pass = "admin";

    if ($utilisateur === $admin_user && $motdepasse === $admin_pass) {
        // Authentification réussie : créer la session
        $_SESSION['user'] = $utilisateur;

        // Créer un cookie pour mémoriser l'utilisateur (1 jour)
        setcookie("dernier_utilisateur", $utilisateur, time() + 86400);

        // Rediriger vers la page d'administration
        header("Location: admin.php");
        exit();
    } else {
        $erreur = "Identifiants incorrects.";
    }
}

// Pré-remplir le champ utilisateur si on a un cookie d'une session précédente
$nom_memorise = $_COOKIE['dernier_utilisateur'] ?? "";
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="style.css" />
    <title>Connexion administrateur</title>
</head>
<body>
    <h1>Connexion administrateur</h1>

    <section>
        <form method="POST" action="Connexion.php">
            <label for="utilisateur">Nom d'utilisateur :</label>
            <input type="text" id="utilisateur" name="utilisateur" 
                   value="<?php echo $nom_memorise; ?>" />

            <label for="motdepasse">Mot de passe :</label>
            <input type="password" id="motdepasse" name="motdepasse" />

            <button type="submit">Se connecter</button>

            <?php if ($erreur != "") { ?>
                <p style="color: red; font-weight: bold;"><?php echo $erreur; ?></p>
            <?php } ?>
        </form>

        <p style="margin-top: 20px;">
            <small>Identifiants par défaut : admin / admin</small>
        </p>
    </section>
</body>
</html>