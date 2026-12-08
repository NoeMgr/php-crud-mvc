<?php

// 1. Inclusion de la connexion PDO
include __DIR__ . '/../../config/db.php';

// 2. Requête directe pour récupérer toutes les catégories
$sql = "SELECT * FROM categorie";
$categories = $connexion->query($sql)->fetchAll();
