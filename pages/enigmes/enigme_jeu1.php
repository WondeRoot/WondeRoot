<?php
require  __DIR__ . '../../../db/db.php';
session_start();
if (!isset($_SESSION['login'])) {
    header('Location: connexion.php');
    exit;
}

$enigmes = [
1 => ["titre" => "BA1 - GARROS", "question" => "Le professeur se souvient que ce chiffre est le reste de la division euclidienne de 
47 par 6. Quel est-il ?", "reponse" => ["5"], "indice" => '', "code"=> "n"],
2 => ["titre" => "BA2 - BOUCHER", "question" => "Résoudre l'équation : 3x - 7 = 14.", "reponse" =>["7"], "indice" => '', "code" => "e"],
3 => ["titre" => "BA3 - BASTIE", "question" => "Résoudre X² - 5x + 6 = 0. Quelle est la plus grande des deux solutions ? ",
        "reponse" =>["3"], "indice" => '', "code" => "t"],
4 => ["titre" => "BA4 - ST EXUPERY", "question" => "Calculer la valeur de l'intégrale définie de f(x) = 3x² sur l'intervalle [1, 3].", "reponse" =>["26"],
   "indice" => "Une primitive de 3x² est x³.", "code" => "e"],
5 => ["titre" => "BA5 - MERMOZ", "question" => "Compléter cette suite logique : 2, 6, 12, 20, 30, ... ", "reponse" => ["42"],
    "indice" => '', "code" => "@"],
6 => ["titre" => "BA6 - BLERIOT", "question" => "L'amphithéâtre Blériot est circulaire. Si son aire vaut 25πm², quel est 
son diamètre en mètres ?", "reponse" =>["10"], "indice" => "Formule de l'aire = π * r² et Formule du diamètre = 2 * r ", "code" => "i"],
7 => ["titre" => "BA7 - Ancienne loge gardien", "question" => "Un code PIN a 2 chiffres différents choisis parmi {1, 2, 3, 4}. Combien y a-t-il 
de combinaisons possibles ? ", "reponse" =>["12"], "indice" => '', "code" => "u"],
8 => ["titre" => "BA8 - Modulaires", "question" => "Quel est le reste de la division euclidienne de 2¹⁰ par 13 (autrement dit, 2¹⁰ mod 13) ?",
        "reponse" => ["10"], "indice" => '', "code" => "t"]
];

$id_enigme = (int) ($_GET['id'] ?? 0);
$enigme =  $enigmes[$id_enigme] ?? null;
if (!$enigme){
    echo "<p> Veuillez sélectionner un bâtiment sur le plan. </p>";
    exit();
}

$message = '';
$estValide = false;
$strTempsDebut='';

// Si on clique sur "réessayer", on remet tempsdebut à zéro en bdd pour cette énigme
if (isset($_GET['retry'])) {
    $connexion = connect();
    $sql = 'SELECT nb_try FROM enigmes_avancement WHERE user_id = ? AND enigme_id = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "ii", $_SESSION['id'], $id_enigme);
    mysqli_stmt_execute($req);
    $nmbrEssai = mysqli_fetch_assoc(mysqli_stmt_get_result($req));
    mysqli_stmt_close($req);
    $nbTry=$nmbrEssai['nb_try'] +1;
    $connexion = connect();
    $sql = 'UPDATE enigmes_avancement SET nb_try =? , tempsdebut = NULL, tempsfin = NULL  WHERE user_id = ? AND enigme_id = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "iii", $nbTry ,$_SESSION['id'], $id_enigme);
    mysqli_stmt_execute($req);
    header("Location: enigme_jeu1.php?id=" . $id_enigme);
    exit;
}

// if status==1 on le redirige vers cartejeu
// On set le temps que si y'en a pas déjà 1
$strTempsDebut = ajouterTempDebutEnigme($_SESSION['id'], $id_enigme, date("Y-m-d H:i:s") );
//$strTempsDebut = ajouterTempDebutEnigme($_SESSION['id'], $id_enigme, "2002-01-01 00:00:00");

$tempsRestant = 0;
if ($strTempsDebut != '') {
    $tempsDebut = strtotime($strTempsDebut);
    $tempsFin = $tempsDebut + 30;
    // Différence entre la fin prévue et l'heure actuelle :
    $tempsRestant = max(0,$tempsFin - time());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    if ($tempsRestant <= 0) {
        $message = "Temps écoulé ! Les 30 secondes sont dépassées.";
        $estValide = false;
    } else {
        $reponseUser = trim($_POST['reponse'] ?? '');
        if (in_array($reponseUser, $enigme['reponse'])){
            $message = "Bravo ! Vous avez trouvé le code de ce bâtiment : ". $enigme['code'];
            $estValide = true;
            ajouterStatusEnigme((int) ($_SESSION['id']), $id_enigme, 1);
            ajouterTempFinEnigme($_SESSION['id'], $id_enigme, date("Y-m-d H:i:s"));
        }
        else{
            $message = "Mauvaise réponse... Essayez encore ! ";
            ajouterStatusEnigme((int) ($_SESSION['id']), $id_enigme, 0);
        }
    }
}

$tempsExpire = ($tempsRestant <= 0) && !$estValide;
?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="icon" href="../../images/icone.ico">
</head>
<body class="page-enigme">


<h2> Vous êtes au bâtiment <?= htmlspecialchars($enigme['titre'])?></h2>
<p><?= htmlspecialchars($enigme['question'])?></p>
<?php if (!empty($enigme['indice'])){
    echo "<details>";
     echo "<summary>Besoin d'un indice ?</summary>";
     echo "<p>" . htmlspecialchars($enigme['indice']) . "</p>";
     echo "</details>";
}
?>
<p>Temps restant : <span id="secondes" data-valide="<?= $estValide? '1': '0' ?>" data-id="<?= $id_enigme ?>"><?= $tempsRestant ?></span> secondes</p>

<form method="POST">
    <input class="form-input" type="text" id="champ-reponse" name="reponse" placeholder="Votre réponse" <?= $tempsExpire ? 'disabled' : 'required' ?>>
    <button class="btn-submit" type="submit" id="btn-valider" <?= $tempsExpire ? 'disabled' : '' ?>>Valider</button>
</form>

<p id="message-temps"> </p>
<div id="zone-retry">
    <?php if (!$estValide && $tempsExpire): ?>
        <a class="btn-retry" href="enigme_jeu1.php?id=<?= $id_enigme ?>&retry=1" id="btn-retry">Réessayer</a>
    <?php endif; ?>
</div>

<?php if (!empty($message)){
    $classeMessage = $estValide ? 'message-succes' : 'message-erreur';
    echo '<p class ="' . $classeMessage . '">' . htmlspecialchars($message).'</p>';
    if ($estValide){
        echo '<a class="btn-valide" href ="cartejeu1.php">Retour</a>';
    }
}?>

<script>
    const enigmeReussie = <?= !empty($estValide) ? 'true' : 'false' ?>;
</script>
<script src="timer.js"></script>

<?php if (empty($estValide)): ?>
    <a href="cartejeu1.php" class="btn-retour">Retour à la carte</a>
<?php endif;
?>
</body>
</html>