<?php
session_start();/*active les sessions php
 pour maintenir l'etat utilisateur entre les pages*/

// CONNEXION À LA BASE DE DONNÉES
//definition des paramètres de connexion à la base de donnée
$host = 'localhost';//hôte de la base de donnée(local)
$dbname = 'douceur';//nom de la base de donnée
$user = 'root';//nom d'utilisateur de la base de donnée
$pass = '';//mot de passe de la BD (vide en developpement)

try {
  //crée une nouvelle instance de connexion PDO a la base Mysql
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);

    //definit le mode de gestion des erreurs: generation d'exeptions en cas d'erreur
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  //en cas d'echec de connexion, affiche un message d'erreur et arrête l'exécution
    die("Erreur de connexion : " . $e->getMessage());
} 

/*preparation d'un tableau pour stocker les produits à commander et un booléen
pour savoir si on vient d'un panier ou d'une commande directe*/
$produitsCommandes = [];
$avecPanier = false;

// Cas 1 : Panier complet envoyé via JSON
if (!empty($_POST['panier_json'])) {
    $panier = json_decode($_POST['panier_json'], true);
    $avecPanier = true;

    if (is_array($panier)) {
        foreach ($panier as $item) {
            $produitsCommandes[] = [
                'id' => (int)$item['id'],
                'nom' => htmlspecialchars($item['nom']),
                'quantite' => (int)$item['quantite'],
                'message' => $item['message'] ?? '' // ← AJOUT IMPORTANT
            ];
        }
    }
}
// Cas 2 : Commande d'un seul produit par l'URL
elseif (!empty($_GET['id']) && !empty($_GET['nom'])) {
    $produitsCommandes[] = [
        'id' => (int)$_GET['id'],
        'nom' => htmlspecialchars($_GET['nom']),
        'quantite' => 1,
        'message' => ''
    ];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Commander - Pâtisserie Douceur</title>
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
<?php include '../includes/header.php'; ?>


 <section id="commander">
  <h1 class="section-title" style="font-size: 3.0rem">Passer une commande</h1>

  <!--on affiche un tableau récapitulatif Produit - quantité -->
 <?php if (!empty($produitsCommandes)): ?>
  <h3 style="text-align: center;">🧾 Récapitulatif de votre commande</h3>
  <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%; max-width: 400px;">
    <thead>
      <tr>
        <th>Produit</th>
        <th>Quantité</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($produitsCommandes as $prod): ?>
        <tr>
          <td><?= htmlspecialchars($prod['nom']) ?></td>
          <td style="text-align:center;"><?= (int)$prod['quantite'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php
// Calcul du total général
$totalGeneral = 0;
foreach ($produitsCommandes as $prod) {
    // Récupérez le prix depuis la base de données
    $req = $pdo->prepare("SELECT prix FROM produits WHERE id = ?");
    $req->execute([$prod['id']]);
    $prix = $req->fetchColumn();
    $totalGeneral += $prix * $prod['quantite'];
}
?>

<div style="text-align: center; margin: 20px 0;">
    <h3>Total de la commande : <strong><?= number_format($totalGeneral, 0, ',', ' ') ?> FCFA</strong></h3>
</div>

  <form class="commande-formulaire" action="traitement.php" method="post">
    
    <!-- Champs cachés pour les produits -->
    <?php foreach ($produitsCommandes as $index => $prod): ?>
        <input type="hidden" name="id_produit[]" value="<?= $prod['id'] ?>">
        <input type="hidden" name="quantite[]" value="<?= $prod['quantite'] ?>">
        <input type="hidden" name="message_produit[]" value="<?= htmlspecialchars($prod['message'] ?? '') ?>">
    <?php endforeach; ?>

    <?php if (empty($produitsCommandes)): ?>
      <label for="id_produit">Produit :</label>
      <select name="id_produit" id="id_produit" required>
        <option value="">Choisissez un produit</option>
        <?php
        $produits = $pdo->query("SELECT id, nom FROM produits");
        
        foreach ($produits as $produit) {
            echo "<option value='{$produit['id']}'>" . htmlspecialchars($produit['nom']) . "</option>";
        }
        ?>
      </select>

      <label for="quantite">Quantité :</label>
      <input type="number" id="quantite" name="quantite" min="1" value="1" required>
    <?php endif; ?>

    <label for="nom">Nom complet :</label>
    <input type="text" id="nom" name="nom" required>

    <label for="telephone">Téléphone :</label>
    <input type="tel" id="telephone" name="telephone" required>

    <label for="adresse">Adresse de livraison :</label>
    <input type="text" id="adresse" name="adresse" required>

    <label for="message">Autres détails :</label>
    <textarea id="message" name="message" rows="4"></textarea>

    <label for="paiement">Mode de paiement :</label>
    <select name="paiement" id="paiement" required>
      <option value="">Choisissez un mode de paiement</option>
      <option value="Paiement à la livraison">Paiement à la livraison</option>
      <option value="Orange Money">Orange Money</option>
      <option value="Moov Money">Moov Money</option>
      <option value="Wave">Wave</option>
    </select>

    <button type="submit">Envoyer la commande</button>
  </form>
</section>

<script>
  const form = document.querySelector('.commande-formulaire');
  
  form.addEventListener('submit', function(e) {
    const nom = form.nom.value.trim();
    const telephone = form.telephone.value.trim();
    const adresse = form.adresse.value.trim();
    const telRegex = /^[0-9]{8,15}$/;

    if (nom === '') {
      alert('Veuillez entrer votre nom.');
      e.preventDefault(); return;
    }

    if (!telRegex.test(telephone)) {
      alert('Numéro de téléphone invalide.');
      e.preventDefault(); return;
    }

    if (adresse === '') {
      alert('Veuillez entrer votre adresse.');
      e.preventDefault(); return;
    }

    if (form.id_produit && form.id_produit.value === '') {
      alert('Veuillez choisir un produit.');
      e.preventDefault(); return;
    }
  });
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
