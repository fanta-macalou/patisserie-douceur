<?php
session_start();

try {
    $pdo = new PDO("mysql:host=localhost;dbname=douceur", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone']; // NOUVEAU CHAMP
    $mot_de_passe = $_POST['mot_de_passe'];

    // Vérifier si l'email existe déjà
    $stmt = $pdo->prepare("SELECT id FROM livreurs WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $erreur = "Cet email est déjà utilisé.";
    } else {
        // Hasher le mot de passe
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        // Insérer dans la base de données AVEC le téléphone
        $stmt = $pdo->prepare("INSERT INTO livreurs (nom, email, telephone, mot_de_passe) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $email, $telephone, $mot_de_passe_hash]);

        // Rediriger vers la page de connexion
        header("Location: ../pages/login_livreur.php"); // Redirige vers la connexion
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Livreur</title>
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
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(214, 51, 132, 0.2);
            width: 300px;
        }

        h2 {
            text-align: center;
            color: #d63384;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #d63384;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #b0256a;
        }

        .message {
            text-align: center;
            margin-top: 15px;
        }

        .message.success {
            color: green;
        }

        .message.erreur {
            color: red;
        }
    </style>
</head>
<body>
    <form method="post">
        <h2>Inscription Livreur</h2>
        <input type="text" name="nom" placeholder="NOM et PRÉNOM" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="tel" name="telephone" placeholder="Téléphone (ex: 79 00 00 00)" required> <!-- NOUVEAU CHAMP -->
        <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
        
        <button type="submit">S'inscrire</button>

        <?php if (isset($erreur)): ?>
            <p class="message erreur"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>
    </form>
</body>
</html>