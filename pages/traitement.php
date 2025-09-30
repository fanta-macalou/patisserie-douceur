<?php
/*
  fichier :  traitement.php
  objectif : traiter la soumission du formulaire de commande et insère la commande en base de donnée et envoie 
  un sms de confirmation
 */
session_start();//activation du session pour gestion du panier

// Affichage des erreurs pour debug (désactiver en production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// configuration de la base de donnée
$host = 'localhost';
$dbname = 'douceur';
$user = 'root';
$pass = '';//mot de passe vide en local uniquement

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);//connexion à la base de donnée avec PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {//configuration de PDO pour afficher les erreurs SQL
    die("Erreur de connexion : " . $e->getMessage());//arrêt du script si la connexion echoue
}

// Récupération et nettoyage des données du formulaire
//htmlspecialchars()permet de neutraliser les caractères spéciaux pour éviter les failles XSS
//trim()supprime les espaces inutiles en debut et fin de chaine
// ?? '' : fournit une valeur par défaut si la variable n'existe pas
$nom = htmlspecialchars(trim($_POST['nom'] ?? ''));
$telephone = htmlspecialchars(trim($_POST['telephone'] ?? ''));
$adresse = htmlspecialchars(trim($_POST['adresse'] ?? ''));
$message = htmlspecialchars(trim($_POST['message'] ?? ''));
$paiement = htmlspecialchars(trim($_POST['paiement'] ?? ''));

// Gestion du panier JSON
//cette partie permet de gérer un panier stocké côté client (JavaScript)
if (!empty($_POST['panier_json'])) {
    $panier = json_decode($_POST['panier_json'], true);//debogage du JSON contenant le panier

    //Réinitialisation des tableaux pour le traitement 
    $_POST['id_produit'] = [];
    $_POST['quantite'] = [];
    $_POST['message_produit'] = []; 
    
    //reconstruction des données au format attendu par la suite du script
    foreach ($panier as $item) {
        $_POST['id_produit'][] = $item['id'];
        $_POST['quantite'][] = $item['quantite'];
        $_POST['message_produit'][] = $item['message'] ?? '';
    }
}

// Récupération des produits et quantité
$ids = $_POST['id_produit'] ?? [];
$quantites = $_POST['quantite'] ?? [];
$messages_produits = $_POST['message_produit'] ?? []; 

// S'assurer que ce sont bien des tableaux(cas où un seul produit est commandé)
if (!is_array($ids)) $ids = [$ids];
if (!is_array($quantites)) $quantites = [$quantites];
if (!is_array($messages_produits)) $messages_produits = [$messages_produits];

// Vérification des données obligatoires
if (empty($nom) || empty($telephone) || empty($adresse) || empty($paiement)) {
    die("Erreur : Données manquantes. Veuillez remplir tous les champs.");
}

if (empty($ids) || empty($quantites)) {
    die("Erreur : Aucun produit dans la commande.");
}

// 1. INSÉREZ LA COMMANDE PRINCIPALE
/* Prépare la requête SQL pour insérer une nouvelle commande dans la table 'commandes'
Les colonnes cibles sont spécifiées : nom, telephone, adresse, message, paiement, date_commande, statut
 Les valeurs sont insérées via des paramètres placeholder (?) pour éviter les injections SQL*/ 
$sql_commande = "INSERT INTO commandes (nom, telephone, adresse, message, paiement, date_commande, statut) 
                 VALUES (?, ?, ?, ?, ?, NOW(), 'en attente')";

//prépare la requête SQL via PDO pour l'exécution sécurisée                 
$stmt_commande = $pdo->prepare($sql_commande);

/* Exécute la requête en remplaçant les placeholders (?) par les valeurs réelles du tableau
Les variables sont passées dans l'ordre correspondant aux placeholders */
$stmt_commande->execute([$nom, $telephone, $adresse, $message, $paiement]);

// 2. RÉCUPÉREZ L'ID DE LA NOUVELLE COMMANDE
$commande_id = $pdo->lastInsertId();

// 3. INSÉREZ CHAQUE PRODUIT DANS commande_produit
$sql_produit = "INSERT INTO commande_produits (commande_id, produit_id, quantite, message_produit) 
                VALUES (?, ?, ?, ?)";
$stmt_produit = $pdo->prepare($sql_produit);

foreach ($ids as $index => $id_produit) {
    $quantite = (int)$quantites[$index];
    $message_produit = $messages_produits[$index] ?? '';
    
    if ($id_produit > 0 && $quantite > 0) {
        $stmt_produit->execute([
            $commande_id,       // ID de la commande principale
            $id_produit,        // ID du produit
            $quantite,          // Quantité
            $message_produit    // Message pour ce produit
        ]);
    }
}
// Vider le panier en session (si utilisé)
unset($_SESSION['panier']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Commande confirmée</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #fff0f6;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }
    .confirmation {
      background-color: #fff;
      border: 2px solid #ff99cc;
      padding: 30px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 0 10px rgba(255, 0, 128, 0.1);
      max-width: 500px;
      width: 100%;
    }
    .confirmation h2 {
      color: #cc0066;
      margin-bottom: 15px;
    }
    .btn-retour {
      padding: 10px 20px;
      background-color: #ff66a3;
      color: white;
      border: none;
      border-radius: 5px;
      text-decoration: none;
      font-size: 16px;
      cursor: pointer;
    }
    .btn-retour:hover {
      background-color: #e05592;
    }
  </style>
</head>
<body>
  <?php
    try {
        require_once '../config/fonctions_sms.php';
        
        // Formatage du numéro de téléphone
        $numero_client = preg_replace('/[^0-9]/',  '', $telephone);
        
        if (substr($numero_client, 0, 3) == '223') {
            $numero_client = '+' . $numero_client;
        } elseif (substr($numero_client, 0, 1) == '7' || substr($numero_client, 0, 1) == '9') {
            $numero_client = '+223' . $numero_client;
        } else {
            $numero_client = null;
        }
        
        if ($numero_client) {
            $message_sms = "Merci $nom pour votre commande chez Douceur Patisserie 🍯! Le livreur vous contactera rapidement. 🏍️";
            envoyerSMS($numero_client, $message_sms);
        }
    } catch (Exception $e) {
        echo "<div style='color: red;'>Erreur SMS: " . $e->getMessage() . "</div>";
    }
    ?>
  <div class="confirmation">
    <h2>🎉 Merci pour votre commande 🎊!</h2>
    <p>Nous avons bien reçu votre demande et nous vous contacterons rapidement.</p>
    
    <a href="../pages/index.php" class="btn-retour">← Retour à l'accueil</a>
  </div>
</body>
</html>
