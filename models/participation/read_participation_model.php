<?php

// 1. Inclusion de la connexion PDO
include __DIR__ . '/../../config/db.php';

// 2. Requête directe pour récupérer toutes les participations (film + personne + rôle)
$sql = "SELECT participation.fk_produit, participation.fk_role, participation.fk_pers,
               produit.nom_produit, personne.nom_pers, personne.prenom_pers, role.nom_role
        FROM participation
        INNER JOIN produit ON participation.fk_produit = produit.id_produit
        INNER JOIN personne ON participation.fk_pers = personne.id_pers
        INNER JOIN role ON participation.fk_role = role.id_role
        ORDER BY produit.nom_produit, role.nom_role, personne.nom_pers";

$participations = $connexion->query($sql)->fetchAll();
