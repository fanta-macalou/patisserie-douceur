<?php
// Définition d'un mot de passe en clair (exemple pour démonstration)
$mot_de_passe_en_clair = '123456'; 

// Hashage du mot de passe avec l'algorithme par défaut (actuellement bcrypt)
// password_hash() génère un hash sécurisé avec un salt aléatoire
$hash = password_hash($mot_de_passe_en_clair, PASSWORD_DEFAULT);

// Affichage du mot de passe en clair (uniquement pour la démo)
echo "Mot de passe en clair : " . $mot_de_passe_en_clair . "<br>";
  
// Affichage du hash généré (à copier-coller dans la base de données)
echo "Hash à copier : " . $hash;
?> 