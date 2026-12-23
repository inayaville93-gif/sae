<?php
function envoyer_lien_reinitialisation($destinataire, $lien) {
    // la clé est lue seulement dans les variables d'environnement
    $cle = getenv('MAIL_API_SECRET');

    // en local, il n'y a pas de clé : on écrit le lien dans le terminal pour tester
    if ($cle === false || $cle === '') {
        error_log('Lien de reinitialisation : ' . $lien);
        return;
    }

    //  en JSON
    $corps = json_encode([
        'type' => 'password_reset',
        'to'   => $destinataire,
        'link' => $lien,
    ], JSON_UNESCAPED_SLASHES);

    // la requête POST vers le relais
    $ch = curl_init('https://tfressin.fr/elearning/api/v1/send');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $corps,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . $cle,
            'Content-Type: application/json',
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,   
    ]);
    $reponse = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);

    // en cas d'échec : seulement le code dans les journaux, jamais le lien ni l'adresse
    if ($reponse === false || $code !== 202) {
        if ($reponse === false || $code !== 202) {
        $details = json_decode($reponse, true);
        error_log('Relais : code ' . $code . ' ' . ($details['error'] ?? ''));
    }
    }
}