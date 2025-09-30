<?php
session_start();
// Connexion à la base de données
try {
  $conn = new PDO("mysql:host=localhost;dbname=douceur;charset=utf8", "root", "");
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Traitement du formulaire
$erreur = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST['email']);
  $mot_de_passe = $_POST['mot_de_passe'];

  // Vérifie si le livreur existe
  $stmt = $conn->prepare("SELECT * FROM livreurs WHERE email = ?");
  $stmt->execute([$email]);
  $livreur = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($livreur && password_verify($mot_de_passe, $livreur['mot_de_passe'])) { // Vérifie si un livreur a été trouvé et si le mot de passe correspond
    $_SESSION['livreur_id'] = $livreur['id'];//stocke l'ID du livreur dans la session pour maintenir la connexion
    header("Location: ../pages/livreur.php");//redirige le livreur vers son interface principale
    
    //arrête l'exécution du script pour éviter toute continuation indésirable
    exit();

  } else {
    $erreur = "Identifiants incorrects.";//si identifiants incorrectes, prepare un message d'erreur 
  }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion Livreur - Pâtisserie Douceur</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fff0f6;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    form {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(214, 51, 132, 0.2);
      width: 300px;
      text-align: center;
    }
    input {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    button {
      background-color: #d63384;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      width: 100%;
    }
    p {
      color: red;
      margin-top: 10px;
    }
  </style>
</head>
<body>

  <form method="post">
    <h2>Connexion Livreur</h2>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
    <button type="submit">Se connecter</button>
    <?php if (!empty($erreur)) echo "<p>$erreur</p>"; ?>
  </form>

</body>
</html>
