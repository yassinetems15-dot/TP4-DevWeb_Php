<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="../public/style.css" />
    <title>Administration - Liste des inscrits</title>
</head>
<body>
    <h1>Liste des étudiants inscrits</h1>

    <div class="top-buttons">
        <a href="EtudiantController.php?action=inscription"><button>← Retour à l'accueil</button></a>
        <a href="AuthController.php?action=logout">
            <button style="background-color: #e74c3c;">Déconnexion</button>
        </a>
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
                            <a href="EtudiantController.php?action=modifier&id=<?php echo $etudiant['Id']; ?>">
                                <button>Modifier</button>
                            </a>
                            <a href="EtudiantController.php?action=supprimer&id=<?php echo $etudiant['Id']; ?>" 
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
