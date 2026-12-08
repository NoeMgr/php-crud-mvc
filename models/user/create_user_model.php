<?php

// ============================================================
// CONFIGURATION — Paramètres de création d'un utilisateur
// ============================================================
const CONFIG = [
    'MIN_PASSWORD_LENGTH' => 3, // Longueur minimale du mot de passe à la création
];

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["username"]) && isset($_POST["password"]) && isset($_POST["role_id"])) {
        $username = trim($_POST["username"]);
        $password = $_POST["password"];
        $role_id  = (int) $_POST["role_id"];

        if ($username === "" || strlen($password) < CONFIG["MIN_PASSWORD_LENGTH"] || $role_id <= 0) {
            $mode = "invalide";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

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
        }
    } else {
        $mode = "initial";
    }

    // 3. Recherche des rôles pour alimenter la liste déroulante (style enseignant)
    $sql_roles = "SELECT * FROM roles ORDER BY id ASC";
    $resultats = $connexion->query($sql_roles);
    $resultats->setFetchMode(PDO::FETCH_OBJ);
} else {
    $mode = "interdit";
}
