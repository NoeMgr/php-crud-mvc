<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["nom_produit"])) {
        $mode = "ajout";
    } else {
        $mode = "initial";
    }

    // 3. Recherche des catégories et des tags dans la BDD (pour alimenter les listes select)
    $sql = "SELECT * FROM categorie";
    $resultats = $connexion->query($sql);
    $resultats->setFetchMode(PDO::FETCH_OBJ);

    $sql_tags = "SELECT * FROM tag ORDER BY nom_tag ASC";
    $resultats_tags = $connexion->query($sql_tags);
    $resultats_tags->setFetchMode(PDO::FETCH_OBJ);

    // 4. Si formulaire soumis : insertion préparée du film puis de ses tags
    if ($mode == "ajout") {
        $sql_insert_prod = "INSERT INTO produit (nom_produit, desc_produit, fk_categ)
                            VALUES (:nom_produit, :desc_produit, :fk_categ);";

        $insert = $connexion->prepare($sql_insert_prod);
        $insert->bindParam(":nom_produit", $_POST["nom_produit"]);
        $insert->bindParam(":desc_produit", $_POST["desc_produit"]);
        $insert->bindParam(":fk_categ", $_POST["fk_categ"]);
        $insert->execute();

        $new_product_id = (int) $connexion->lastInsertId();

        if ($new_product_id > 0 && isset($_POST["tags"]) && is_array($_POST["tags"])) {
            $unique_tag_ids = [];
            foreach ($_POST["tags"] as $raw_tag_id) {
                $tid = (int) $raw_tag_id;
                if ($tid > 0 && !in_array($tid, $unique_tag_ids, true)) {
                    $unique_tag_ids[] = $tid;
                }
            }

            $sql_insert_tag = "INSERT INTO ass_prod_tag (fk_prod, fk_tag)
                               VALUES (:fk_prod, :fk_tag);";
            $insert_tag = $connexion->prepare($sql_insert_tag);

            foreach ($unique_tag_ids as $tag_id) {
                $insert_tag->bindParam(":fk_prod", $new_product_id, PDO::PARAM_INT);
                $insert_tag->bindParam(":fk_tag", $tag_id, PDO::PARAM_INT);
                $insert_tag->execute();
            }
        }
    }
} else {
    $mode = "interdit";
}
