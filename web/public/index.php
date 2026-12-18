<?php
session_start();

// si l'utilisateur est déjà connecté, inutile de lui montrer l'accueil
if (isset($_SESSION['id_user'])) {
    header('Location: parties.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Boggle en ligne</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;700&display=swap">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="forme rond"></div>
    <div class="forme carre"></div>
    <div class="forme bulle"></div>

    <p class="badge">JEU EN LIGNE</p>
    <h1>BOGGLE</h1>
    <p>Trouve un maximum de mots dans la grille !</p>

    <div class="grille">
        <span>B</span><span>O</span><span>G</span><span>G</span>
        <span>L</span><span>E</span><span>M</span><span>O</span>
        <span>T</span><span>S</span><span>A</span><span>R</span>
        <span>I</span><span>U</span><span>N</span><span>E</span>
    </div>

    <p>
        <a class="bouton vert" href="connexion.php">Se connecter</a>
        <a class="bouton rose" href="inscription.php">Créer un compte</a>
    </p>
    <p><a class="lien" href="mot_de_passe_oublie.php">Mot de passe oublié ?</a></p>
</body>
</html>