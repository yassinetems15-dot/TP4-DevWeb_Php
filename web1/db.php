<?php
// ============================================
// db.php - Connexion à la base de données MySQL
// ============================================

$host     = "127.0.0.1";   // Adresse du serveur MySQL
$port     = 3307;          // Port MySQL (XAMPP utilise 3307 chez toi)
$user     = "root";        // Nom d'utilisateur
$password = "";            // Mot de passe vide
$database = "web1";        // Nom de notre base

// Création de la connexion (avec port en 5ème paramètre)
$conn = new mysqli($host, $user, $password, $database, $port);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Erreur de connexion à la base de données : " . $conn->connect_error);
}

// Encodage pour gérer correctement les accents
$conn->set_charset("utf8mb4");
?>