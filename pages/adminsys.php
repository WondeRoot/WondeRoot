<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: connexion.php');
    exit;
}

if ($_SESSION['role'] != 'adminsys'){
    header('Location: accueil.php');
    exit;
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Système</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" href="../src/icone.ico">
</head>
<body>

<?php require 'navbar.php'; ?>

<main class="container">
    <h1>Espace administrateur Système</h1>
    <p>Bienvenue <?= htmlspecialchars($_SESSION['login'])?></p>
</main>

<?php
include("footer.html");
?>