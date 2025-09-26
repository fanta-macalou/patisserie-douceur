<?php
require_once __DIR__ . '/fonctions_sms.php';

// UTILISEZ LE NUMÉRO QUE VOUS AVEZ VÉRIFIÉ DANS TWILIO
$numero_test_verifie = "+22394445250"; 
$message_test = "TEST URGENCE: Ceci est un test pour voir si Twilio fonctionne encore.";

echo "<h3>Test d'envoi SMS</h3>";
echo "<p>Envoi vers : <strong>" . $numero_test_verifie . "</strong></p>";
echo "<p>Message : <strong>" . $message_test . "</strong></p>";
echo "<hr>";

// Essayez d'envoyer le SMS
$resultat = envoyerSMS($numero_test_verifie, $message_test);

if ($resultat) {
    echo "<p style='color: green; font-weight: bold;'>✅ SUCCÈS : La fonction envoyerSMS() retourne TRUE.</p>";
    echo "<p>Vérifiez votre téléphone dans les 2 minutes.</p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>❌ ÉCHEC : La fonction envoyerSMS() retourne FALSE.</p>";
    echo "<p>Cela signifie qu'une erreur Twilio s'est produite. Elle a dû s'afficher ci-dessus.</p>";
}

echo "<p><a href='admin_commande.php'>Retour à l'admin</a></p>";
?>