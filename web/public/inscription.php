<?php
require __DIR__ . '/../config/db.php';

$message = '';

// ce bloc ne s'exécute que quand on a envoyé le formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $mail = trim($_POST['mail'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    if ($pseudo === '' || $mail === '' || strlen($mdp) < 8) {
        $message = 'Remplir tous les champs (mot de passe : 8 caractères minimum).';
    } else {
        $hash = password_hash($mdp, PASSWORD_DEFAULT);
        $requete = $pdo->prepare('INSERT INTO Utilisateur (pseudo, adresse_mail, mdp_hash) VALUES (?, ?, ?)');
        try{
            $requete-> execute([$pseudo, $mail, $hash]);
            $message = 'Compte créé. Vous pouvez vous connecter.';
        }
        catch(PDOException $e){
           $message = 'Erreur : pseudo ou mail déjà utilisé.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Inscription - Boggle</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;700&display=swap">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="forme rond"></div>
    <div class="forme carre"></div>
    <div class="forme bulle"></div>

    <div class="carte">
        <h1>Créer un compte</h1>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <form method="post">
            <label>Pseudo <input name="pseudo" required></label>
            <label>Adresse mail <input type="email" name="mail" required></label>
            <label>Mot de passe <input type="password" name="mdp" required></label>
            <button type="submit">Créer mon compte</button>
        </form>
        <p><a class="lien" href="connexion.php">Déjà un compte ? Se connecter</a></p>
        <p><a class="lien" href="index.php">← Retour à l'accueil</a></p>
    </div>
</body>
</html>