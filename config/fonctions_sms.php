<?php
// fonctions_sms.php 
require_once __DIR__ . '/../lib/twilio-php-main/src/Twilio/autoload.php';

use Twilio\Rest\Client;

function envoyerSMS($numeroDestinataire, $message) {
// Identifiants Twilio (version démo - non sécurisée mais pratique pour les tests)
$account_sid = 'ACd41ffc7110fc467e72c75062b7256a28'; 
$auth_token = '30fe90acda8b2e834a8ebe86c376a578'; 
$twilio_number = '+17622401528'; 

  // Simulation de l'envoi du SMS pour la démo
echo "<div style='padding:10px; border:2px solid green; margin:10px;'>
      [Simulation SMS] Envoyé à $numeroDestinataire : $message
      </div>";
// Retourne true comme si le SMS avait été envoyé avec succès
return true;
}
?>
