<?php

function genererCaptcha(){


    $minuscules = range('a', 'z');
    $majuscules = range('A', 'Z');
    $lettres = array_merge($minuscules, $majuscules);
    $chiffres = range(0, 9, 1);

    $caracteres = [];

    for ($i = 0; $i < 3; $i++) {
        $rdm_idx = random_int(0, count($lettres) - 1);
        $caracteres[] = $lettres[$rdm_idx];
    }
    for ($i = 0; $i < 3; $i++) {
        $rdm_idx = random_int(0, count($chiffres) - 1);
        $caracteres[] = $chiffres[$rdm_idx];
    }

    shuffle($caracteres);
    $captcha = implode('', $caracteres);

    $_SESSION['captcha'] = $captcha;

    return $captcha;
}

?>