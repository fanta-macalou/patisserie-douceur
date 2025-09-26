<?php 
session_start();
session_destroy();//deconnexion du livreur
header('Location: ../pages/login_livreur.php');//redirige vers la page de connexion
