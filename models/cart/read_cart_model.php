<?php

// ============================================================
// CONFIGURATION — Paramètres de lecture du cookie de panier
// ============================================================
const CONFIG = [
    'COOKIE_NAME' => 'cart', // Nom du cookie stockant le panier en JSON
];

// 1. Connexion à la BDD (inclut automatiquement config/session.php)
include __DIR__ . '/../../config/db.php';

$cart_lines     = [];
$total_articles = 0;

// 2. Lecture du cookie et interrogation SQL uniquement à la consultation du panier
if ($is_logged_in && isset($_COOKIE[CONFIG['COOKIE_NAME']])) {
    $cart_items = json_decode($_COOKIE[CONFIG['COOKIE_NAME']], true);

    if (is_array($cart_items) && !empty($cart_items)) {
        $sql = "SELECT produit.id_produit, produit.nom_produit, categorie.nom_categ
                FROM produit
                LEFT JOIN categorie ON produit.fk_categ = categorie.id_categ
                WHERE produit.id_produit = :id;";

        $req = $connexion->prepare($sql);

        foreach ($cart_items as $id_prod => $quantite) {
            $id_int = (int) $id_prod;
            $qty    = (int) $quantite;

            if ($id_int > 0 && $qty > 0) {
                $req->bindParam(":id", $id_int, PDO::PARAM_INT);
                $req->execute();
                $film = $req->fetch();

                if ($film) {
                    if (!empty($film['nom_categ'])) {
                        $categ_label = $film['nom_categ'];
                    } else {
                        $categ_label = 'Non catégorisé';
                    }

                    $cart_lines[] = [
                        'id_produit'  => $id_int,
                        'nom_produit' => $film['nom_produit'],
                        'nom_categ'   => $categ_label,
                        'quantity'    => $qty,
                        'disponible'  => true,
                    ];
                    $total_articles = $total_articles + $qty;
                } else {
                    // L'identifiant présent dans le cookie n'existe pas ou plus en BDD
                    $cart_lines[] = [
                        'id_produit'  => $id_int,
                        'nom_produit' => 'Produit non disponible (introuvable ou supprimé)',
                        'nom_categ'   => '-',
                        'quantity'    => $qty,
                        'disponible'  => false,
                    ];
                }
            }
        }
    }
}
