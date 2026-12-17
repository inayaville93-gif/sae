<?php
require __DIR__ . '/../config/db.php';     // on charge la connexion (le fichier est en dehors de public)
$nb = $pdo->query('SELECT COUNT(*) FROM Utilisateur')->fetchColumn();
echo "Connexion OK : il y a $nb utilisateurs dans la base.";