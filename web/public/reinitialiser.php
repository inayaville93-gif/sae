<?php
require __DIR__ . '/../config/db.php';

$message = '';
$termine = false;

// le jeton arrive dans l'URL : reinitialiser.php?token=...
$token = $_GET['token'] ?? '';
if (!is_string($token)) {
    $token = '';
}

// on cherche une demande valide : même jeton (haché), pas expirée, pas déjà utilisée
$requete = $pdo->prepare('SELECT id_reinit, id_user FROM Reinitialisation
                          WHERE token_hash = ? AND expiration > NOW() AND utilise = FALSE');
$requete->execute([hash('sha256', $token)]);
$demande = $requete->fetch();

if (!$demande) {
    $message = 'Ce lien est invalide ou a expiré.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mdp = $_POST['mdp'] ?? '';

    if (strlen($mdp) < 8) {
        $message = 'Le mot de passe doit faire au moins 8 caractères.';
    } else {
        // on enregistre le nouveau mot de passe, haché
        $requete = $pdo->prepare('UPDATE Utilisateur SET mdp_hash = ? WHERE id_user = ?');
        $requete->execute([password_hash($mdp, PASSWORD_DEFAULT), $demande['id_user']]);
        // le lien ne pourra plus servir
        $requete = $pdo->prepare('UPDATE Reinitialisation SET utilise = TRUE WHERE id_reinit = ?');
        $requete->execute([$demande['id_reinit']]);

        $message = 'Mot de passe modifié ! Vous pouvez vous connecter.';
        $termine = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Nouveau mot de passe - Boggle</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;700&display=swap">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="forme rond"></div>
    <div class="forme carre"></div>
    <div class="forme bulle"></div>

    <div class="carte">
        <h1>Nouveau mot de passe</h1>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>

        <?php if ($demande && !$termine): ?>
            <form method="post">
                <label>Nouveau mot de passe <input type="password" name="mdp" required minlength="8"></label>
                <button type="submit">Changer mon mot de passe</button>
            </form>
        <?php endif; ?>

        <p><a class="lien" href="connexion.php">← Aller à la connexion</a></p>
    </div>
</body>
</html>