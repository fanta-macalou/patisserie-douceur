<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil - Pâtisserie Douceur</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body id="accueil">
      <?php include '../includes/header.php'; ?>

     <!--Conteneur pour le logo rond -->
    <div class="logo-rond">
  <img src="../assets/images/chef.jpeg" alt="Logo Pâtisserie" /><!--image du logo de l'ecran d'accueil -->
</div>
<section class="accueil">
    <div class="overlay">
      <h1 class="titre-accueil" style="font-size: 4.1rem;">Bienvenue chez Pâtisserie Douceur</h1>
      <p class="slogan-accueil">Le goût du bonheur dans chaque bouchée</p>
    </div>
    <footer>
  <p> &copy;2025 Pâtisserie Douceur-Tous droits réservés</p>
</footer>
  </section>

<!--debut du script pour le menu responsive -->
<script>
  const hamburger = document.querySelector('.hamburger');//selectionne le bouton hamburger
  const navMenu = document.getElementById('nav-menu');//selectionne le menu de vavigation

  hamburger.addEventListener('click', () => {//ajoute un élément au clic
    const expanded = hamburger.getAttribute('aria-expanded') === 'true' || false;//verifie si le menu est dejà ouvert
    hamburger.setAttribute('aria-expanded', !expanded);
    navMenu.classList.toggle('active');//affiche ou cache le menu avec la classe "show"
  });
</script> 
</body>
</html>
