<?php
require_once "db.php";

// ============================================
// 1. RÉCUPÉRATION DES DONNÉES DU FORMULAIRE
// ============================================
$nom            = trim($_POST['nom']);
$prenom         = trim($_POST['prenom']);
$email          = trim($_POST['email']);
$password       = trim($_POST['password']);
$date_naissance = $_POST['date_naissance'];
$filiere        = $_POST['filiere'];
$genre          = $_POST['genre'];
$modules        = $_POST['modules'];  // tableau d'IDs

// ============================================
// 2. VÉRIFICATION DES CHAMPS OBLIGATOIRES
// ============================================
if (empty($nom) || empty($prenom) || empty($email) || empty($password) 
    || empty($date_naissance) || empty($filiere) || empty($genre) || empty($modules)) {
    die("Erreur : tous les champs sont obligatoires. <a href='index.php'>Retour</a>");
}

// ============================================
// 3. HACHAGE DU MOT DE PASSE
// ============================================
$mot_de_passe_hache = password_hash($password, PASSWORD_DEFAULT);

// ============================================
// 4. INSERTION DE L'ÉTUDIANT DANS LA BASE
// ============================================
$sql = "INSERT INTO etudiants (Nom, Prenom, Email, Mot_de_passe, Date_naissance, Filiere, Genre) 
        VALUES ('$nom', '$prenom', '$email', '$mot_de_passe_hache', '$date_naissance', '$filiere', '$genre')";

if (!$conn->query($sql)) {
    die("Erreur lors de l'enregistrement de l'étudiant : " . $conn->error);
}

// Récupérer l'ID de l'étudiant qu'on vient d'insérer
$etudiant_id = $conn->insert_id;

// ============================================
// 5. INSERTION DES MODULES CHOISIS
// ============================================
foreach ($modules as $module_id) {
    $sql_module = "INSERT INTO inscriptions_modules (Etudiant_id, Module_id) 
                   VALUES ('$etudiant_id', '$module_id')";
    $conn->query($sql_module);
}

// ============================================
// 6. MESSAGE DE SUCCÈS
// ============================================
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="style.css" />
    <title>Inscription réussie</title>
</head>
<body>
    <h1>Inscription réussie</h1>
    <p style="color: green; font-weight: bold;">
        ✅ Bienvenue <?php echo $prenom . " " . $nom; ?>, votre inscription a été enregistrée avec succès !
    </p>
    <p><a href="index.php">← Retour à l'accueil</a></p>
</body>
</html>