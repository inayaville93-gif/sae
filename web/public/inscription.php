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
        $requete->execute([$pseudo, $mail, $hash]);
        $message = 'Compte créé. Connexion possible.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Inscription - Boggle</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;700&display=swap">
    <link rel="stylesheet" href="style.css"></head>
<body>
    <h1>Créer un compte</h1>
    <p><?php echo htmlspecialchars($message); ?></p>
    <form method="post">
        <label>Pseudo <input name="pseudo" required></label><br>
        <label>Adresse mail <input type="email" name="mail" required></label><br>
        <label>Mot de passe <input type="password" name="mdp" required minlength="8"></label><br>
        <button type="submit">Créer mon compte</button>
    </form>
</body>
</html>