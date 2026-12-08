<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Récupération sécurisée de l'identifiant de la personne à modifier
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
} else {
    $id = 0;
}

// 3. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["nom_pers"])) {
        $mode = "modif";
    } else {
        $mode = "initial";
    }

    if ($mode == "modif" && $id > 0) {
        $sql_update_pers = "UPDATE personne
                            SET nom_pers = :nom_pers,
                                prenom_pers = :prenom_pers
                            WHERE id_pers = :id;";

        $update = $connexion->prepare($sql_update_pers);
        $update->bindParam(":nom_pers", $_POST["nom_pers"]);
        $update->bindParam(":prenom_pers", $_POST["prenom_pers"]);
        $update->bindParam(":id", $id, PDO::PARAM_INT);
        $update->execute();
    }

    $sql_pers = "SELECT * FROM personne WHERE id_pers = :id;";
    $req_pers = $connexion->prepare($sql_pers);
    $req_pers->bindParam(":id", $id, PDO::PARAM_INT);
    $req_pers->execute();
    $person = $req_pers->fetch();
} else {
    $mode = "interdit";
    $person = false;
}
