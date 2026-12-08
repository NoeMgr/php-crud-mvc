<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["fk_produit"]) && isset($_POST["fk_pers"]) && isset($_POST["fk_role"])) {
        $mode = "ajout";
    } else {
        $mode = "initial";
    }

    if ($mode == "ajout") {
        try {
            $sql_insert = "INSERT INTO participation (fk_produit, fk_role, fk_pers)
                           VALUES (:fk_produit, :fk_role, :fk_pers);";

            $insert = $connexion->prepare($sql_insert);
            $insert->bindParam(":fk_produit", $_POST["fk_produit"]);
            $insert->bindParam(":fk_role", $_POST["fk_role"]);
            $insert->bindParam(":fk_pers", $_POST["fk_pers"]);
            $insert->execute();
        } catch (PDOException $e) {
            $mode = "doublon";
        }
    }

    // 3. Recherche des films, personnes et rôles pour alimenter les listes déroulantes
    $resultats_produits = $connexion->query("SELECT * FROM produit");
    $resultats_produits->setFetchMode(PDO::FETCH_OBJ);

    $resultats_personnes = $connexion->query("SELECT * FROM personne");
    $resultats_personnes->setFetchMode(PDO::FETCH_OBJ);

    $resultats_roles = $connexion->query("SELECT * FROM role");
    $resultats_roles->setFetchMode(PDO::FETCH_OBJ);
} else {
    $mode = "interdit";
}
