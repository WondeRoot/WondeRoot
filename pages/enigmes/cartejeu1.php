<?php
require  __DIR__ . '../../../db/db.php';

session_start();
if (!isset($_SESSION['login'])) {
    header('Location: connexion.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body style="margin:0;">

<?php
/* Table de données pour les énigmes avec leur statut pour
pouvoir les mettre à jour et les exploiter */
$enigmes = [
    1 =>[ "enigme" => "BA1 - GARROS", "title" => "BA1 - GARROS", "url" => "enigme_jeu1.php?id=1", "coords" =>"304,42,348,210", "shape" =>"rect", "status"=> false],
    2 =>[ "enigme" => "BA2 - BOUCHER" , "title" => "BA2 - BOUCHER", "url" => "enigme_jeu1.php?id=2", "coords" =>"290,212,430,350", "shape" =>"rect", "status"=> false],
    3 => ["enigme" => "BA3 - BASTIE" , "title" => "BA3 - BASTIE", "url" => "enigme_jeu1.php?id=3", "coords" =>"432,40,825,250", "shape" =>"rect", "status"=> false],
    4=> ["enigme" => "BA4 - ST EXUPERY" , "title" => "BA4 - ST EXUPERY", "url" => "enigme_jeu1.php?id=4", "coords" =>"120,350,280,445", "shape" =>"rect", "status"=> false],
    5 => ["enigme" => "BA5 - MERMOZ" , "title" => "BA5 - MERMOZ", "url" => "enigme_jeu1.php?id=5", "coords" =>"560,305,770,400", "shape" =>"rect", "status"=> false],
    6 => ["enigme" => "BA6 - BLERIOT" , "title" => "BA6 - BLERIOT", "url" => "enigme_jeu1.php?id=6", "coords" =>"495,410,65", "shape" =>"circle", "status"=> false],
    7 => ["enigme" => "BA7 - ANCINNE LOGE GARDIEN" , "title" => "BA7 - ANCINNE LOGE GARDIEN", "url" => "enigme_jeu1.php?id=7", "coords" =>"670,500,750,510", "shape" =>"rect", "status"=> false],
    8 => ["enigme" => "BA8 - MODULAIRES" , "title" => "BA8 - MODULAIRES", "url" => "enigme_jeu1.php?id=8", "coords" =>"290,440,410,510", "shape" =>"rect", "status"=> false],
];

$enigmes_status = getEnigmeStatus($_SESSION['id']);
$enigmes_resolue=0;

/*
Vérification énigme accomplie ou non
 */
foreach ($enigmes_status as $status) {
    $enigmes[$status["enigme_id"]]["status"] = ($status["status"] == 1);
    if ($status["status"] == 1) {
        $enigmes_resolue++;
    }
};

/* Redirection lorsque 8/8 énigmes résolues */
if ($enigmes_resolue==8) {
    reinitialiserStatus($_SESSION['id']);
    header('Location : connexionbasedonnee.php');
    exit;
}

?>


<map name="image-map">
    <?php
    foreach($enigmes as $enigme) {
        if ($enigme["status"] == 1) {
            // rien à faire echo "<div> Nothing to do</div>";
        }  else { // Mise en place de l'area
            echo ' <area target="" alt="' . htmlspecialchars($enigme['enigme']) . '" title="' . htmlspecialchars($enigme['title']) . '"';
            echo 'href="' . htmlspecialchars($enigme['url']) . '" coords="' . htmlspecialchars($enigme['coords']) . '" shape="' . htmlspecialchars($enigme['shape']) . '" />';
        }
    };
    ?>


</map>
<img usemap="#image-map" src="../../images/jeu1.png" alt="Carte iut"  height="527" width="897">


</body>
</html>