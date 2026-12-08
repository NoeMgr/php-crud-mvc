<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["nom_pers"])) {
        $mode = "ajout";
    } else {
        $mode = "initial";
    }

    if ($mode == "ajout") {
        $sql_insert_pers = "INSERT INTO personne (nom_pers, prenom_pers)
                            VALUES (:nom_pers, :prenom_pers);";

        $insert = $connexion->prepare($sql_insert_pers);
        $insert->bindParam(":nom_pers", $_POST["nom_pers"]);
        $insert->bindParam(":prenom_pers", $_POST["prenom_pers"]);
        $insert->execute();
    }
} else {
    $mode = "interdit";
}
