   <?php
   session_start();
   ?>
   
   <!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Menu - Pâtisserie Douceur</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

  <?php include '../includes/header.php'; ?>


   <section id="menu"><!--section principale du menu-->
    <h1 class="section-title" style="font-size: 3.0rem;">Notre Menu</h1>
    <div class="search-container"><!--zone de recherche-->
  <input type="text" id="search" placeholder="Rechercher un produit..." onkeyup="filterProduits()"><!--champs de recherche avec filtre dynamique-->
</div>


<!--chaque bloc contient un titre, une grille de produits,chaque produit a une image un nom et un bouton d'ajout-->
<div class="menu-container">
      <div class="menu-block" data-categorie="viennoiseries">
      <h2 style="font-size: 2.4rem">🥐 Viennoiseries</h2>
      <div class="produits-grille">
        <div class="produit-menu" data-id="3"data-categorie="viennoiserie" data-prix="600"><img src="../assets/images/croissant.jpeg" alt="Croissant"><p>Croissant</p> <div class="prix"> 600 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="4"data-categorie="viennoiserie" data-prix="600"><img src="../assets/images/painchoco.jpg" alt="Pain au chocolat"><p>Pain au chocolat</p> <div class="prix">600 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="5"data-categorie="viennoiserie" data-prix="600"><img src="../assets/images/painlait.jpeg" alt="Pain au lait"><p>Pain au lait</p> <div class="prix">600 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="6"data-categorie="viennoiserie" data-prix="600"><img src="../assets/images/painraisain.jpeg" alt="Pain au raisin"><p>Pain au raisin</p> <div class="prix">600 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="7"data-categorie="viennoiserie" data-prix="2500"><img src="../assets/images/brioche.jpeg" alt="Brioche"><p>Brioche</p> <div class="prix">2 500 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="8"data-categorie="viennoiserie" data-prix="2500"><img src="../assets/images/tressechoco.jpeg" alt="tresses au chocolat"><p>Tresses au Chocolat</p> <div class="prix">2 500 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="9"data-categorie="viennoiserie" data-prix="2500"><img src="../assets/images/pain_pepites.jpg" alt="Pain au pépites"><p>Pain au Pépites de chocolat</p> <div class="prix">2 500 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="10"data-categorie="viennoiserie" data-prix="2500"><img src="../assets/images/pain_suisse.jpeg" alt="Pain suisse"><p>Pain suisse</p> <div class="prix">2 500 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
      </div>
    </div>

    <div class="menu-block" data-categorie="plats et snacks">
      <h2 style="font-size: 2.8rem">🍕 Plats & Snacks</h2>
      <div class="produits-grille">
        <div class="produit-menu"data-id="11"data-categorie="plats" data-prix="7000"><img src="../assets/images/pizza.jpeg" alt="Pizza"><p>Pizza</p> <div class="prix">7 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="12"data-categorie="plats" data-prix="5000"><img src="../assets/images/hamburgur.jpeg" alt="Hamburger"><p>Hamburger</p> <div class="prix">5 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="13"data-categorie="plats" data-prix="4000"><img src="../assets/images/chawarma.jpeg" alt="Chawarma"><p>Chawarma</p> <div class="prix">4 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="14"data-categorie="plats" data-prix="4000"><img src="../assets/images/tacos.jpeg" alt="Tacos"><p>Tacos</p> <div class="prix">4 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="15"data-categorie="plats" data-prix="1000"><img src="../assets/images/pastel.jpeg" alt="Pastels"><p>Pastels</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="16"data-categorie="plats" data-prix="3000"><img src="../assets/images/nems.jpeg" alt="Nems"><p>Nems</p> <div class="prix">3 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="17"data-categorie="plats" data-prix="1000"><img src="../assets/images/brochettes.jpeg" alt="Brochette"><p>Brochette</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="18"data-categorie="plats" data-prix="1000"><img src="../assets/images/fritte.jpeg" alt="Frites"><p>Frites</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="19"data-categorie="plats" data-prix="3000"><img src="../assets/images/poisson.jpeg" alt="Poisson"><p>Poisson</p> <div class="prix">3 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="20"data-categorie="plats" data-prix="6000"><img src="../assets/images/poulet.jpeg" alt="Poulet"><p>Poulet</p> <div class="prix">6 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="21"data-categorie="plats" data-prix="1000"><img src="../assets/images/alloco.jpeg" alt="Alloco"><p>Alloco</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="22"data-categorie="plats" data-prix="1000"><img src="../assets/images/Attiéké_4.jpg" alt="Attiéké"><p>Attiéké</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
      </div>
    </div>

    <div class="menu-block"data-categorie="sucre">
      <h2 style="font-size: 2.8rem">🍰 Sucrés</h2>
      <div class="produits-grille">
        <div class="produit-menu"data-id="23"data-categorie="sucre" data-prix="1000"><img src="../assets/images/gateau.jpeg" alt="Gâteaux"><p>Gâteaux</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="24"data-categorie="sucre" data-prix="5000"><img src="../assets/images/petitfour.jpeg" alt="Petits fours"><p>Petits fours</p> <div class="prix">5 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="25"data-categorie="sucre" data-prix="4000"><img src="../assets/images/salade.jpeg" alt="Salade sucrée"><p>Salade sucrée</p> <div class="prix">4 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="26"data-categorie="sucre" data-prix="1000"><img src="../assets/images/crepes.jpeg" alt="crêpe"><p>Crêpe</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="27"data-categorie="sucre" data-prix="1000"><img src="../assets/images/gauffre.jpeg" alt="gauffre"><p>Gauffre</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="28"data-categorie="sucre" data-prix="1000"><img src="../assets/images/pancake.jpeg" alt="pancake"><p>Pancake</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="29"data-categorie="sucre" data-prix="1000"><img src="../assets/images/pain perdu.jpeg" alt="pain perdu"><p>Pain Perdu</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="30"data-categorie="sucre" data-prix="10000"><img src="../assets/images/gateau choco.jpeg" alt="gateau chocolat"><p>Gateaux au chocolat</p> <div class="prix">10 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="31"data-categorie="sucre" data-prix="10000"><img src="../assets/images/foret noir.jpeg" alt="Foret noire"><p>Forêt noire</p> <div class="prix">10 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="32"data-categorie="sucre" data-prix="10000"><img src="../assets/images/foret blanc.jpeg" alt="Foret blanche"><p>Forêt Blanche</p> <div class="prix">10 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
      </div>
    </div>

    <div class="menu-block"data-categorie="boissons">
      <h2 style="font-size: 2.8rem">🥤 Boissons</h2>
      <div class="produits-grille">
        <div class="produit-menu"data-id="33"data-categorie="boisson" data-prix="1000"><img src="../assets/images/bissap.jpeg" alt="Jus de bissap"><p>Jus de bissap</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="34"data-categorie="boisson" data-prix="1000"><img src="../assets/images/gingimbre.jpeg" alt="Jus de gingembre"><p>Jus de gingembre</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="35"data-categorie="boisson" data-prix="1000"><img src="../assets/images/coca.jpeg" alt="Coca-Cola"><p>Coca-Cola</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="36"data-categorie="boisson" data-prix="1000"><img src="../assets/images/fanta.jpeg" alt="Fanta"><p>Fanta</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="37"data-categorie="boisson" data-prix="1000"><img src="../assets/images/eau.jpeg" alt="Eau minérale"><p>Eau minérale</p> <div class="prix">600 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="38"data-categorie="boisson" data-prix="1000"><img src="../assets/images/sprite.jpeg" alt="Sprite"><p>Sprite</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="39"data-categorie="boisson" data-prix="1000"><img src="../assets/images/jusorange.jpeg" alt="Jus d'orange"><p>Jus d'orange</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="40"data-categorie="boisson" data-prix="1000"><img src="../assets/images/jusmangue.jpeg" alt="Jus de mangue"><p>Jus de mangue</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="41"data-categorie="boisson" data-prix="1000"><img src="../assets/images/juspomme.jpeg" alt="Jus de pomme"><p>Jus de pomme</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="42"data-categorie="boisson" data-prix="1000"><img src="../assets/images/jussouchet.jpeg" alt="Jus de souchet"><p>Jus de souchet</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="43"data-categorie="boisson" data-prix="1000"><img src="../assets/images/pepsi.jpeg" alt="Pepsi"><p>Pepsi</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="44"data-categorie="boisson" data-prix="1000"><img src="../assets/images/jus citron.jpeg" alt="Jus de citron"><p>Jus de citron</p> <div class="prix">1 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
      </div>
      </div>

      <div class="menu-block"data-categorie="glace">
      <h2 style="font-size: 3.1rem">🍨 Glaces</h2>
      <div class="produits-grille">
        <div class="produit-menu"data-id="45"data-categorie="glace" data-prix="1500"><img src="../assets/images/glacevanille.jpeg" alt="Glace Vanille"><p> Glace à la Vanille</p> <div class="prix">1 500 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="46"data-categorie="glace" data-prix="1500"><img src="../assets/images/glacechoco.jpeg" alt="Glace Chocolat"><p>Glace au Chocolat</p> <div class="prix">1 500 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="47"data-categorie="glace" data-prix="1500"><img src="../assets/images/glacefraise.jpeg" alt="Glace Fraise"><p>Glace à la Fraise</p> <div class="prix">1 500 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="48"data-categorie="glace" data-prix="1700"><img src="../assets/images/glacementh.jpeg" alt="Glace Menth"><p>Glace au Menth</p> <div class="prix">1 700 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="49"data-categorie="glace" data-prix="1700"><img src="../assets/images/glace pistache.jpeg" alt="Glace Pistache"><p>Glace à la Pistache</p> <div class="prix">1 700 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="50"data-categorie="glace" data-prix="1500"><img src="../assets/images/glace-mangue.jpg" alt="Glace Mangue"><p>Glace à la Mangue</p> <div class="prix">1 500 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="51"data-categorie="glace" data-prix="1500"><img src="../assets/images/glacecoco.jpeg" alt="Glace Coco"><p>Glace au Coco</p> <div class="prix">1 500 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="52"data-categorie="glace" data-prix="1700"><img src="../assets/images/glace myrtilles.jpeg" alt="Glace Myrtille"><p>Glace à la Myrtille</p> <div class="prix">1 700 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="53"data-categorie="glace" data-prix="1500"><img src="../assets/images/glace ananas.jpeg" alt="Glace Ananas"><p>Glace à l'Ananas</p> <div class="prix">1 500 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
      </div>
      </div>
      <div class="menu-block"data-categorie="milkshake">
      <h2 style="font-size: 2.5rem" >🥛 Milkshakes</h2>
      <div class="produits-grille">
        <div class="produit-menu"data-id="54"data-categorie="milkshake" data-prix="2000"><img src="../assets/images/milkchoco.jpeg" alt="Milkshake chocolat"><p> Milkshake au Chocolat</p> <div class="prix">2 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="56"data-categorie="milkshake" data-prix="3000"><img src="../assets/images/milkoreo.jpeg" alt="Milkshake Oreo"><p>Milkshake à l'Oreo</p> <div class="prix">3 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="57"data-categorie="milkshake" data-prix="2000"><img src="../assets/images/milkcerelac.jpeg" alt="Milkshake Cerelac"><p> Milkshake au Cerelac</p> <div class="prix">2 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="58"data-categorie="milkshake" data-prix="3000"><img src="../assets/images/milkpistache.jpeg" alt="Milkshake Pistache "><p> Milkshake à la Pistache</p> <div class="prix">3 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="59"data-categorie="milkshake" data-prix="2000"><img src="../assets/images/milk mangue.jpeg" alt="Milkshake Mangue"><p> Milkshake à la Mangue</p> <div class="prix">2 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="60"data-categorie="milkshake" data-prix="3000"><img src="../assets/images/milkbeurre.jpeg" alt="Milkshake Caramel "><p> Milkshake au Caramel beurre Salé</p> <div class="prix">3 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
        <div class="produit-menu"data-id="61"data-categorie="milkshake" data-prix="3000"><img src="../assets/images/cocomangue.jpeg" alt="Milkshake Coco-Mangue"><p>Milkshake Coco - Mangue</p> <div class="prix">3 000 FCFA</div><button class="btn-ajouter">Ajouter au panier</button></div>
      </div>
      </div>
  </section>
  <button id="btn-retour" style="display:none;">← Retour aux catégories</button>
  <button id="toggle-panier">🛒 Voir le panier</button>

