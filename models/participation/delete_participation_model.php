<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Récupération sécurisée des trois identifiants de la clé composite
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

// 3. Protection côté serveur : suppression réservée au rôle admin
if ($is_admin) {
    if ($id_prod > 0 && $id_role > 0 && $id_pers > 0) {
        $sql_delete = "DELETE FROM participation
                       WHERE fk_produit = :id_prod AND fk_role = :id_role AND fk_pers = :id_pers;";

        $delete = $connexion->prepare($sql_delete);
        $delete->bindParam(":id_prod", $id_prod, PDO::PARAM_INT);
        $delete->bindParam(":id_role", $id_role, PDO::PARAM_INT);
        $delete->bindParam(":id_pers", $id_pers, PDO::PARAM_INT);
        $delete->execute();

        $mode = "supprime";
    } else {
        $mode = "erreur";
    }
} else {
    $mode = "interdit";
}
