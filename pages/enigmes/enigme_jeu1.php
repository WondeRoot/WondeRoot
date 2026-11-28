<?php
require  __DIR__ . '../../../db/db.php';
session_start();
if (!isset($_SESSION['login'])) {
    header('Location: connexion.php');
    exit;
}



$enigmes = [
1 => ['titre' => 'BA1 - GARROS', 'question' => 'Le professeur se souvient que ce chiffre est le reste de la division euclidienne de 
47 par 6. Quel est-il ?', 'reponse' => ['5'], 'indice' => ''],
2 => ['titre' => 'BA2 - BOUCHER', 'question' => 'Résoudre l"équation : 3x - 7 = 14.', 'reponse' =>['7'], 'indice' => ''],
3 => ['titre' => 'BA3 - BASTIE', 'question' => 'Résoudre X² - 5x + 6 = 0. Quelle est la plus grande des deux solutions ? ',
    'reponse' =>['3'], 'indice' => ''],
4 => ['titre' => 'BA4 - ST EXUPERY', 'question' => 'Convertir le nombre binaire 1011 en décimal.', 'reponse' =>['11'],
    'indice' => ''],
5 => ['titre' => 'BA5 - MERMOZ', 'question' => 'Compléter cette suite logique : 2, 6, 12, 20, 30, ... ', 'reponse' => ['42'],
    'indice' => ''],
6 => ['titre' => 'BA6 - BLERIOT', 'question' => 'L"amphithéâtre Blériot est circulaire. Si son aire vaut 25πm², quel est 
son diamètre en mètres ?', 'reponse' =>['10'], 'indice' => 'Formule de l"aire = π * r² et Formule du diamètre = 2 * r)'],
7 => ['titre' => 'BA7 - Ancienne loge gardien', 'question' => 'Un code PIN a 2 chiffres différents choisis parmi {1, 2, 3, 4}. Combien y a-t-il 
de combinaisons possibles ? ', 'reponse' =>['12'], 'indice' => ''],
8 => ['titre' => 'BA8 - Modulaires', 'question' => 'Une sauvegarde de base de données prend 15 minutes sur 1 serveur. Combien de 
minutes prennent 4 sauvegardes lancées en même temps sur 4 serveurs identiques ? ', 'reponse' => ['15'], 'indice' => '']
];

$id_enigme = (int) ($_GET['id'] ?? 0);
$enigme =  $enigmes[$id_enigme] ?? null;
if (!$enigme){
    echo "<p> Veuillez sélectionner un bâtiment sur le plan. </p>";
    exit();
}

$message = '';
$estValide = false;
$strTempsDebut="";

// if status==1 on le redirige vers cartejeu
// On set le temps que si y'en a pas déjà 1
$strTempsDebut = ajouterTempDebutEnigme($_SESSION['id'], $id_enigme, date("Y-m-d H:i:s") );
//$strTempsDebut = ajouterTempDebutEnigme($_SESSION['id'], $id_enigme, "2002-01-01 00:00:00");


if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $reponseUser = trim($_POST['reponse'] ?? '');
    if (in_array($reponseUser, $enigme['reponse'])){
        $message = "Bravo ! Vous avez trouvé le code de ce bâtiment : ". $reponseUser;
        $estValide = true;
        ajouterStatusEnigme((int) ($_SESSION['id']), $id_enigme, 1);
        ajouterTempFinEnigme($_SESSION['id'], $id_enigme, date("Y-m-d H:i:s"));
    }
    else{
        $message = "Mauvaise réponse... Essayez encore ! ";
        ajouterStatusEnigme((int) ($_SESSION['id']), $id_enigme, 0);
    }
}



?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="icon" href="../../images/icone.ico">
</head>
<body class="page-enigme">
<div id="enigme">
    data-tempsDebut = "<?= htmlspecialchars($strTempsDebut); ?>"
</div>
<h2> Vous êtes au bâtiment <?= htmlspecialchars($enigme['titre'])?></h2>
<p><?= htmlspecialchars($enigme['question'])?></p>
<?php if (!empty($enigme['indice'])){
    echo "<details>";
     echo "<summary>Besoin d'un indice ?</summary>";
     echo "<p>" . htmlspecialchars($enigme['indice']) . "</p>";
     echo "</details>";
}
?>
<p> Temps restant : <span id="chrono"> 30 </span> secondes </p>
<form method="POST">
    <input class="form-input" type="text" id="champ-reponse" name="reponse" placeholder="Votre réponse" required>
    <button class="btn-submit" type="submit" id="btn-valider">Valider</button>
</form>
<p id="message-temps"> </p>
<?php if (!empty($message)){
    $classeMessage = $estValide ? 'message-succes' : 'message-erreur';
    echo '<p class ="' . $classeMessage . '">' . htmlspecialchars($message).'</p>';
    if (!$estValide){
        echo '<a class="btn-retry" href = "enigme_jeu1.php?id=' . $id_enigme . '" id="btn-retry">Réessayer</a>';
    }
    else {
        echo '<a class="btn-valide" href ="cartejeu1.php">Retour</a>';
    }
}?>


<script src="timer.js"></script>
</body>
</html>

