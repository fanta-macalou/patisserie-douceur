<?php
// CONFIGURATION pour Patisserie Douceur
// Renommer ce fichier en configuration.php avant utilisation

// Paramètres de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'douceur');
define('DB_USER', 'root');
define('DB_PASS', '');

// Connexion à la base de données
try {
    $bdd = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
} catch (Exception $e) {
    die('Erreur de connexion à la base de données');
}
?>