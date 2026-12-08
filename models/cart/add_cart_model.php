<?php

// ============================================================
// CONFIGURATION — Paramètres du cookie de panier
// ============================================================
const CONFIG = [
    'COOKIE_NAME'    => 'cart', // Nom du cookie stockant le panier en JSON
    'COOKIE_EXPIRES' => 0,      // 0 = cookie temporaire effacé à la fermeture du navigateur
    'COOKIE_PATH'    => '/',    // Accessible sur tout le site
];

// 1. Chargement de la session (aucune requête SQL à l'ajout)
include_once __DIR__ . '/../../config/session.php';

// 2. Récupération sécurisée de l'identifiant du film
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
} else {
    $id = 0;
}

// 3. Lecture et mise à jour directe du cookie si l'utilisateur est connecté
if ($is_logged_in) {
    if ($id > 0) {
        if (isset($_COOKIE[CONFIG['COOKIE_NAME']])) {
            $cart_items = json_decode($_COOKIE[CONFIG['COOKIE_NAME']], true);
            if (!is_array($cart_items)) {
                $cart_items = [];
            }
        } else {
            $cart_items = [];
        }

        if (isset($cart_items[$id])) {
            $cart_items[$id] = (int) $cart_items[$id] + 1;
        } else {
            $cart_items[$id] = 1;
        }

        setcookie(CONFIG['COOKIE_NAME'], json_encode($cart_items), CONFIG['COOKIE_EXPIRES'], CONFIG['COOKIE_PATH']);

        $added_quantity = $cart_items[$id];
        $mode           = "ajout";
    } else {
        $added_quantity = 0;
        $mode           = "erreur";
    }
} else {
    $added_quantity = 0;
    $mode           = "interdit";
}
