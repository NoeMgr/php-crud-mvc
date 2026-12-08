<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Récupération sécurisée de l'identifiant
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
} else {
    $id = 0;
}

// 3. Protection côté serveur : suppression réservée au rôle admin
if ($is_admin) {
    if ($id <= 0) {
        $mode = "erreur";
    } elseif ($id === $session_user_id) {
        // Empêche un administrateur de supprimer son propre compte actuellement connecté
        $mode = "erreur_soi_meme";
    } else {
        $sql_delete = "DELETE FROM users WHERE id = :id;";

        $delete = $connexion->prepare($sql_delete);
        $delete->bindParam(":id", $id, PDO::PARAM_INT);
        $delete->execute();

        $mode = "supprime";
    }
} else {
    $mode = "interdit";
}
