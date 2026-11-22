<?php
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
  <link rel="stylesheet" href="../css/style.css">
</head>
<body style="margin:0;">

<map name="image-map">
  <area target="" alt="BA1 - CARROS" title="BA1 - CARROS" href="enigmes/enigme_jeu1.php?id=1" coords="304,42,348,210" shape="rect">
  <area target="" alt="BA2 - BOUCHER" title="BA2 - BOUCHER" href="enigmes/enigme_jeu1.php?id=2" coords="290,212,430,350" shape="rect">
  <area target="" alt="BA3 - BASTIE" title="BA3 - BASTIE" href="enigmes/enigme_jeu1.php?id=3" coords="432,40,825,250" shape="rect">
  <area target="" alt="BA4 - ST EXUPERY" title="BA4 - ST EXUPERY" href="enigmes/enigme_jeu1.php?id=4" coords="120,350,280,445" shape="rect">
  <area target="" alt="BA5 - MERMOZ" title="BA5 - MERMOZ" href="enigmes/enigme_jeu1.php?id=5" coords="560,305,770,400" shape="rect">
  <area target="" alt="BA6 - BLERIOT" title="BA6 - BLERIOT" href="enigmes/enigme_jeu1.php?id=6" coords="495,410,65" shape="circle">
  <area target="" alt="BA7 - ANCINNE LOGE GARDIEN" title="BA7 - ANCINNE LOGE GARDIEN" href="enigmes/enigme_jeu1.php?id=7" coords="670,500,750,510" shape="rect">
  <area target="" alt="BA8 - MODULAIRES" title="BA8 - MODULAIRES" href="enigmes/enigme_jeu1.php?id=8" coords="290,440,410,510" shape="rect">
</map>
<img usemap="#image-map" src="../images/jeu1.png" alt="Carte iut"  height="527" width="897">

</body>
</html>