<?php

/*
 * Fichier de configuration pour la connexion à la base de données
 * et les fonctions d'accès aux données
 * */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);



/*
 * Fonction de connexion à la base de données
 *
 * @return $connexion : objet mysqli représentant la connexion à la base de données
 */
function connect(): mysqli
{
    $connexion = mysqli_connect("localhost", "root", "rootroot", "wonderroot");
    /*param à changer en fonction de la configuration */
    mysqli_set_charset($connexion, "utf8");
    return $connexion;
}



/*
 * Fonction pour trouver un utilisateur dans la base de données
 *
 * @param string $login : le login de l'utilisateur à trouver
 *
 * @return array|null : un tableau associatif contenant les informations de l'utilisateur si trouvé, sinon null
 * */
function findUser(string $login){
    $connexion = connect();
    $sql = 'SELECT id,login, username, password, role FROM users WHERE login = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "s", $login);
    mysqli_stmt_execute($req);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($req));
}

/*
 *
 * Fonction pour ajouter un utilisateur dans la base de données
 *
 * @param string $login : le login de l'utilisateur à ajouter
 * @param string $username : le nom d'utilisateur de l'utilisateur à ajouter
 * @param string $password : le mot de passe de l'utilisateur à ajouter
 * @param string $role : le rôle de l'utilisateur à ajouter
 *
 * @return ok : bool : true si l'utilisateur a été ajouté avec succès, sinon false
 * */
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


/*
 * Fonction pour obtenir le rôle d'un utilisateur
 *
 * @param string $role : le rôle de l'utilisateur
 *
 * @return string : le nom de la page correspondant au rôle de l'utilisateur
 * */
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

/*
 * Fonction pour obtenir l'id d'un utilisateur à partir de son login
 *
 * @param string $login : le login de l'utilisateur
 *
 * @return $result['id'] : l'id de l'utilisateur
 * */
function getId(string $login){
    $connexion = connect();
    $sql = 'SELECT id FROM users WHERE login = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "s", $login);
    mysqli_stmt_execute($req);
    $result = mysqli_fetch_assoc(mysqli_stmt_get_result($req));
    return $result['id'];
}


/*
 * Fonction pour ajouter ou mettre à jour le statut d'une énigme pour un utilisateur
 *
 * @param int $user_id : l'id de l'utilisateur
 * @param int $enigme_id : l'id de l'énigme
 * @param int $status : le statut de l'énigme
 *
 * @return void
 * */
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


/*
 * Fonction pour ajouter ou mettre à jour le temps de début d'une énigme pour un utilisateur
 *
 * @param int $user_id : l'id de l'utilisateur
 * @param int $enigme_id : l'id de l'énigme
 * @param string $tempsdebut : le temps de début de l'énigme
 *
 * @return string : le temps de début de l'énigme
 * */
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


/*
 * Fonction pour ajouter ou mettre à jour le temps de fin d'une énigme pour un utilisateur
 *
 * @param int $user_id : l'id de l'utilisateur
 * @param int $enigme_id : l'id de l'énigme
 * @param string $tempsfin : le temps de fin de l'énigme
 *
 * @return void
 * */
function ajouterTempFinEnigme(int $user_id, int $enigme_id, string $tempsfin): void{
    $connexion = connect();
    $sql = 'UPDATE enigmes_avancement SET tempsfin = ? WHERE user_id = ? AND enigme_id = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "sii", $tempsfin, $user_id, $enigme_id);
    mysqli_stmt_execute($req);
}

/*
 * Fonction pour obtenir le statut des énigmes pour un utilisateur
 *
 * @param int $user_id : l'id de l'utilisateur
 *
 * @return array : un tableau associatif contenant l'id de l'énigme et son statut pour l'utilisateur
 * */
function getEnigmeStatus(int $user_id){
    $connexion = connect();
    $sql = 'SELECT enigme_id, status FROM enigmes_avancement WHERE user_id = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "i", $user_id);
    mysqli_stmt_execute($req);
    return mysqli_fetch_all(mysqli_stmt_get_result($req), MYSQLI_ASSOC);
}


/*
 * Fonction pour réinitialiser le statut des énigmes pour un utilisateur
 *
 * @param int $user_id : l'id de l'utilisateur
 *
 * @return void
 * */
function reinitialiserEnigme(int $user_id){
    $connexion = connect();
    $status = 0;
    $sql = 'UPDATE enigmes_avancement SET status = ?, tempsdebut=NULL, tempsfin=NULL WHERE user_id = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "ii", $status, $user_id);
    mysqli_stmt_execute($req);
    mysqli_stmt_close($req);
}


/*
 * Fonction pour calculer le temps total passé par un utilisateur sur les énigmes résolues
 *
 * @param int $user_id : l'id de l'utilisateur
 *
 * @return int : le temps total en secondes
 * */
function calculerTempsGlobal(int $user_id){
    $connexion = connect();
    $sql = 'SELECT SUM(TIMESTAMPDIFF(SECOND, tempsdebut, tempsfin)) AS tempstotal FROM `enigmes_avancement` WHERE status=1 and user_id = ?';
    $req = mysqli_prepare($connexion, $sql);
    mysqli_stmt_bind_param($req, "i", $user_id);
    mysqli_stmt_execute($req);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($req))['tempstotal'];
}