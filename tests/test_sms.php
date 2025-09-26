<?php
//  On charge la librairie Twilio
require_once __DIR__ . '/twilio-php-main/src/Twilio/autoload.php';

//  On utilise la classe Client de Twilio
use Twilio\Rest\Client;

//  Les INFOS TWILIO
$account_sid = 'ACd41ffc7110fc467e72c75062b7256'; 
$auth_token = 'dd1dae4a341e4b963b24ba80343a2897ddf'; 
$twilio_number = '+17622401528';              

//  Le numéro qui va recevoir le SMS 
$ton_numero = '+22394445250'; // Format international OBLIGATOIRE

//  Le message à envoyer
$message = " Premier SMS teste depuis mon site!";

//  On initialise la connexion à Twilio
$client = new Client($account_sid, $auth_token);

//  On essaye d'envoyer le SMS
try {
    $client->messages->create(
        $ton_numero, // Numéro du destinataire
        [
            'from' => $twilio_number, // Numéro Twilio (expéditeur)
            'body' => $message // Le texte du message
        ]
    );
    echo "🎉 SMS envoyé avec succès à $ton_numero !";
} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>