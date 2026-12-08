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

    // 4. Chargement des rôles et des personnes (pour valider la saisie et alimenter les listes select)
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

    // 5. Si formulaire soumis : mise à jour du film puis remplacement de ses tags et participations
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

        // Réinitialisation des participations associées à ce film
        $sql_clear_part = "DELETE FROM participation WHERE fk_produit = :fk_produit;";
        $clear_part = $connexion->prepare($sql_clear_part);
        $clear_part->bindParam(":fk_produit", $id, PDO::PARAM_INT);
        $clear_part->execute();

        // Insertion des nouvelles participations sélectionnées (par rôle)
        if (isset($_POST["participations"]) && is_array($_POST["participations"])) {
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
                        $insert_part->bindParam(":fk_produit", $id, PDO::PARAM_INT);
                        $insert_part->bindParam(":fk_role", $rid, PDO::PARAM_INT);
                        $insert_part->bindParam(":fk_pers", $pid, PDO::PARAM_INT);
                        $insert_part->execute();
                    }
                }
            }
        }
    }

    // 6. Recherche du film actuel à pré-remplir
    $sql_prod = "SELECT * FROM produit WHERE id_produit = :id;";
    $req_prod = $connexion->prepare($sql_prod);
    $req_prod->bindParam(":id", $id, PDO::PARAM_INT);
    $req_prod->execute();
    $product = $req_prod->fetch();

    // 7. Recherche des tags actuellement associés à ce film
    $sql_current_tags = "SELECT fk_tag FROM ass_prod_tag WHERE fk_prod = :fk_prod;";
    $req_current_tags = $connexion->prepare($sql_current_tags);
    $req_current_tags->bindParam(":fk_prod", $id, PDO::PARAM_INT);
    $req_current_tags->execute();
    $raw_selected = $req_current_tags->fetchAll();

    $selected_tag_ids = [];
    foreach ($raw_selected as $row_sel) {
        $selected_tag_ids[] = (int) $row_sel["fk_tag"];
    }

    // 8. Recherche des participations actuellement associées à ce film (regroupées par rôle)
    $sql_current_part = "SELECT fk_role, fk_pers FROM participation WHERE fk_produit = :fk_produit;";
    $req_current_part = $connexion->prepare($sql_current_part);
    $req_current_part->bindParam(":fk_produit", $id, PDO::PARAM_INT);
    $req_current_part->execute();
    $raw_part_selected = $req_current_part->fetchAll();

    $selected_participations_by_role = [];
    foreach ($raw_part_selected as $row_part) {
        $rid = (int) $row_part["fk_role"];
        $pid = (int) $row_part["fk_pers"];
        if (!isset($selected_participations_by_role[$rid])) {
            $selected_participations_by_role[$rid] = [];
        }
        $selected_participations_by_role[$rid][] = $pid;
    }

    // 9. Recherche des catégories et de tous les tags (pour alimenter les listes select)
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
    $selected_participations_by_role = [];
    $roles = [];
    $persons = [];
}
