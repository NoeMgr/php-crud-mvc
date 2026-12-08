<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Récupération sécurisée de l'identifiant (entier strict)
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
} else {
    $id = 0;
}

// 3. Protection côté serveur : suppression réservée au rôle admin
if ($is_admin) {
    if ($id > 0) {
        $sql_delete_prod = "DELETE FROM produit WHERE id_produit = :id;";

        $delete = $connexion->prepare($sql_delete_prod);
        $delete->bindParam(":id", $id, PDO::PARAM_INT);
        $delete->execute();

        $mode = "supprime";
    } else {
        $mode = "erreur";
    }
} else {
    $mode = "interdit";
}
