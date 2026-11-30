<?php

/*
 * Fichier de déconnexion de l'utilisateur
 * Détruit la session et redirige vers la page d'accueil
 * */

session_start();
session_destroy();
header('Location: ../pages/accueil.php');
exit;