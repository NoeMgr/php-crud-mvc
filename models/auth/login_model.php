<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Détection de la soumission du formulaire de connexion
if (isset($_POST["username"]) && isset($_POST["password"])) {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // 3. Recherche de l'utilisateur et de son rôle en requête préparée
    $sql_login = "SELECT users.id, users.username, users.password, roles.name AS role_name
                  FROM users
                  INNER JOIN roles ON users.role_id = roles.id
                  WHERE users.username = :username;";

    $req_login = $connexion->prepare($sql_login);
    $req_login->bindParam(":username", $username);
    $req_login->execute();
    $user_found = $req_login->fetch();

    // 4. Vérification du mot de passe via password_verify (extrait le grain de sel du hash)
    if ($user_found && password_verify($password, $user_found["password"])) {
        session_regenerate_id(true);

        $_SESSION["user_id"]  = (int) $user_found["id"];
        $_SESSION["username"] = $user_found["username"];
        $_SESSION["role"]     = $user_found["role_name"];

        // Synchronisation immédiate des variables de session pour l'affichage courant (nav.php)
        $is_logged_in     = true;
        $session_user_id  = (int) $_SESSION["user_id"];
        $session_username = $_SESSION["username"];
        $session_role     = $_SESSION["role"];

        if ($session_role === SESSION_CONFIG["ROLE_ADMIN"]) {
            $is_admin = true;
        } else {
            $is_admin = false;
        }

        $mode = "connecte";
    } else {
        $mode = "erreur";
    }
} else {
    $mode = "initial";
}
