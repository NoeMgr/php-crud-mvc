<?php

// ============================================================
// CONFIGURATION — Valeurs paramétrables de l'inscription
// Modifier ces valeurs pour ajuster le rôle par défaut ou la taille minimale.
// ============================================================
const CONFIG = [
    'DEFAULT_ROLE'        => 'user', // Rôle attribué automatiquement à tout nouvel inscrit
    'MIN_PASSWORD_LENGTH' => 3,      // Longueur minimale du mot de passe accepté
];

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Gestion de la soumission du formulaire d'inscription
if (isset($_POST["username"]) && isset($_POST["password"])) {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($username === "" || strlen($password) < CONFIG["MIN_PASSWORD_LENGTH"]) {
        $mode = "invalide";
    } else {
        // 3. Récupération de l'identifiant du rôle par défaut ('user')
        $default_role_name = CONFIG["DEFAULT_ROLE"];
        $sql_role = "SELECT id FROM roles WHERE name = :name;";
        $req_role = $connexion->prepare($sql_role);
        $req_role->bindParam(":name", $default_role_name);
        $req_role->execute();
        $role_row = $req_role->fetch();

        if ($role_row) {
            $role_id         = (int) $role_row["id"];
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // 4. Insertion préparée avec gestion des doublons sur `username` (UNIQUE)
            try {
                $sql_insert = "INSERT INTO users (username, password, role_id)
                               VALUES (:username, :password, :role_id);";

                $insert = $connexion->prepare($sql_insert);
                $insert->bindParam(":username", $username);
                $insert->bindParam(":password", $hashed_password);
                $insert->bindParam(":role_id", $role_id, PDO::PARAM_INT);
                $insert->execute();

                $mode = "ajout";
            } catch (PDOException $e) {
                $mode = "doublon";
            }
        } else {
            $mode = "erreur";
        }
    }
} else {
    $mode = "initial";
}
