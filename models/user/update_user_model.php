<?php

// ============================================================
// CONFIGURATION — Paramètres de modification d'un utilisateur
// ============================================================
const CONFIG = [
    'MIN_PASSWORD_LENGTH' => 3, // Longueur minimale si un nouveau mot de passe est saisi
];

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Récupération sécurisée de l'identifiant
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
} else {
    $id = 0;
}

// 3. Protection côté serveur : traitement réservé au rôle admin
if ($is_admin) {
    if (isset($_POST["username"]) && isset($_POST["role_id"])) {
        $mode = "modif";
    } else {
        $mode = "initial";
    }

    // 4. Mise à jour préparée en BDD avant la relecture
    if ($mode == "modif" && $id > 0) {
        $username = trim($_POST["username"]);
        $role_id  = (int) $_POST["role_id"];

        if (isset($_POST["password"])) {
            $new_password = $_POST["password"];
        } else {
            $new_password = "";
        }

        if ($username === "" || $role_id <= 0) {
            $mode = "invalide";
        } elseif ($new_password !== "" && strlen($new_password) < CONFIG["MIN_PASSWORD_LENGTH"]) {
            $mode = "invalide";
        } else {
            try {
                if ($new_password !== "") {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                    $sql_update = "UPDATE users
                                   SET username = :username,
                                       password = :password,
                                       role_id  = :role_id
                                   WHERE id = :id;";

                    $update = $connexion->prepare($sql_update);
                    $update->bindParam(":username", $username);
                    $update->bindParam(":password", $hashed_password);
                    $update->bindParam(":role_id", $role_id, PDO::PARAM_INT);
                    $update->bindParam(":id", $id, PDO::PARAM_INT);
                    $update->execute();
                } else {
                    $sql_update = "UPDATE users
                                   SET username = :username,
                                       role_id  = :role_id
                                   WHERE id = :id;";

                    $update = $connexion->prepare($sql_update);
                    $update->bindParam(":username", $username);
                    $update->bindParam(":role_id", $role_id, PDO::PARAM_INT);
                    $update->bindParam(":id", $id, PDO::PARAM_INT);
                    $update->execute();
                }
            } catch (PDOException $e) {
                $mode = "doublon";
            }
        }
    }

    // 5. Lecture de l'utilisateur à pré-remplir
    $sql_user = "SELECT users.*, roles.name AS role_name
                 FROM users
                 LEFT JOIN roles ON users.role_id = roles.id
                 WHERE users.id = :id;";
    $req_user = $connexion->prepare($sql_user);
    $req_user->bindParam(":id", $id, PDO::PARAM_INT);
    $req_user->execute();
    $user = $req_user->fetch();

    // 6. Si l'admin vient de modifier son propre compte, on synchronise sa session active
    if ($mode == "modif" && $user && $id === $session_user_id) {
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"]     = $user["role_name"];
        $session_username     = $_SESSION["username"];
        $session_role         = $_SESSION["role"];

        if ($session_role === SESSION_CONFIG["ROLE_ADMIN"]) {
            $is_admin = true;
        } else {
            $is_admin = false;
        }
    }

    // 7. Recherche des rôles pour alimenter la liste déroulante
    $sql_roles = "SELECT * FROM roles ORDER BY id ASC";
    $resultats = $connexion->query($sql_roles);
    $resultats->setFetchMode(PDO::FETCH_OBJ);
} else {
    $mode = "interdit";
    $user = false;
}
