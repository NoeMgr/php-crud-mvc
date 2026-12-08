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

    // 3. Recherche des catégories, tags, rôles et personnes dans la BDD (pour alimenter les listes select)
    $sql = "SELECT * FROM categorie";
    $resultats = $connexion->query($sql);
    $resultats->setFetchMode(PDO::FETCH_OBJ);

    $sql_tags = "SELECT * FROM tag ORDER BY nom_tag ASC";
    $resultats_tags = $connexion->query($sql_tags);
    $resultats_tags->setFetchMode(PDO::FETCH_OBJ);

    $sql_roles = "SELECT * FROM role ORDER BY nom_role ASC";
    $roles = $connexion->query($sql_roles)->fetchAll();

    $sql_persons = "SELECT * FROM personne ORDER BY nom_pers ASC, prenom_pers ASC";
    $persons = $connexion->query($sql_persons)->fetchAll();

    $valid_role_ids = [];
    foreach ($roles as $r) {
        $valid_role_ids[] = (int) $r['id_role'];
    }

    $valid_person_ids = [];
    foreach ($persons as $pers) {
        $valid_person_ids[] = (int) $pers['id_pers'];
    }

    // 4. Si formulaire soumis : insertion préparée du film, de ses tags et de ses participations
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

        if ($new_product_id > 0 && isset($_POST["participations"]) && is_array($_POST["participations"])) {
            $sql_insert_part = "INSERT INTO participation (fk_produit, fk_role, fk_pers)
                                VALUES (:fk_produit, :fk_role, :fk_pers);";
            $insert_part = $connexion->prepare($sql_insert_part);
            $seen_pairs = [];

            foreach ($_POST["participations"] as $raw_role_id => $raw_person_ids) {
                $rid = (int) $raw_role_id;
                if (!in_array($rid, $valid_role_ids, true) || !is_array($raw_person_ids)) {
                    continue;
                }

                foreach ($raw_person_ids as $raw_pers_id) {
                    $pid = (int) $raw_pers_id;
                    $pair_key = $rid . '-' . $pid;
                    if (in_array($pid, $valid_person_ids, true) && !in_array($pair_key, $seen_pairs, true)) {
                        $seen_pairs[] = $pair_key;
                        $insert_part->bindParam(":fk_produit", $new_product_id, PDO::PARAM_INT);
                        $insert_part->bindParam(":fk_role", $rid, PDO::PARAM_INT);
                        $insert_part->bindParam(":fk_pers", $pid, PDO::PARAM_INT);
                        $insert_part->execute();
                    }
                }
            }
        }
    }
} else {
    $mode = "interdit";
    $roles = [];
    $persons = [];
}
