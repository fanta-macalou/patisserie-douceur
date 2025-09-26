<?php
session_start();

// Connexion à la base
$pdo = new PDO('mysql:host=localhost;dbname=douceur;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// DÉSACTIVER LE MODE ONLY_FULL_GROUP_BY TEMPORAIREMENT
$pdo->exec("SET SESSION sql_mode = ''");

// GESTION DE L'AFFECTATION D'UN LIVREUR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['affecter'])) {
    $commande_id = $_POST['commande_id'];
    $livreur_id = $_POST['livreur_id'];
    
    $stmt = $pdo->prepare("UPDATE commandes SET id_livreur = ? WHERE id = ?");
    $stmt->execute([$livreur_id, $commande_id]);
    
    // ENVOI SMS AU CLIENT
    require_once '../config/fonctions_sms.php';
    
    // Récupère les infos de la commande
    $stmt_commande = $pdo->prepare("SELECT * FROM commandes WHERE id = ?");
    $stmt_commande->execute([$commande_id]);
    $commande = $stmt_commande->fetch(PDO::FETCH_ASSOC);
    
    // Récupère les infos du livreur
    $stmt_livreur = $pdo->prepare("SELECT nom, telephone FROM livreurs WHERE id = ?");
    $stmt_livreur->execute([$livreur_id]);
    $livreur = $stmt_livreur->fetch(PDO::FETCH_ASSOC);

    if ($commande && $livreur) {
        // Formatage du numéro du client
        $numero_client = preg_replace('/[^0-9]/', '', $commande['telephone']);
        if (substr($numero_client, 0, 3) == '223') {
            $numero_client = '+' . $numero_client;
        } elseif (substr($numero_client, 0, 1) == '7' || substr($numero_client, 0, 1) == '9') {
            $numero_client = '+223' . $numero_client;
        }

        if ($numero_client) {
            // Compose le message PERSONNALISÉ
            $message = "Merci {$commande['nom']} ! Votre commande de chez pâtisserie Douceur est avec le livreur : {$livreur['nom']} ({$livreur['telephone']}). Livraison en cours ! 🎂";
            
            // Envoie le SMS
            envoyerSMS($numero_client, $message);
        }
    }
    // FIN SMS
    
    header("Location: ../pages/admin_commande.php"); // Recharge la page
    exit;
}

// GESTION DE LA DÉSAFFECTATION D'UN LIVREUR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['desaffecter'])) {
    $commande_id = $_POST['commande_id'];
    
    $stmt = $pdo->prepare("UPDATE commandes SET id_livreur = NULL WHERE id = ?");
    $stmt->execute([$commande_id]);
    
    header("Location: ../pages/admin_commande.php");
    exit;
}

// RÉCUPÈRE LA LISTE DES LIVREURS
$stmt = $pdo->query("SELECT * FROM livreurs");
$livreurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../pages/admin_commande.php");
    exit;
}

