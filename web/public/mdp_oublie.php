<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/relais.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail = trim($_POST['mail'] ?? '');

    // on cherche l'utilisateur qui a cette adresse
    $requete = $pdo->prepare('SELECT id_user FROM Utilisateur WHERE adresse_mail = ?');
    $requete->execute([$mail]);
    $utilisateur = $requete->fetch();

    if ($utilisateur) {
        $token = bin2hex(random_bytes(32));

        
        $requete = $pdo->prepare("INSERT INTO Reinitialisation (id_user, token_hash, expiration)
                                  VALUES (?, ?, NOW() + INTERVAL '30 minutes')");
        $requete->execute([$utilisateur['id_user'], hash('sha256', $token)]);

        // le lien envoyé par mail
        $site = getenv('SITE_URL') ?: 'http://localhost:8000';
        $lien = $site . '/reinitialiser.php?token=' . $token;

        envoyer_lien_reinitialisation($mail, $lien);
        }

    // le MÊME message, que le compte existe ou non
    $message = 'Si cette adresse correspond à un compte, un mail vient de vous être envoyé.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Mot de passe oublié - Boggle</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;700&display=swap">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="forme rond"></div>
    <div class="forme carre"></div>
    <div class="forme bulle"></div>

    <div class="carte">
        <h1>Mot de passe oublié</h1>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <form method="post">
            <label>Adresse mail <input type="email" name="mail" required></label>
            <button type="submit">Recevoir un lien</button>
        </form>
        <p><a class="lien" href="connexion.php">← Retour à la connexion</a></p>
    </div>
</body>
</html>