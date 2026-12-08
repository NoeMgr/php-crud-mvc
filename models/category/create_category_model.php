<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["nom_categ"])) {
        $mode = "ajout";
    } else {
        $mode = "initial";
    }

    if ($mode == "ajout") {
        $sql_insert_categ = "INSERT INTO categorie (nom_categ) VALUES (:nom_categ);";

        $insert = $connexion->prepare($sql_insert_categ);
        $insert->bindParam(":nom_categ", $_POST["nom_categ"]);
        $insert->execute();
    }
} else {
    $mode = "interdit";
}
