<?php
require  __DIR__ . '/../../db/db.php';

session_start();
if (!isset($_SESSION['login'])) {
    header('Location: ../connexion.php');
    exit;
}
//pour pas pouvoir arriver sur la page sans avoir résoud à toutes les énigmes
$enigmes_resolue=0;
$enigmes_status = getEnigmeStatus($_SESSION['id']);
foreach ($enigmes_status as $status) {
    if ($status["status"] == 1) {
        $enigmes_resolue++;
    }
};
if ($enigmes_resolue!=8) {
    header('Location: cartejeu1.php');
    exit;
}


$motdepasse = 'note@iut';
$estValide = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $reponseUser = trim($_POST['reponse'] ?? '');
    if ($reponseUser ==$motdepasse){
        $temps = calculerTempsGlobal($_SESSION['id']);
        $message = "Bravo ! Vous avez retrouvé le mot de passe en ".$temps. " secondes !";
        reinitialiserEnigme($_SESSION['id']);
        $estValide=true;
    }
    else{
        $message = "Vous n'avez pas le bon mot de passe !";
    }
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
<p class="game-description">Indices des énigmes : o - @ - t - n - t - i - e - u</p>
<form method="POST">
    <input class="form-input" type="text" name="reponse" placeholder="Mot de passe de Mr Loyer reconstitué" required>
    <button class="btn-submit" type="submit">Valider</button>
</form>

<?php
if (!empty($message)) {
    $classeMessage = $estValide ? 'message-succes' : 'message-erreur';
    echo '<p class ="' . $classeMessage . '">' . htmlspecialchars($message) . '</p>';
    if (!$estValide) {
        echo '<a class="btn-retry" href = "cartejeu1.php" id="btn-retry">Recommencer</a>';
        reinitialiserEnigme($_SESSION['id']);
    } else {
        echo '<a class="btn-valide" href ="cartejeu1.php">Retour</a>';
    }
} ?>

</body>
</html>