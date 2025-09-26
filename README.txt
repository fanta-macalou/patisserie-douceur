Pâtisserie Douceur - Application web de gestion des commandes et livraisons

Auteur : Fanta Macalou
Stage : Solutions2IS - 24/07/2025-24/09/2025


1. Objectif du projet
Le projet a pour objectif de faciliter la gestion des commandes et produits d'une pâtisserie.
Les clients peuvent consulter le menu, passer une commande en ligne, et recevoir une confirmation (simulation SMS).

2. Fonctionnalités principales
- Page d'accueil et présentation de la pâtisserie
- Menu interactif avec différentes catégories de produits
- Panier et formulaire de commande
- Interface d'administration pour gérer et suivre les commandes
- Interface livruer pour consulter toutes les commandes qui leur ont été assignées
- Simulation d'envoi de SMS lors de la validation d'une commande

3. Structure du projet
- assets/ : images et fichiers CSS
- includes/ : header.php et footer.php
- lib/ : librairie Twilio
- pages/ : toutes les pages visibles par l’utilisateur et l’admin
- config/ : fonctions SMS, hash, génération de hash
- tests/ : fichiers de test pour SMS et urgences
- readme.txt : ce fichier

4. Installation et utilisation
- Placer le dossier 'patisserie_douceur' dans votre serveur local (ex : Laragon, XAMPP)
- Ouvrir le fichier pages/index.php via le navigateur
- Pour les SMS : actuellement en mode simulation, les vrais SMS nécessitent l'API Twilio avec identifiants valides

5. Remarques
- Tous les chemins ont été mis à jour selon la structure actuelle
- La base de données MySQL doit contenir les tables 'produits' et 'commandes'
- Le projet est fonctionnel et prêt à être testé
