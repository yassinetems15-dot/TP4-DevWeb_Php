<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="../public/style.css" />
    <title>Inscription réussie</title>
</head>
<body>
    <h1>Inscription réussie</h1>
    <section>
        <p style="color: green; font-weight: bold;">
            ✅ Bienvenue <?php echo $prenom . " " . $nom; ?>, votre inscription a été enregistrée avec succès !
        </p>
        <p><a href="EtudiantController.php?action=inscription">← Retour à l'accueil</a></p>
    </section>
</body>
</html>