// Vérifier si l'admin est déjà connecté
if (!isset($_SESSION['admin_id'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['mot_de_passe'])) {
            $_SESSION['admin_id'] = $admin['id'];
            header("Location: ../pages/admin_commande.php");
            exit;
        } else {
            $error = "Identifiants incorrects";
        }
    }

    // Formulaire de connexion
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
      <meta charset="UTF-8">
      <title>Connexion Admin</title>
      <style>
        body { font-family: Arial; background:#f2f2f2; padding:50px; }
        .login-box {
          max-width:400px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2);
        }
        input { width:100%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:5px; }
        button { background:#b30059; color:white; border:none; padding:10px; width:100%; border-radius:5px; cursor:pointer; }
        button:hover { background:#800040; }
        h2 { text-align:center; color:#b30059; }
      </style>
    </head>
    <body>
      <div class="login-box">
        <h2>Connexion Administrateur</h2>
        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">Se connecter</button>
        </form>
      </div>
    </body>
    </html>
    <?php
    exit; // stop ici tant que pas connecté
}

// Ici l'admin est connecté
// Récupère les commandes UNIQUES avec tous leurs produits groupés
// REQUÊTE CORRECTE POUR VOTRE NOUVELLE STRUCTURE :
$sql = "SELECT 
            c.id,
            c.nom,
            c.telephone, 
            c.adresse,
            c.paiement,
            c.date_commande,
            c.statut,
            c.id_livreur,
            c.message,
            GROUP_CONCAT(p.nom SEPARATOR ', ') AS produits,
            GROUP_CONCAT(cp.quantite SEPARATOR ', ') AS quantites,
            GROUP_CONCAT(cp.message_produit SEPARATOR ' | ') AS messages_produits,
            l.nom AS nom_livreur,
            COUNT(cp.produit_id) as nb_produits
        FROM commandes c
        LEFT JOIN commande_produits cp ON c.id = cp.commande_id
        LEFT JOIN produits p ON cp.produit_id = p.id
        LEFT JOIN livreurs l ON c.id_livreur = l.id
        GROUP BY c.id
        ORDER BY c.date_commande DESC";
$stmt = $pdo->query($sql);
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Liste des commandes</title>
  <style>
    body { font-family: Arial; padding: 20px; }
    h1 { font-size: 2rem; text-align:center; color: #b30059; }
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #1e0202ff; padding: 8px; text-align: left;
    text-align: left;
    max-width: 150px; /* limite la largeur */
    white-space: nowrap; /* empêche le retour à la ligne automatique */
    overflow: hidden;   /* cache le dépassement */
    text-overflow: ellipsis; /* ajoute "..." si trop long */  }
    th { background-color: #f4729dff; }
    .logout { text-align:right; margin-bottom:10px; }
    .logout a { background:#b30059; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; }
    .logout a:hover { background:#800040; }
    select, .btn-affecter { 
        padding: 5px; 
        margin: 2px; 
        border-radius: 4px; 
        border: 1px solid #ccc;
    }
    .btn-affecter {
        background: #b30059;
        color: white;
        border: none;
        cursor: pointer;
    }
    .btn-affecter:hover {
        background: #800040;
    }
  </style>
</head>
<body>
  <div class="logout">
    <a href="../pages/admin_commande.php?logout=1">Déconnexion</a>
  </div>

  <h1 style="font-size: 2.8rem;">Liste des commandes reçues</h1>

  <table>
    <tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Téléphone</th>
    <th>Date</th>
    <th>Statut</th>
    <th>Livreur</th>
    <th>Action</th>
</tr>
<?php foreach ($commandes as $commande): ?>
<tr>
    <td><?= htmlspecialchars($commande['id']) ?></td>
    <td><?= htmlspecialchars($commande['nom']) ?></td>
    <td><?= htmlspecialchars($commande['telephone']) ?></td>
    <td><?= htmlspecialchars($commande['date_commande']) ?></td>
    <td><?= htmlspecialchars($commande['statut'] ?? 'Non défini') ?></td>

    <td>
    <?= htmlspecialchars($commande['nom_livreur'] ?? 'Non affectée') ?>
</td>

   <td>
    <form method="POST" style="display: inline;">
        <input type="hidden" name="commande_id" value="<?= $commande['id'] ?>">
        <select name="livreur_id" required style="margin-bottom: 8px;">
            <option value="">Choisir un livreur</option>
            <?php foreach ($livreurs as $livreur): ?>
                <option value="<?= $livreur['id'] ?>"><?= $livreur['nom'] ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" name="affecter" class="btn-affecter">OK</button>
    </form>
    
    <div style="display: flex; gap: 10px; margin-top: 8px;">
        <?php if (!empty($commande['id_livreur'])): ?>
        <form method="POST" style="display: inline;">
            <input type="hidden" name="commande_id" value="<?= $commande['id'] ?>">
            <button type="submit" name="desaffecter" 
                    style="background: #d63384; color: white; padding: 6px 12px; border: none; border-radius: 4px; font-size: 12px;">
                🗑️ Désaffecter
            </button>
        </form>
        <?php endif; ?>
        
        <a href="../pages/commande_details.php?id=<?= $commande['id'] ?>" style="text-decoration: none;">
            <button style="background: #b30059; color: white; padding: 6px 12px; border: none; border-radius: 4px; font-size: 12px;">
                👁 Voir détails
            </button> 
        </a>
    </div>
</td>
</tr>
<?php endforeach; ?>

  </table>
</body>
</html>
