<?php
session_start();

// Vérification admin redirige si l'admin n'est pas connecté
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../pages/admin_commande.php');
    exit();
}

// Connexion à la base
$pdo = new PDO('mysql:host=localhost;dbname=douceur;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$commande_id = $_GET['id'];//recupère l'ID de la commande depuis l'URL

// requête pour Récupérer les infos de base de la commande (premier produit)
$stmt_commande = $pdo->prepare("SELECT * FROM commandes WHERE id = ? LIMIT 1");
$stmt_commande->execute([$commande_id]);
$commande = $stmt_commande->fetch(PDO::FETCH_ASSOC);

if (!$commande) {
    die("Commande non trouvée");
}//si la commande n'existe pas , affiche une erreur et arrête le script

// Récupérer TOUS les produits de cette commande (même client, même date)
$stmt_produits = $pdo->prepare("
    SELECT p.nom AS nom_produit, p.prix AS prix_unitaire, cp.quantite, cp.message_produit
    FROM commande_produits cp
    JOIN produits p ON cp.produit_id = p.id
    WHERE cp.commande_id = ?
");
$stmt_produits->execute([$commande_id]);

$produits = $stmt_produits->fetchAll(PDO::FETCH_ASSOC);//recupère les produits sous forme de tableau

// Calculer le total
$total = 0;
foreach ($produits as $produit) {
    $total += $produit['prix_unitaire'] * $produit['quantite'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Détail Commande <?= $commande_id ?></title>
  <style>
    body { 
        font-family: Arial, sans-serif; 
        margin: 20px; 
        background-color: #fff0f6;
    }
    .container {
        max-width: 1000px;
        margin: 0 auto;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h1 {
        color: #cc0066;
        text-align: center;
    }
    .section {
        margin: 20px 0;
        padding: 15px;
        background: #fffaf5;
        border-radius: 8px;
        border-left: 4px solid #ff99cc;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
    }
    th, td {
        border: 1px solid #ffcce6;
        padding: 10px;
        text-align: left;
    }
    th {
        background-color: #ff99cc;
        color: white;
    }
    .total {
        font-size: 1.2em;
        font-weight: bold;
        color: #cc0066;
        text-align: right;
        margin-top: 20px;
        padding: 15px;
        background: #fff0f6;
        border-radius: 8px;
    }
    .btn-retour {
        display: block;
        padding: 10px 20px;
        background: #ff66a3;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        margin-top: 20px:
        text-align: center; /* Centre le texte */
        width: fit-content; /* S'adapte au contenu */
        margin-left: auto; /* Centre horizontalement */
        margin-right: auto; /* Centre horizontalement */
    }
    .btn-container {
      text-align: center;
      margin-top: 20px;
    }
    .btn-retour:hover {
        background: #e05592;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>📋 Détail de la Commande N°<?= $commande_id ?></h1>
 
  <div class="section">
    <h2>👤 Informations Client</h2>
    <p><strong>Nom :</strong> <?= htmlspecialchars($commande['nom']) ?></p>
    <p><strong>Téléphone :</strong> <?= htmlspecialchars($commande['telephone']) ?></p>
    <p><strong>Adresse :</strong> <?= htmlspecialchars($commande['adresse']) ?></p>
    <p><strong>Paiement :</strong> <?= htmlspecialchars($commande['paiement']) ?></p>
    <p><strong>Date :</strong> <?= $commande['date_commande'] ?></p>
    <p><strong>Statut :</strong> <?= $commande['statut'] ?></p>
    
    <?php if (!empty($commande['message'])): ?>
    <p><strong>Message général :</strong> <?= htmlspecialchars($commande['message']) ?></p>
    <?php endif; ?>
  </div>

  <div class="section">
    <h2>🛒 Produits Commandés</h2>
    <table>
      <thead>
        <tr>
          <th>Produit</th>
          <th>Quantité</th>
          <th>Prix Unitaire</th>
          <th>Total</th>
          <th>Message</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($produits as $produit): ?>
        <tr>
          <td><?= htmlspecialchars($produit['nom_produit']) ?></td>
          <td><?= $produit['quantite'] ?></td>
          <td><?= number_format($produit['prix_unitaire'], 0, ',', ' ') ?> FCFA</td>
          <td><?= number_format($produit['prix_unitaire'] * $produit['quantite'], 0, ',', ' ') ?> FCFA</td>
          <td><?= !empty($produit['message_produit']) ? htmlspecialchars($produit['message_produit']) : '-' ?></td>

        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    
    <div class="total">
      💰 Total Général : <?= number_format($total, 0, ',', ' ') ?> FCFA
    </div>
  </div>

  <a href="../pages/admin_commande.php" class="btn-retour">← Retour à la liste des commandes</a>
</div>

</body>
</html>