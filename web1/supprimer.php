php<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: Connexion.php");
    exit();
}

require_once "db.php";

// 1. Récupérer l'ID de l'étudiant depuis l'URL
if (!isset($_GET['id'])) {
    die("Erreur : aucun étudiant spécifié. <a href='admin.php'>Retour</a>");
}

$id = $_GET['id'];

// 2. Supprimer d'abord les modules associés (table de liaison)
$sql_modules = "DELETE FROM inscriptions_modules WHERE Etudiant_id = '$id'";
$conn->query($sql_modules);

// 3. Supprimer ensuite l'étudiant
$sql_etudiant = "DELETE FROM etudiants WHERE Id = '$id'";
$conn->query($sql_etudiant);

// 4. Rediriger vers la page admin
header("Location: admin.php");
exit();
?>