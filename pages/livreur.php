<?php
session_start();

// Rediriger si le livreur n'est pas connecté
if (!isset($_SESSION['livreur_id'])) {
    header('Location: ../pages/login_livreur.php');
    exit;
}
try {
    // Connexion à la base de données
    $pdo = new PDO('mysql:host=localhost;dbname=douceur;charset=utf8', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les commandes affectées à ce livreur
    $livreur_id = $_SESSION['livreur_id'];
   $sql = "SELECT c.*, 
               GROUP_CONCAT(p.nom SEPARATOR ', ') AS produits,
               GROUP_CONCAT(cp.quantite SEPARATOR ', ') AS quantites
        FROM commandes c
        LEFT JOIN commande_produits cp ON c.id = cp.commande_id
        LEFT JOIN produits p ON cp.produit_id = p.id
        WHERE c.id_livreur = ?
        GROUP BY c.id
        ORDER BY c.date_commande DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$livreur_id]);
    $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Mise à jour du statut d'une commande
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'], $_POST['statut'])) {
        $id = $_POST['id'];
        $statut = $_POST['statut'];

        $update = $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?");
        $update->execute([$statut, $id]);
        // Dans livreur.php, après $update->execute([$statut, $id]);

if ($statut === "En cours") {
    require_once '../config/fonctions_sms.php';

    // Récupère le numéro du client
    $numero_client = $commande['telephone'];
    if (substr($numero_client, 0, 1) != '+') {
        $numero_client = '+223' . $numero_client;
    }

    $message = "Votre livreur Douceur Patisserie est en route ! 🛵 La commande #" . $commande['id'] . " arrive bientôt.";
    envoyerSMS($numero_client, $message);
}

        header("Location: ../pages/livreur.php"); // Recharge la page après mise à jour
        exit;
    }

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Interface Livreur - Pâtisserie Douceur</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #fff0f6;
      margin: 0;
      padding: 20px;
      color: #333;
    }
    h1 {
      color: #d63384;
      text-align: center;
      margin-bottom: 30px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 30px;
      background-color: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(214, 51, 132, 0.2);
    }
    th, td {
      padding: 15px 20px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }
    th {
      background-color: #d63384;
      color: white;
    }
    tr:last-child td {
      border-bottom: none;
    }

    .btn-status {
      padding: 8px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      color: white;
      transition: background-color 0.3s ease;
    }
    .btn-pending { background-color: #f59f9f; }
    .btn-pending:hover { background-color: #e06666; }
    .btn-inprogress { background-color: #f0ad4e; }
    .btn-inprogress:hover { background-color: #d48824; }
    .btn-delivered { background-color: #5cb85c; }
    .btn-delivered:hover { background-color: #3d7d3d; }

    /* Livrée : texte barré */
    .lignee-livree td {
      text-decoration: line-through;
      color: gray;
    }

    /* En cours : fond jaune clair */
    .lignee-encours td {
      background-color: #fff3cd;
      color: #856404;
      font-weight: bold;
    }

    /* En attente : fond rouge clair */
    .lignee-attente td {
      background-color: #f8d7da;
      color: #721c24;
      font-weight: bold;
    }

    @media (max-width: 600px) {
      table, thead, tbody, th, td, tr { display: block; }
      th { display: none; }
      tr {
        margin-bottom: 15px;
        background-color: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(214, 51, 132, 0.2);
      }
      td {
        padding-left: 50%;
        position: relative;
        border: none;
        border-bottom: 1px solid #eee;
        text-align: right;
      }
      td::before {
        position: absolute;
        top: 15px;
        left: 20px;
        width: 45%;
        white-space: nowrap;
        font-weight: bold;
        color: #d63384;
      }
      td:nth-of-type(1)::before { content: "Nom Client"; }
      td:nth-of-type(2)::before { content: "Adresse"; }
      td:nth-of-type(3)::before { content: "Produit"; }
      td:nth-of-type(4)::before { content: "Quantité"; }
      td:nth-of-type(5)::before { content: "Statut"; }
    }
  </style>
</head>
<body>

  <h1>Interface Livreur - Pâtisserie Douceur</h1>

  <p style="text-align: center; margin-bottom: 30px;">
    <a href="../pages/logout.php" style="color: #d63384; text-decoration: none; font-weight: bold;">Déconnexion</a>
  </p>

  <table>
    <thead>
      <tr>
        <th>Nom Client</th>
        <th>Adresse</th>
        <th>Téléphone</th>
        <th>Produit</th>
        <th>Quantité</th>
        <th>Statut</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($commandes)): ?>
        <tr>
          <td colspan="5" style="text-align: center; padding: 20px; color: #888;">
            Aucune commande ne vous est affectée pour le moment.
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($commandes as $commande): ?>
          <tr class="<?= $commande['statut'] === 'Livrée' ? 'lignee-livree' : ($commande['statut'] === 'En cours' ? 'lignee-encours' : ($commande['statut'] === 'En attente' ? 'lignee-attente' : '')) ?>">
            <td><?= htmlspecialchars($commande['nom']) ?></td>
            <td><?= htmlspecialchars($commande['adresse']) ?></td>
            <td><?= htmlspecialchars($commande['telephone']) ?></td>
            <td><?= htmlspecialchars($commande['produits'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($commande['quantites'] ?? 'N/A') ?></td>
            <td>
              <form method="post" style="display: flex; gap: 5px;">
                <input type="hidden" name="id" value="<?= $commande['id'] ?>">
                <button name="statut" value="En attente" class="btn-status btn-pending" <?= $commande['statut'] === 'En attente' ? 'disabled' : '' ?>>En attente</button>
                <button name="statut" value="En cours" class="btn-status btn-inprogress" <?= $commande['statut'] === 'En cours' ? 'disabled' : '' ?>>En cours</button>
                <button name="statut" value="Livrée" class="btn-status btn-delivered" <?= $commande['statut'] === 'Livrée' ? 'disabled' : '' ?>>Livrée</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>