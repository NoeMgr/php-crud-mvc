<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["nom_role"])) {
        $mode = "ajout";
    } else {
        $mode = "initial";
    }

    if ($mode == "ajout") {
        $sql_insert_role = "INSERT INTO role (nom_role) VALUES (:nom_role);";

        $insert = $connexion->prepare($sql_insert_role);
        $insert->bindParam(":nom_role", $_POST["nom_role"]);
        $insert->execute();
    }
} else {
    $mode = "interdit";
}
