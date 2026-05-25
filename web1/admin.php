<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: Connexion.php");
    exit();
}

require_once "db.php";

// Récupérer tous les étudiants avec leurs modules
$sql = "SELECT e.Id, e.Nom, e.Prenom, e.Email, e.Filiere, e.Genre,
               GROUP_CONCAT(m.Nom_module SEPARATOR ', ') AS modules_choisis
        FROM etudiants e
        LEFT JOIN inscriptions_modules im ON e.Id = im.Etudiant_id
        LEFT JOIN modules m ON im.Module_id = m.Id
        GROUP BY e.Id";

$resultat = $conn->query($sql);
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="style.css" />
    <title>Administration - Liste des inscrits</title>
</head>
<body>
    <h1>Liste des étudiants inscrits</h1>

    <div class="top-buttons">
        <a href="index.php"><button>← Retour à l'accueil</button></a>
        <a href="Deconnexion.php"><button style="background-color: #e74c3c;">Déconnexion</button></a>
        <span style="margin-left: 20px;">
            Connecté en tant que : <strong><?php echo $_SESSION['user']; ?></strong>
        </span>
    </div>

    <section>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Filière</th>
                    <th>Genre</th>
                    <th>Modules choisis</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($etudiant = $resultat->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $etudiant['Nom']; ?></td>
                        <td><?php echo $etudiant['Prenom']; ?></td>
                        <td><?php echo $etudiant['Email']; ?></td>
                        <td><?php echo $etudiant['Filiere']; ?></td>
                        <td><?php echo $etudiant['Genre']; ?></td>
                        <td><?php echo $etudiant['modules_choisis']; ?></td>
                        <td>
                            <a href="modifier.php?id=<?php echo $etudiant['Id']; ?>">
                                <button>Modifier</button>
                            </a>
                            <a href="supprimer.php?id=<?php echo $etudiant['Id']; ?>" 
                               onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">
                                <button style="background-color: #e74c3c;">Supprimer</button>
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>
</body>
</html>