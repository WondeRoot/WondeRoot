<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function connect(): mysqli
{
    $connexion = mysqli_connect("localhost", "root", "rootroot", "wonderroot");
    /*param à changer en fonction de la configuration */
    mysqli_set_charset($connexion, "utf8");
    return $connexion;
}

function findUser(string $login){
    $connexion = connect();
    $sql = 'SELECT id,login, username, password, role FROM users WHERE login = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "s", $login);
    mysqli_stmt_execute($req);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($req));
}

function addUser(string $login, string $username, string $password, string $role): bool{
    $connexion = connect();
    $sql = 'INSERT INTO users (login, username, password, role) VALUES (?, ?, ?, ?)';
    $req = mysqli_prepare($connexion, $sql);
    $hash = md5($password);
    mysqli_stmt_bind_param($req, "ssss", $login, $username, $hash, $role);
    mysqli_stmt_execute($req);
    $ok = mysqli_stmt_affected_rows($req) == 1;
    mysqli_stmt_close($req);
    return $ok;
}

function getRole(string $role): string {

    switch ($role) {
        case 'adminweb':
            return 'adminweb.php';
        case 'adminsys':
            return 'adminsys.php';
        default:
            return 'profil.php';
    }
}

function getId(string $login){
    $connexion = connect();
    $sql = 'SELECT id FROM users WHERE login = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "s", $login);
    mysqli_stmt_execute($req);
    $result = mysqli_fetch_assoc(mysqli_stmt_get_result($req));
    return $result['id'];
}
function ajouterStatusEnigme(int $user_id, int $enigme_id, int $status): void
{
    $connexion = connect();
    $sql = 'SELECT nb_try FROM enigmes_avancement WHERE user_id = ? AND enigme_id = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "ii", $user_id, $enigme_id, );
    mysqli_stmt_execute($req);
    $nbr_try = mysqli_fetch_assoc(mysqli_stmt_get_result($req));
    mysqli_stmt_close($req);
    if (!$nbr_try){
        // si pas déjà essayé on insert dans la base de donnée
        $try = 1;
        $sql = 'INSERT INTO enigmes_avancement (user_id, enigme_id, status, nb_try) VALUES (?, ?, ?, ?)';
        $req = mysqli_prepare($connexion, $sql);
        mysqli_stmt_bind_param($req, "iiii", $user_id, $enigme_id, $status, $try);
        mysqli_stmt_execute($req);
        mysqli_stmt_close($req);

    }
    else {
        // si elle existe déja on augmente le nombre d'essai de 1
        $try = $nbr_try['nb_try']+1;
        $sql = 'UPDATE enigmes_avancement SET nb_try =?,status = ? WHERE user_id = ? AND enigme_id = ?';
        $req = mysqli_prepare($connexion, $sql);
        mysqli_stmt_bind_param($req, "iiii", $try,$status, $user_id, $enigme_id);
        mysqli_stmt_execute($req);
        mysqli_stmt_close($req);
    }
}

function ajouterTempDebutEnigme(int $user_id, int $enigme_id, string $tempsdebut): string
{
    $connexion = connect();
    $sql = 'SELECT tempsdebut FROM enigmes_avancement WHERE user_id = ? AND enigme_id = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "ii", $user_id, $enigme_id, );
    mysqli_stmt_execute($req);
    $timedebut = mysqli_fetch_assoc(mysqli_stmt_get_result($req));
    mysqli_stmt_close($req);
    if (!$timedebut){
        // si pas déjà essayé on insert dans la base de donnée
        $try = 0;
        $status=0;
        $sql = 'INSERT INTO enigmes_avancement (user_id, enigme_id, status, nb_try,tempsdebut) VALUES (?, ?, ?, ?,?)';
        $req = mysqli_prepare($connexion, $sql);
        mysqli_stmt_bind_param($req, "iiiis", $user_id, $enigme_id, $status, $try,$tempsdebut);
        mysqli_stmt_execute($req);
        mysqli_stmt_close($req);
        return $tempsdebut;
    }
    else if ($timedebut['tempsdebut']==NULL){
        $sql = 'UPDATE enigmes_avancement SET tempsdebut = ? WHERE user_id = ? AND enigme_id = ?';
        $req = mysqli_prepare($connexion, $sql);
        mysqli_stmt_bind_param($req, "sii", $tempsdebut, $user_id, $enigme_id);
        mysqli_stmt_execute($req);
        mysqli_stmt_close($req);
        return $tempsdebut;
    }
    else {
        // si elle existe déja on renvoi le tempsDebut
        return $timedebut['tempsdebut'];
    }
}

function ajouterTempFinEnigme(int $user_id, int $enigme_id, string $tempsfin): void{
    $connexion = connect();
    $sql = 'UPDATE enigmes_avancement SET tempsfin = ? WHERE user_id = ? AND enigme_id = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "sii", $tempsfin, $user_id, $enigme_id);
    mysqli_stmt_execute($req);
}


function getEnigmeStatus(int $user_id){
    $connexion = connect();
    $sql = 'SELECT enigme_id, status FROM enigmes_avancement WHERE user_id = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "i", $user_id);
    mysqli_stmt_execute($req);
    return mysqli_fetch_all(mysqli_stmt_get_result($req), MYSQLI_ASSOC);
}

function reinitialiserEnigme(int $user_id){
    $connexion = connect();
    $status = 0;
    $sql = 'UPDATE enigmes_avancement SET status = ?, tempsdebut=NULL, tempsfin=NULL WHERE user_id = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "ii", $status, $user_id);
    mysqli_stmt_execute($req);
    mysqli_stmt_close($req);
}

function calculerTempsGlobal(int $user_id){
    $connexion = connect();
    $sql = 'SELECT SUM(TIMESTAMPDIFF(SECOND, tempsdebut, tempsfin)) AS tempstotal FROM `enigmes_avancement` WHERE status=1 and user_id = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "i", $user_id);
    mysqli_stmt_execute($req);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($req))['tempstotal'];
}