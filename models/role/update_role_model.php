<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Récupération sécurisée de l'identifiant du rôle à modifier
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
} else {
    $id = 0;
}

// 3. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["nom_role"])) {
        $mode = "modif";
    } else {
        $mode = "initial";
    }

    if ($mode == "modif" && $id > 0) {
        $sql_update_role = "UPDATE role SET nom_role = :nom_role WHERE id_role = :id;";

        $update = $connexion->prepare($sql_update_role);
        $update->bindParam(":nom_role", $_POST["nom_role"]);
        $update->bindParam(":id", $id, PDO::PARAM_INT);
        $update->execute();
    }

    $sql_role = "SELECT * FROM role WHERE id_role = :id;";
    $req_role = $connexion->prepare($sql_role);
    $req_role->bindParam(":id", $id, PDO::PARAM_INT);
    $req_role->execute();
    $role = $req_role->fetch();
} else {
    $mode = "interdit";
    $role = false;
}
