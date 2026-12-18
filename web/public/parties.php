<?php
session_start();

//si personne n'est connecté, on renvoie vers la connexion
if (!isset($_SESSION['id_user'])) {
    header('Location: connexion.php');
    exit;
}

$parties = [
    ['date' => '10/12/2026', 'score' => 42],
    ['date' => '12/12/2026', 'score' => 57],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Mes parties - Boggle</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;700&display=swap">
    <link rel="stylesheet" href="style.css"></head>
<body>
    <h1>Bonjour <?= htmlspecialchars($_SESSION['pseudo']) ?> !</h1>

    <h2>Mes parties</h2>
    <ul>
        <?php foreach ($parties as $partie): ?>
            <li>Partie du <?= $partie['date'] ?> : <?= $partie['score'] ?> points</li>
        <?php endforeach; ?>
    </ul>

    <p><a href="nouvelle_partie.php">Nouvelle partie</a></p>
    <p><a href="deconnexion.php">Se déconnecter</a></p>
</body>
</html>