<?php
session_start();

// si personne n'est connecté, on renvoie vers la connexion
if (!isset($_SESSION['id_user'])) {
    header('Location: connexion.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Nouvelle partie - Boggle</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;700&display=swap">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Grille en préparation…</h1>
    <p>La partie commence bientôt !</p>
    <p><a href="parties.php">Retour à mes parties</a></p>
</body>
</html>