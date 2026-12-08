<?php

// ============================================================
// CONFIGURATION — Rôles applicatifs gérés en session
// Modifier ces valeurs si les intitulés de la table `roles` changent.
// ============================================================
const SESSION_CONFIG = [
    'ROLE_ADMIN' => 'admin', // Rôle ayant accès à la création, modification, suppression et gestion des users
    'ROLE_USER'  => 'user',  // Rôle en lecture seule attribué par défaut lors de l'inscription
];

// 1. Démarrage unique de la session PHP avant tout affichage HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Initialisation explicite des variables de session (zéro opérateur ternaire)
if (isset($_SESSION['user_id']) && isset($_SESSION['username']) && isset($_SESSION['role'])) {
    $is_logged_in     = true;
    $session_user_id  = (int) $_SESSION['user_id'];
    $session_username = $_SESSION['username'];
    $session_role     = $_SESSION['role'];
} else {
    $is_logged_in     = false;
    $session_user_id  = 0;
    $session_username = '';
    $session_role     = '';
}

// 3. Test explicite du rôle administrateur pour les pages et les boutons
if ($session_role === SESSION_CONFIG['ROLE_ADMIN']) {
    $is_admin = true;
} else {
    $is_admin = false;
}
