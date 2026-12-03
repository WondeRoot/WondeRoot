<?php
session_start();
require  __DIR__ . '/../db/db.php';
require_once 'captcha.php';

// page 5 du site correspondant au formulaire utile à la connexion pour pouvoir jouer aux jeux

$login = '';
$message = '';


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = $_POST['login'];
    $password = $_POST['password'];

    if (isset($_POST['captcha'], $_SESSION['captcha']) && trim($_POST['captcha']) === $_SESSION['captcha']) {

    if ($login === '' || $password === '') {
        $message = 'Veuillez remplir tous les champs';
        genererCaptcha();
    } else {
        $user = findUser($login);

        if ($user && $user['password'] === md5($password)) {
            unset($_SESSION['captcha']);
            $_SESSION['id'] = $user['id'];
            $_SESSION['login'] = $login;
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: ' . getRole($user['role']));
            exit;
        } else {
            $message = 'Identifiant ou mot de passe incorrect';
            genererCaptcha();
        }
    }

} else {
    $message = 'Le code captcha est incorrect';
    genererCaptcha();
    }
}

if (!isset($_SESSION['captcha'])) {
    genererCaptcha();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion - WondeRoot</title>
  <link href="../css/style.css" rel="stylesheet">
  <link rel="icon" href="../src/icone.ico">
</head>

<body>
<?php require 'navbar.php'; ?>

  <main class="container">
  <form method="POST">
      <?php if (!empty($message)): ?>
        <p class="message-erreur"><?= htmlspecialchars($message)?></p>
      <?php endif; ?>
    <h1>Connexion</h1>
    <label for="iden">Adresse e-mail</label>
    <input type="text" id="iden" class="form-input" name="login" placeholder="prenom.nom@exemple.fr" required>
    <label for="mdp">Mot de passe</label>
    <input type="password" id="mdp" class="form-input" name="password" placeholder="Votre mot de passe">
    <label for="captcha">Recopiez le code : <strong><?= htmlspecialchars($_SESSION['captcha']) ?></strong></label>
    <input type="text" id="captcha" class="form-input" name="captcha" placeholder="Entrez les 6 caractères" required>
    <input type="submit" class="btn-submit" value="Valider">
    <p>Pas encore de compte ? <a href="register.php">S'inscrire</a></p>
  </form>
</main>


<?php
include("footer.html");
?>