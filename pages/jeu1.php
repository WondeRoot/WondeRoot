<?php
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
  <title>Jeu 1</title>

  <link rel="stylesheet" href="../css/style.css">

  <link rel="icon" href="../src/icone.ico">
</head>

<body>
<?php require 'navbar.php'; ?>

  <!-- contenu de la page -->
  <main class="container">
  <h1 class="page-title">Jeu 1</h1>
  <p class="game-description">Mince alors! Mr Loyer a perdu son mot de passe pour accéder à la base de données contenant les notes! Heureusement
      il a laissé des indices dans l’IUT pour le retrouver en cas d’oubli. Il vous a chargés de les retrouver…
     <br> Déplacez-vous au sein de l’IUT et répondez aux différentes énigmes pour reconstituer le mot de passe!</p>

  <section class="game-area" aria-label="Zone interactive du jeu">
      <iframe
              id="inlineFrameplaniut"
              title="Jeu"
              allow="fullscreen"
              width="900"
              height="535"
              src="enigmes/cartejeu1.php"
              scrolling="no">

      </iframe>


      <p> <i>Note : Lorsque vous avez résolu une énigme, le bâtiment sur lequel vous aviez cliqué pour la résoudre n'est plus cliquable après résolution. </i></p>
  </section>
  </main>



  <footer class="site-footer">
      <p class="footer-left">Amira Essaadaoui, Romain Hoogstoel, Marwan Esnoussi, Nelly Blettery & Nicolas Boulard | INF2A SAE | 2026/2027</p>
      <a class="site-logo" href="accueil.php">
        <img src="../images/uvsq-logo.png" alt="Logo UVSQ">
      </a>
  </footer>
</body>
</html>
