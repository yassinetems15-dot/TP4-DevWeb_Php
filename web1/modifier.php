php<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: Connexion.php");
    exit();
}

require_once "db.php";
// ============================================
// TRAITEMENT DU FORMULAIRE (SI POST)
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Récupération des données
    $id             = $_POST['id'];
    $nom            = trim($_POST['nom']);
    $prenom         = trim($_POST['prenom']);
    $email          = trim($_POST['email']);
    $date_naissance = $_POST['date_naissance'];
    $filiere        = $_POST['filiere'];
    $genre          = $_POST['genre'];
    $modules        = $_POST['modules'] ?? [];

    // Mise à jour des infos de l'étudiant
    $sql = "UPDATE etudiants 
            SET Nom = '$nom', 
                Prenom = '$prenom', 
                Email = '$email', 
                Date_naissance = '$date_naissance', 
                Filiere = '$filiere', 
                Genre = '$genre' 
            WHERE Id = '$id'";
    $conn->query($sql);

    // Mise à jour des modules : on supprime les anciens, on ajoute les nouveaux
    $conn->query("DELETE FROM inscriptions_modules WHERE Etudiant_id = '$id'");

    foreach ($modules as $module_id) {
        $conn->query("INSERT INTO inscriptions_modules (Etudiant_id, Module_id) 
                      VALUES ('$id', '$module_id')");
    }

    // Redirection vers la liste
    header("Location: admin.php");
    exit();
}

// ============================================
// AFFICHAGE DU FORMULAIRE PRÉ-REMPLI (SI GET)
// ============================================
if (!isset($_GET['id'])) {
    die("Erreur : aucun étudiant spécifié. <a href='admin.php'>Retour</a>");
}

$id = $_GET['id'];

// Récupérer les infos de l'étudiant
$sql_etudiant = "SELECT * FROM etudiants WHERE Id = '$id'";
$resultat = $conn->query($sql_etudiant);
$etudiant = $resultat->fetch_assoc();

if (!$etudiant) {
    die("Étudiant introuvable. <a href='admin.php'>Retour</a>");
}

// Récupérer les IDs des modules déjà choisis par cet étudiant
$sql_modules_choisis = "SELECT Module_id FROM inscriptions_modules WHERE Etudiant_id = '$id'";
$resultat_modules = $conn->query($sql_modules_choisis);

$modules_choisis = [];
while ($ligne = $resultat_modules->fetch_assoc()) {
    $modules_choisis[] = $ligne['Module_id'];
}

// Récupérer la liste de tous les modules disponibles
$sql_tous_modules = "SELECT * FROM modules";
$tous_modules = $conn->query($sql_tous_modules);
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="style.css" />
    <title>Modifier un étudiant</title>
</head>
<body>
    <h1>Modifier l'inscription</h1>

    <div class="top-buttons">
        <a href="admin.php"><button>← Retour à la liste</button></a>
    </div>

    <section>
        <form method="POST" action="modifier.php">
            <input type="hidden" name="id" value="<?php echo $etudiant['Id']; ?>" />

            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?php echo $etudiant['Nom']; ?>" />

            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" value="<?php echo $etudiant['Prenom']; ?>" />

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?php echo $etudiant['Email']; ?>" />

            <label for="date_naissance">Date de naissance :</label>
            <input type="date" id="date_naissance" name="date_naissance" value="<?php echo $etudiant['Date_naissance']; ?>" />

            <label for="filiere">Filière :</label>
            <select id="filiere" name="filiere">
                <option value="ISI" <?php if ($etudiant['Filiere'] == 'ISI') echo 'selected'; ?>>ISI</option>
                <option value="IA"  <?php if ($etudiant['Filiere'] == 'IA')  echo 'selected'; ?>>IA</option>
                <option value="GI"  <?php if ($etudiant['Filiere'] == 'GI')  echo 'selected'; ?>>GI</option>
            </select>

            <label>Genre :</label>
            <div class="choice-group">
                <label>
                    <input type="radio" name="genre" value="homme" 
                        <?php if ($etudiant['Genre'] == 'homme') echo 'checked'; ?> /> Homme
                </label>
                <label>
                    <input type="radio" name="genre" value="femme" 
                        <?php if ($etudiant['Genre'] == 'femme') echo 'checked'; ?> /> Femme
                </label>
            </div>

            <label>Modules :</label>
            <div class="choice-group">
                <?php while ($module = $tous_modules->fetch_assoc()) { ?>
                    <label>
                        <input type="checkbox" name="modules[]" value="<?php echo $module['Id']; ?>"
                            <?php if (in_array($module['Id'], $modules_choisis)) echo 'checked'; ?> />
                        <?php echo $module['Nom_module']; ?>
                    </label>
                <?php } ?>
            </div>

            <button type="submit">Enregistrer les modifications</button>
        </form>
    </section>
</body>
</html>