<div id="panier" class="panier cache">
  <h3 style="font-size: 2rem">Panier</h3>
  <ul id="liste-panier"></ul>
  <div class="panier-actions">
  <button id="valider-panier">Valider le panier</button>
  <button id="vider-panier">Vider le panier</button>
  </div>
</div>

  <div class="retour-container">
  <button onclick="history.back()" class="btn-retour">← Retour</button>
</div>
<script>

  // TOGGLE AFFICHAGE PANIER
  const togglePanierBtn = document.getElementById('toggle-panier');//recupère le bouton qui permet d'afficher ou cacher le panier
  const panierDiv = document.getElementById('panier');//recu^père la div qui contient le panier

  togglePanierBtn.addEventListener('click', () => {//ajoute un ecouteur d'evenement au clic sur le bouton panier
    // bascule l'affichage du panier
    panierDiv.style.display = panierDiv.style.display === 'none' ? 'block' : 'none';
  });

  //FONCTION FILTRE PRODUIT SELON LE TEXTE SAISI
  function filterProduits() {
    const input = document.getElementById('search').value.toLowerCase();//recupère la valeur saisie dans le champ de recherche et la converti en minuscules
    const produits = document.querySelectorAll('.produit-menu');//recupère tous les éléments produits

    produits.forEach(produit => {//parcourt tous les produits
      const texte = produit.textContent.toLowerCase();//recupere tout le texte contenu dans le produit et le met en miniscule
      produit.style.display = texte.includes(input) ? 'block' : 'none';//si le texte contient la saisie de l'utilisateur, on affiche le produit sinon on le cache
    });
  }

  // PANIER
  const panier = [];//crée un tableau vide pour stocker les produits ajoutés au panier 
  const listePanier = document.getElementById('liste-panier');//selectionne la liste html où les produits du panier seront affichés
  const btnVider = document.getElementById('vider-panier');//selectionne le bouton pour vider le panier

  function afficherPanier() {//fonction pour afficher le contenu du panier
    listePanier.innerHTML = '';//vide d'aboord le contenu actuel de la liste
    if (panier.length === 0) {//si le panier est vide, afficher "panier vide"
      listePanier.innerHTML = '<li>Panier vide</li>';
      return;
    }

    panier.forEach((item, index) => {//parcourt tous les éléments du panier pour les afficher
      const li = document.createElement('li');//crée un élément li
      li.classList.add('panier-item'); // ajoute une classe CSS
      li.innerHTML = `
  <div class="ligne-principale">
    <div class="panier-info">
      <span class="nom">${item.nom}</span>
      <span class="quantite">x${item.quantite}</span>
      <span class="prix">${item.prix.toLocaleString()} FCFA</span>
    </div>
    `;
      const inputMessage = document.createElement('textarea');
    inputMessage.placeholder = 'Message';
    inputMessage.value = item.message || ''; // Si message déjà saisi
    inputMessage.addEventListener('change', (e) => {
      item.message = e.target.value; // Sauvegarde le message dans l'objet
    });
       
      //cree un bouton pour supprimer un produit du panier
      const btnSuppr = document.createElement('button');
      btnSuppr.textContent = 'x';
      btnSuppr.classList.add('btn-suppr');
      btnSuppr.onclick = () => {
        panier.splice(index, 1);//supprime le produit du tableau
        afficherPanier();//met à jour l'affichage
      };
      
      //ajoute le bouton au li et le li à la liste
      li.appendChild(inputMessage);
      li.appendChild(btnSuppr);
      listePanier.appendChild(li);
    });
   const liTotal = document.createElement('li');
  liTotal.innerHTML = `<strong>TOTAL: ${calculerTotal().toLocaleString()} FCFA</strong>`;
  liTotal.style.marginTop = '20px';
  liTotal.style.paddingTop = '20px';
  liTotal.style.borderTop = '2px solid #cc0066';
  listePanier.appendChild(liTotal);
}
  
    function ajouterAuPanier(id, nom, prix) {
    const produitExist = panier.find(p => p.id === id);//verifie si le produit existe dejà dans le panier
    if (produitExist) {
      produitExist.quantite++;//si oui augmenter la quantité
    } else {
      panier.push({ id, nom, prix:parseInt(prix), quantite: 1 });//si non ajoute le produit avec quantité 1
    }
    afficherPanier();
    updateCartIcon(); 
    function updateCartIcon() {
  const totalItems = panier.reduce((sum, item) => sum + item.quantite, 0);
  togglePanierBtn.textContent = `🛒 Panier (${totalItems})`;
}
  }

  document.querySelectorAll('.btn-ajouter').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();//empêche le comportement par defaut du bouton
      const produitElement = e.target.closest('.produit-menu');//recupère le produit associé
      const nomProduit = produitElement.querySelector('p').textContent;//recupère le nom
      const idProduit = produitElement.getAttribute('data-id');//recupère l'id
      const prixProduit = produitElement.getAttribute('data-prix');
      ajouterAuPanier(idProduit, nomProduit, prixProduit);//ajoute le produit au panier
    });
  });
  function calculerTotal() {
  return panier.reduce((total, item) => {
    return total + (item.prix * item.quantite);
  }, 0);
}
// vide le panier lorsqu"on clique sur le bouton "vider"
  btnVider.addEventListener('click', () => {
    panier.length = 0;//supprime tous les éléments
    afficherPanier();//met à jour l'affichage
  });

  afficherPanier();

  document.getElementById('valider-panier').addEventListener('click', () => {
    if (panier.length === 0) {
      alert('Le panier est vide !');
      return;
    }
      panier.forEach((item, index) => {
    const inputMessage = document.querySelector(`#liste-panier li:nth-child(${index + 1}) input`);
    if (inputMessage) {
      item.message = inputMessage.value;
    }
    function updateCartIcon() {
  const totalItems = panier.reduce((sum, item) => sum + item.quantite, 0);
  togglePanierBtn.textContent = `🛒 Panier (${totalItems})`;
}
  });
     
    //crée un formulaire dynamique pour envoyer les données
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'commander.php';
     
    //crée un champ caché contenant les produits du panier JSON
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'panier_json';
    input.value = JSON.stringify(panier);
    
    //ajoute le champ au formulaire et soumet le formulaire
    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
  });

  // MENU HAMBURGER
  const hamburger = document.querySelector('.hamburger');//selectionne l'élément qui represente le bouton hamburger du menu
  const navMenu = document.getElementById('nav-menu');//selectionne la div qui contirnt le menu de navigation

  hamburger.addEventListener('click', () => {//ajoute un ecoueur d'evenement sur le clic du hamburger
    const expanded = hamburger.getAttribute('aria-expanded') === 'true';//verifie i le menu est actuellement ouvert
    hamburger.setAttribute('aria-expanded', !expanded);//met à jour l'attribut aria-expanded pour refléter l'état inverse (ouvert/fermé)
    navMenu.classList.toggle('active');//ajoute ou enlève la classe active pour afficher ou cacher le menu via le css
  });

  // GRILLES DE PRODUITS PAR BLOC
  const blocs = document.querySelectorAll('.menu-block');
  blocs.forEach(bloc => {
    const titre = bloc.querySelector('h2');
    const grille = bloc.querySelector('.produits-grille');

    // Masquer la grille au départ
    grille.style.display = 'none';

    titre.style.cursor = 'pointer';
    titre.addEventListener('click', () => {
      // Masquer toutes les autres grilles
      blocs.forEach(b => {
        if (b !== bloc) b.querySelector('.produits-grille').style.display = 'none';
      });

      // Afficher ou masquer la grille du bloc cliqué
      grille.style.display = grille.style.display === 'none' ? 'grid' : 'none';
    });
  });
