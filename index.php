<?php
// ============================================
// index.php - Point d'entrée du projet MVC
// Redirige vers le formulaire d'inscription
// ============================================

header("Location: controllers/EtudiantController.php?action=inscription");
exit();
?>
