<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Récupération sécurisée de l'identifiant du film à modifier
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
} else {
    $id = 0;
}

// 3. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["nom_produit"])) {
        $mode = "modif";
    } else {
        $mode = "initial";
    }

    // 4. Si formulaire soumis : mise à jour du film puis remplacement de ses tags
    if ($mode == "modif" && $id > 0) {
        $sql_update_prod = "UPDATE produit
                            SET nom_produit = :nom_produit,
                                desc_produit = :desc_produit,
                                fk_categ = :fk_categ
                            WHERE id_produit = :id;";

        $update = $connexion->prepare($sql_update_prod);
        $update->bindParam(":nom_produit", $_POST["nom_produit"]);
        $update->bindParam(":desc_produit", $_POST["desc_produit"]);
        $update->bindParam(":fk_categ", $_POST["fk_categ"]);
        $update->bindParam(":id", $id, PDO::PARAM_INT);
        $update->execute();

        // Réinitialisation des tags associés à ce film
        $sql_clear_tags = "DELETE FROM ass_prod_tag WHERE fk_prod = :fk_prod;";
        $clear_tags = $connexion->prepare($sql_clear_tags);
        $clear_tags->bindParam(":fk_prod", $id, PDO::PARAM_INT);
        $clear_tags->execute();

        // Insertion des nouveaux tags sélectionnés (si au moins un tag choisi)
        if (isset($_POST["tags"]) && is_array($_POST["tags"])) {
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
                $insert_tag->bindParam(":fk_prod", $id, PDO::PARAM_INT);
                $insert_tag->bindParam(":fk_tag", $tag_id, PDO::PARAM_INT);
                $insert_tag->execute();
            }
        }
    }

    // 5. Recherche du film actuel à pré-remplir
    $sql_prod = "SELECT * FROM produit WHERE id_produit = :id;";
    $req_prod = $connexion->prepare($sql_prod);
    $req_prod->bindParam(":id", $id, PDO::PARAM_INT);
    $req_prod->execute();
    $product = $req_prod->fetch();

    // 6. Recherche des tags actuellement associés à ce film
    $sql_current_tags = "SELECT fk_tag FROM ass_prod_tag WHERE fk_prod = :fk_prod;";
    $req_current_tags = $connexion->prepare($sql_current_tags);
    $req_current_tags->bindParam(":fk_prod", $id, PDO::PARAM_INT);
    $req_current_tags->execute();
    $raw_selected = $req_current_tags->fetchAll();

    $selected_tag_ids = [];
    foreach ($raw_selected as $row_sel) {
        $selected_tag_ids[] = (int) $row_sel["fk_tag"];
    }

    // 7. Recherche des catégories et de tous les tags (pour alimenter les listes select)
    $sql = "SELECT * FROM categorie";
    $resultats = $connexion->query($sql);
    $resultats->setFetchMode(PDO::FETCH_OBJ);

    $sql_tags = "SELECT * FROM tag ORDER BY nom_tag ASC";
    $resultats_tags = $connexion->query($sql_tags);
    $resultats_tags->setFetchMode(PDO::FETCH_OBJ);
} else {
    $mode = "interdit";
    $product = false;
    $selected_tag_ids = [];
}
