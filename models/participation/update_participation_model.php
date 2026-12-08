<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Récupération sécurisée de la clé composite ternaire (film + rôle + personne)
if (isset($_GET["id_prod"])) {
    $id_prod = (int) $_GET["id_prod"];
} else {
    $id_prod = 0;
}

if (isset($_GET["id_role"])) {
    $id_role = (int) $_GET["id_role"];
} else {
    $id_role = 0;
}

if (isset($_GET["id_pers"])) {
    $id_pers = (int) $_GET["id_pers"];
} else {
    $id_pers = 0;
}

// 3. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["fk_produit"]) && isset($_POST["fk_pers"]) && isset($_POST["fk_role"])) {
        $mode = "modif";
    } else {
        $mode = "initial";
    }

    if ($mode == "modif" && $id_prod > 0 && $id_role > 0 && $id_pers > 0) {
        try {
            $sql_update = "UPDATE participation
                           SET fk_produit = :new_prod,
                               fk_role = :new_role,
                               fk_pers = :new_pers
                           WHERE fk_produit = :old_prod
                             AND fk_role = :old_role
                             AND fk_pers = :old_pers;";

            $update = $connexion->prepare($sql_update);
            $update->bindParam(":new_prod", $_POST["fk_produit"]);
            $update->bindParam(":new_role", $_POST["fk_role"]);
            $update->bindParam(":new_pers", $_POST["fk_pers"]);
            $update->bindParam(":old_prod", $id_prod, PDO::PARAM_INT);
            $update->bindParam(":old_role", $id_role, PDO::PARAM_INT);
            $update->bindParam(":old_pers", $id_pers, PDO::PARAM_INT);
            $update->execute();

            $id_prod = (int) $_POST["fk_produit"];
            $id_role = (int) $_POST["fk_role"];
            $id_pers = (int) $_POST["fk_pers"];
        } catch (PDOException $e) {
            $mode = "doublon";
        }
    }

    $sql_current = "SELECT * FROM participation
                    WHERE fk_produit = :id_prod AND fk_role = :id_role AND fk_pers = :id_pers;";
    $req_current = $connexion->prepare($sql_current);
    $req_current->bindParam(":id_prod", $id_prod, PDO::PARAM_INT);
    $req_current->bindParam(":id_role", $id_role, PDO::PARAM_INT);
    $req_current->bindParam(":id_pers", $id_pers, PDO::PARAM_INT);
    $req_current->execute();
    $participation = $req_current->fetch();

    $resultats_produits = $connexion->query("SELECT * FROM produit");
    $resultats_produits->setFetchMode(PDO::FETCH_OBJ);

    $resultats_personnes = $connexion->query("SELECT * FROM personne");
    $resultats_personnes->setFetchMode(PDO::FETCH_OBJ);

    $resultats_roles = $connexion->query("SELECT * FROM role");
    $resultats_roles->setFetchMode(PDO::FETCH_OBJ);
} else {
    $mode = "interdit";
    $participation = false;
}
