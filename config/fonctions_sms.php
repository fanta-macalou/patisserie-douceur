<?php
// fonctions_sms.php - Version sécurisée GitHub

use Twilio\Rest\Client;

$autoload = __DIR__ . '/../lib/twilio-php-main/src/Twilio/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
} else {
    error_log("Twilio autoload non trouvé. Mode simulation activé.");
}

function envoyerSMS($numeroDestinataire, $message) {
    // 🔒 SÉCURISÉ : Les identifiants viennent des variables d'environnement
    $account_sid = getenv('TWILIO_ACCOUNT_SID'); 
    $auth_token = getenv('TWILIO_AUTH_TOKEN'); 
    $twilio_number = getenv('TWILIO_PHONE_NUMBER');

    // Mode simulation si pas configuré (pour GitHub)
    if (!$account_sid || !$auth_token) {
        echo "<div style='padding:10px; border:2px solid green; margin:10px;'>
              [Simulation SMS] Envoyé à $numeroDestinataire : $message
              </div>";
        return true;
    }

    // Code réel Twilio (seulement en production)
    try {
        $client = new Client($account_sid, $auth_token);
        $client->messages->create($numeroDestinataire, [
            'from' => $twilio_number,
            'body' => $message
        ]);
        return true;
    } catch (Exception $e) {
        error_log("Erreur SMS: " . $e->getMessage());
        return false;
    }
}
?>