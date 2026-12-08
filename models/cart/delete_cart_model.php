<?php

// ============================================================
// CONFIGURATION — Paramètres du cookie de panier
// ============================================================
const CONFIG = [
    'COOKIE_NAME'    => 'cart', // Nom du cookie stockant le panier en JSON
    'COOKIE_EXPIRES' => 0,      // 0 = cookie temporaire effacé à la fermeture du navigateur
    'COOKIE_PATH'    => '/',    // Accessible sur tout le site
];

// 1. Chargement de la session (aucune requête SQL à la suppression)
include_once __DIR__ . '/../../config/session.php';

// 2. Vidage complet (?clear=1) ou retrait d'un article (?id=X)
if ($is_logged_in) {
    if (isset($_GET["clear"]) && (int) $_GET["clear"] === 1) {
        setcookie(CONFIG['COOKIE_NAME'], '', time() - 3600, CONFIG['COOKIE_PATH']);
        $mode = "vide";
    } elseif (isset($_GET["id"]) && (int) $_GET["id"] > 0) {
        $id = (int) $_GET["id"];

        if (isset($_COOKIE[CONFIG['COOKIE_NAME']])) {
            $cart_items = json_decode($_COOKIE[CONFIG['COOKIE_NAME']], true);
            if (!is_array($cart_items)) {
                $cart_items = [];
            }
        } else {
            $cart_items = [];
        }

        if (isset($cart_items[$id])) {
            unset($cart_items[$id]);

            if (empty($cart_items)) {
                setcookie(CONFIG['COOKIE_NAME'], '', time() - 3600, CONFIG['COOKIE_PATH']);
            } else {
                setcookie(CONFIG['COOKIE_NAME'], json_encode($cart_items), CONFIG['COOKIE_EXPIRES'], CONFIG['COOKIE_PATH']);
            }

            $mode = "supprime";
        } else {
            $mode = "erreur";
        }
    } else {
        $mode = "erreur";
    }
} else {
    $mode = "interdit";
}
