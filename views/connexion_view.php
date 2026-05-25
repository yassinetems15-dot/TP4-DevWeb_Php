<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="../public/style.css" />
    <title>Connexion administrateur</title>
</head>
<body>
    <h1>Connexion administrateur</h1>

    <div class="top-buttons">
        <a href="EtudiantController.php?action=inscription"><button>← Retour à l'accueil</button></a>
    </div>

    <section>
        <form method="POST" action="AuthController.php?action=login">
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
