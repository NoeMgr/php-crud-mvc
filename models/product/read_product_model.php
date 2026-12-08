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
