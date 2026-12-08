<?php

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

// 2. Lecture des utilisateurs autorisée uniquement pour le rôle admin
if ($is_admin) {
    $sql = "SELECT users.id, users.username, users.role_id, roles.name AS role_name
            FROM users
            LEFT JOIN roles ON users.role_id = roles.id
            ORDER BY users.id ASC;";

    $users = $connexion->query($sql)->fetchAll();
} else {
    $users = [];
}