</script>

<form id="panierForm" action="commander.php" method="post" style="display: none;">
  <input type="hidden" name="panier_json" id="panier_json">
</form>

<script>
const categories = document.querySelectorAll('.menu-block'); // tous les blocs catégories
const produits = document.querySelectorAll('.produits');      // toutes les grilles de produits
const btnRetour = document.getElementById('btn-retour');      // bouton retour

// Clic sur une catégorie
categories.forEach(cat => {
    cat.addEventListener('click', () => {
        const idCat = cat.getAttribute('data-categorie');

        // Masquer toutes les catégories
        categories.forEach(c => c.style.display = 'none');

        // Afficher uniquement la catégorie cliquée
        cat.style.display = 'block';

        // Masquer toutes les grilles de produits
        produits.forEach(p => p.style.display = 'none');

        // Afficher uniquement la grille de la catégorie cliquée
        const grille = document.querySelector(`.produits[data-categorie="${idCat}"]`);
        if (grille) {
            grille.style.display = 'block';
        }

        // Afficher le bouton retour
        btnRetour.style.display = 'inline-block';
    });
});

// Clic sur le bouton retour
btnRetour.addEventListener('click', () => {
    // Réafficher toutes les catégories
    categories.forEach(c => {
        c.style.display = 'block';
        c.classList.remove('fullscreen'); // supprime la classe fullscreen si utilisée
    });

    // Cacher toutes les grilles de produits
    produits.forEach(p => p.style.display = 'none');

    //cacher toutes les grille internes
    document.querySelectorAll('.produits-grille').forEach(g => g.style.display = 'none');

    // Cacher le bouton retour
    btnRetour.style.display = 'none';
});
</script>
<?php include '../includes/footer.php'; ?>


</body>
</html>
