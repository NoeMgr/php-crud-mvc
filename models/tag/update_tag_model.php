<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Récupération sécurisée de l'identifiant du tag à modifier
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
} else {
    $id = 0;
}

// 3. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["nom_tag"])) {
        $mode = "modif";
    } else {
        $mode = "initial";
    }

    if ($mode == "modif" && $id > 0) {
        $sql_update_tag = "UPDATE tag SET nom_tag = :nom_tag WHERE id_tag = :id;";

        $update = $connexion->prepare($sql_update_tag);
        $update->bindParam(":nom_tag", $_POST["nom_tag"]);
        $update->bindParam(":id", $id, PDO::PARAM_INT);
        $update->execute();
    }

    $sql_tag = "SELECT * FROM tag WHERE id_tag = :id;";
    $req_tag = $connexion->prepare($sql_tag);
    $req_tag->bindParam(":id", $id, PDO::PARAM_INT);
    $req_tag->execute();
    $tag = $req_tag->fetch();
} else {
    $mode = "interdit";
    $tag = false;
}
