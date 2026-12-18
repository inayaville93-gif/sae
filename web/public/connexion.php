<?php
session_start();
require __DIR__ . '/../config/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    // on cherche l'utilisateur qui a ce pseudo
    $requete = $pdo->prepare('SELECT id_user, mdp_hash FROM Utilisateur WHERE pseudo = ?');
    $requete->execute([$pseudo]);
    $utilisateur = $requete->fetch();      

    if ($utilisateur && password_verify($mdp, $utilisateur['mdp_hash'])) {          
        session_regenerate_id(true);          // nouvel identifiant de session
        $_SESSION['id_user'] = $utilisateur['id_user'];
        $_SESSION['pseudo'] = $pseudo;
        header('Location: parties.php');      // on l'envoie vers la page 2
        exit;
    }
    $message = 'Pseudo ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Connexion - Boggle</title>    
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;700&display=swap">
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="forme rond"></div>
    <div class="forme carre"></div>
    <div class="forme bulle"></div>

    <div class="carte">
        <h1>Se connecter</h1>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <form method="post">
            <label>Pseudo <input name="pseudo" required></label>
            <label>Mot de passe <input type="password" name="mdp" required></label>
            <button type="submit">Se connecter</button>
        </form>
        <p><a class="lien" href="inscription.php">Pas encore de compte ? Créer un compte</a></p>
        <p><a class="lien" href="index.php">← Retour à l'accueil</a></p>
    </div>
</body>
</html>