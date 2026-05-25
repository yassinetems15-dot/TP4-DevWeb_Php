<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="../public/style.css" />
    <title>Modifier un étudiant</title>
</head>
<body>
    <h1>Modifier l'inscription</h1>

    <div class="top-buttons">
        <a href="EtudiantController.php?action=lister"><button>← Retour à la liste</button></a>
    </div>

    <section>
        <form method="POST" action="EtudiantController.php?action=update">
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
