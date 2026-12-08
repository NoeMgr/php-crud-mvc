<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["nom_tag"])) {
        $mode = "ajout";
    } else {
        $mode = "initial";
    }

    if ($mode == "ajout") {
        $sql_insert_tag = "INSERT INTO tag (nom_tag) VALUES (:nom_tag);";

        $insert = $connexion->prepare($sql_insert_tag);
        $insert->bindParam(":nom_tag", $_POST["nom_tag"]);
        $insert->execute();
    }
} else {
    $mode = "interdit";
}
