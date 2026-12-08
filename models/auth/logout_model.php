<?php

// ============================================================
// CONFIGURATION — Paramètres du cookie à détruire au logout
// ============================================================
const CONFIG = [
    'COOKIE_NAME' => 'cart', // Nom du cookie de panier supprimé à la déconnexion
    'COOKIE_PATH' => '/',    // Chemin du cookie sur l'application
];

// 1. Chargement de la session active
include_once __DIR__ . '/../../config/session.php';

// 2. Destruction du cookie de panier à la déconnexion
setcookie(CONFIG['COOKIE_NAME'], '', time() - 3600, CONFIG['COOKIE_PATH']);

// 3. Vidage et destruction de la session côté serveur
$_SESSION = [];
session_destroy();

// 4. Réinitialisation immédiate des variables pour l'affichage courant (nav.php)
$is_logged_in     = false;
$session_user_id  = 0;
$session_username = '';
$session_role     = '';
$is_admin         = false;
$mode             = 'deconnecte';
