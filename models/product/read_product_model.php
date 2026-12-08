<?php

// 1. Inclusion de la connexion PDO (et de la session)
include __DIR__ . '/../../config/db.php';

// 2. Requête pour récupérer tous les films et le nom de leur catégorie
$sql = "SELECT produit.*, categorie.nom_categ
        FROM produit
        LEFT JOIN categorie ON produit.fk_categ = categorie.id_categ";

$products = $connexion->query($sql)->fetchAll();

// 3. Récupération des tags associés à chaque film (regroupés par identifiant de film)
$sql_tags = "SELECT ass_prod_tag.fk_prod, tag.nom_tag
             FROM ass_prod_tag
             INNER JOIN tag ON ass_prod_tag.fk_tag = tag.id_tag
             ORDER BY tag.nom_tag ASC";

$rows_tags = $connexion->query($sql_tags)->fetchAll();

$tags_by_product = [];
foreach ($rows_tags as $row_tag) {
    $prod_id = (int) $row_tag['fk_prod'];
    if (!isset($tags_by_product[$prod_id])) {
        $tags_by_product[$prod_id] = [];
    }
    $tags_by_product[$prod_id][] = $row_tag['nom_tag'];
}

// 4. Récupération des participations associées à chaque film (regroupées par identifiant de film)
$sql_part = "SELECT participation.fk_produit, personne.prenom_pers, personne.nom_pers, role.nom_role
             FROM participation
             INNER JOIN personne ON participation.fk_pers = personne.id_pers
             INNER JOIN role ON participation.fk_role = role.id_role
             ORDER BY role.nom_role ASC, personne.nom_pers ASC, personne.prenom_pers ASC";

$rows_part = $connexion->query($sql_part)->fetchAll();

$participations_by_product = [];
foreach ($rows_part as $row_part) {
    $prod_id = (int) $row_part['fk_produit'];
    if (!isset($participations_by_product[$prod_id])) {
        $participations_by_product[$prod_id] = [];
    }
    $participations_by_product[$prod_id][] = $row_part['prenom_pers'] . ' ' . $row_part['nom_pers'] . ' (' . $row_part['nom_role'] . ')';
}
