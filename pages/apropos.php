
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos - Pâtisserie Douceur</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include '../includes/header.php'; ?>
    <!-- Section À propos -->
    <section class="apropos">
        <div class="apropos-texte">
            <h2>À propos de nous</h2>
            <p>
                Chez <strong>Pâtisserie Douceur</strong>, nous croyons que chaque bouchée doit être un moment de bonheur.
                Depuis notre ouverture, nous créons des pâtisseries artisanales avec des ingrédients frais et de qualité.
            </p>

            <p>
                Notre équipe de pâtissiers passionnés travaille chaque jour pour offrir à nos clients des créations gourmandes
                et élégantes, allant des viennoiseries moelleuses aux desserts raffinés.
            </p>

            <h3>Nos valeurs</h3>
            <ul>
                <li>🍰 Qualité artisanale</li>
                <li>💖 Service chaleureux</li>
                <li>🌸 Créativité et passion</li>
            </ul>
        </div>

        <div class="apropos-image">
            <img src="../assets/images/patisserie.jpg" alt="Pâtisserie Douceur">
        </div>
    </section>

    <!-- Bloc avec statistiques -->
    <section class="stats">
        <div>
            <h3>+2000</h3>
            <p>Clients satisfaits</p>
        </div>
        <div>
            <h3>+150</h3>
            <p>Recettes créées</p>
        </div>
        <div>
            <h3>5 ans</h3>
            <p>d'expérience</p>
        </div>
    </section>

    <style>
        .apropos {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            padding: 3rem 1rem;
            max-width: 1200px;
            margin: 0 auto;
            align-items: center;
        }

        .apropos-texte {
            flex: 1;
            min-width: 300px;
        }

        .apropos-texte h2 {  
            font-size: 2rem;
            color: #d63384;
            margin-bottom: 1rem;
        }

        .apropos-texte h3 {
            font-size: 1.5rem;
            color: #d63384;
            margin: 1.5rem 0 1rem 0;
        }

        .apropos-texte p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 1rem;
            color: #333;
        }

        .apropos-texte ul {
            list-style: none;
            padding: 0;
        }

        .apropos-texte li {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            padding: 0.5rem 0;
        }

        .apropos-image {
            flex: 1;
            min-width: 300px;
            text-align: center;
        }

        .apropos-image img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .stats {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 2rem;
            padding: 2rem 1rem;
            background-color: #fff0f6;
            margin: 2rem 0;
        }

        .stats div {
            text-align: center;
            min-width: 150px;
        }

        .stats h3 {
            font-size: 2.5rem;
            color: #d63384;
            margin: 0;
        }

        .stats p {
            font-size: 1.1rem;
            color: #666;
            margin: 0.5rem 0 0 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .apropos {
                flex-direction: column;
                padding: 2rem 1rem;
                gap: 1.5rem;
            }

            .apropos-texte {
                min-width: unset;
                width: 100%;
            }

            .apropos-texte h2 {
                font-size: 1.8rem;
            }

            .apropos-texte h3 {
                font-size: 1.3rem;
            }

            .stats {
                gap: 1.5rem;
                padding: 1.5rem 1rem;
            }

            .stats div {
                min-width: 120px;
            }

            .stats h3 {
                font-size: 2rem;
            }
        }

        @media (max-width: 480px) {
            .apropos-texte h2 {
                font-size: 1.6rem;
            }

            .stats {
                flex-direction: column;
                gap: 1rem;
            }

            .stats div {
                min-width: unset;
                width: 100%;
            }
        }
    </style>

<?php include '../includes/footer.php'; ?>
</body>
</html>