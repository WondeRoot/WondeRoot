<?php
require  __DIR__ . '/../../db/db.php';

session_start();
if (!isset($_SESSION['login'])) {
    header('Location: connexion.php');
    exit;
}

?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../../css/style.css">

</head>

<body>
<h1>Connexion base données de Mr Loyer</h1>

</body>
</html>