<?php
session_start();

// Détruire toutes les variables de session
$_SESSION = [];

// Détruire la session côté serveur
session_destroy();

// (Optionnel) Supprimer le cookie de mémorisation
setcookie("dernier_utilisateur", "", time() - 3600);

// Rediriger vers la page de connexion
header("Location: Connexion.php");
exit();
?>