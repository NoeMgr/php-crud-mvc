<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Récupération sécurisée de l'identifiant de la catégorie à modifier
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
} else {
    $id = 0;
}

// 3. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["nom_categ"])) {
        $mode = "modif";
    } else {
        $mode = "initial";
    }

    if ($mode == "modif" && $id > 0) {
        $sql_update_categ = "UPDATE categorie SET nom_categ = :nom_categ WHERE id_categ = :id;";

        $update = $connexion->prepare($sql_update_categ);
        $update->bindParam(":nom_categ", $_POST["nom_categ"]);
        $update->bindParam(":id", $id, PDO::PARAM_INT);
        $update->execute();
    }

    $sql_categ = "SELECT * FROM categorie WHERE id_categ = :id;";
    $req_categ = $connexion->prepare($sql_categ);
    $req_categ->bindParam(":id", $id, PDO::PARAM_INT);
    $req_categ->execute();
    $category = $req_categ->fetch();
} else {
    $mode = "interdit";
    $category = false;
}
