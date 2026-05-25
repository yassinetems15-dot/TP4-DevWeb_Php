<?php
// ============================================
// config/db.php - Connexion à la base de données
// ============================================

$host     = "127.0.0.1";
$port     = 3307;
$user     = "root";
$password = "";
$database = "web1";

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
