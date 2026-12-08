<?php

// ============================================================
// CONFIGURATION — Paramètres du cookie de panier
// ============================================================
const CONFIG = [
    'COOKIE_NAME'    => 'cart', // Nom du cookie stockant le panier en JSON
    'COOKIE_EXPIRES' => 0,      // 0 = cookie temporaire effacé à la fermeture du navigateur
    'COOKIE_PATH'    => '/',    // Accessible sur tout le site
];

// 1. Chargement de la session (aucune requête SQL à la modification)
include_once __DIR__ . '/../../config/session.php';

// 2. Récupération sécurisée de l'identifiant de l'article
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
} else {
    $id = 0;
}

// 3. Lecture et mise à jour directe de la quantité dans le cookie
if ($is_logged_in) {
    if (isset($_COOKIE[CONFIG['COOKIE_NAME']])) {
        $cart_items = json_decode($_COOKIE[CONFIG['COOKIE_NAME']], true);
        if (!is_array($cart_items)) {
            $cart_items = [];
        }
    } else {
        $cart_items = [];
    }

    if ($id > 0 && isset($cart_items[$id])) {
        if (isset($_POST["quantity"])) {
            $qty = (int) $_POST["quantity"];

            if ($qty >= 1) {
                $cart_items[$id] = $qty;
                setcookie(CONFIG['COOKIE_NAME'], json_encode($cart_items), CONFIG['COOKIE_EXPIRES'], CONFIG['COOKIE_PATH']);

                $current_qty = $qty;
                $mode        = "modif";
            } else {
                $current_qty = (int) $cart_items[$id];
                $mode        = "erreur";
            }
        } else {
            $current_qty = (int) $cart_items[$id];
            $mode        = "initial";
        }
    } else {
        $current_qty = 0;
        $mode        = "introuvable";
    }
} else {
    $current_qty = 0;
    $mode        = "interdit";
}
