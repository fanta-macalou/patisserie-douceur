<header>
  <?php
// Déterminer le chemin de base selon l'emplacement
$base_path = (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? '../' : '';
?>
  <nav class="navbar">
    <button class="hamburger" aria-label="Menu" aria-expanded="false" aria-controls="nav-menu">
      <span class="bar"></span>
      <span class="bar"></span>
      <span class="bar"></span>
    </button>
    <ul id="nav-menu">
    <li><a href="<?php echo $base_path; ?>index.php">Accueil</a></li>
    <li><a href="<?php echo $base_path; ?>menu.php">Menu</a></li>
    <li><a href="<?php echo $base_path; ?>commander.php">Passer une Commande</a></li>
    <li><a href="<?php echo $base_path; ?>contact.php">Contact</a></li>
    <li><a href="<?php echo $base_path; ?>apropos.php">À propos</a></li>
    </ul>
  </nav>
  <style>
  /* STYLES DE BASE */
  .navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #d63384;
    padding: 1rem 2rem;
    position: relative;
  }
 
  #nav-menu {
    display: flex;
    list-style: none;
    gap: 2rem;
    margin: 0;
    padding: 0;
  }

  #nav-menu li a {
    color: white;
    text-decoration: none;
    font-weight: 500;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    transition: background-color 0.3s ease;
  }

  #nav-menu li a:hover,
  #nav-menu li a.active {
    background-color: rgba(255, 255, 255, 0.2);
    border-bottom: 2px solid white;
  }

  .hamburger {
    display: none;
    flex-direction: column;
    background: none;
    border: none;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 24px;
  }

  .bar {
    width: 100%;
    height: 3px;
    background-color: white;
    margin: 3px 0;
    transition: 0.3s;
    border-radius: 2px;
  }

  /*RESPONSIVE*/
  /* Tablette */
  @media (max-width: 1024px) {
    .navbar {
      padding: 1rem;
    }
    
    #nav-menu {
      gap: 1.5rem;
    }
    
    #nav-menu li a {
      padding: 0.4rem 0.8rem;
      font-size: 0.9rem;
    }
  }

  /* Mobile */
  @media (max-width: 768px) {
    .navbar {
      padding: 0.8rem 1rem;
      justify-content: space-between;
    }
    
    /* Cache le menu par défaut */
    #nav-menu {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100vh;
      background-color: #d63384;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 2rem;
      z-index: 1000;
      margin: 0;
      padding: 2rem;
    }
    
    /* Affiche le menu quand actif */
    #nav-menu.active {
      display: flex;
      animation: slideIn 0.3s ease;
    }
    
    /* Animation d'apparition */
    @keyframes slideIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    #nav-menu li a {
      font-size: 1.2rem;
      padding: 1rem 2rem;
      display: block;
      text-align: center;
      width: 100%;
    }
    
    /* Style du hamburger */
    .hamburger {
      display: flex;
      z-index: 1001;
    }
    
    /* Transformation en croix */
    .hamburger.active .bar:nth-child(1) {
      transform: rotate(45deg) translate(5px, 5px);
    }
    
    .hamburger.active .bar:nth-child(2) {
      opacity: 0;
    }
    
    .hamburger.active .bar:nth-child(3) {
      transform: rotate(-45deg) translate(7px, -6px);
    }
  }

  /* Petit mobile */
  @media (max-width: 480px) {
    .navbar {
      padding: 0.6rem 0.8rem;
    }
    
    #nav-menu li a {
      font-size: 1.1rem;
      padding: 0.8rem 1.5rem;
    }
  }
  </style>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('#nav-menu');
    const navLinks = document.querySelectorAll('#nav-menu a');
    
    // Gestion du menu hamburger
    hamburger.addEventListener('click', function() {
      hamburger.classList.toggle('active');
      navMenu.classList.toggle('active');
      const isExpanded = hamburger.classList.contains('active');
      hamburger.setAttribute('aria-expanded', isExpanded);
    });
    
    // Gestion de l'activation des liens
    navLinks.forEach(link => {
      link.addEventListener('click', function(e) {
        // Retirer la classe active de tous les liens
        navLinks.forEach(l => l.classList.remove('active'));
        
        // Ajouter la classe active au lien cliqué
        this.classList.add('active');
        
        // Fermer le menu hamburger sur mobile
        if (window.innerWidth <= 768) {
          hamburger.classList.remove('active');
          navMenu.classList.remove('active');
          hamburger.setAttribute('aria-expanded', 'false');
        }
      });
    });
    
    // Activer le lien correspondant à la page actuelle
    function setActiveLink() {
      const currentPage = window.location.pathname.split('/').pop();
      navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage) {
          link.classList.add('active');
        }
      });
    }
    
    setActiveLink();
  });
  </script>
</header>