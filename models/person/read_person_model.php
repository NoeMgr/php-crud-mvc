<?php

// 1. Inclusion de la connexion PDO
include __DIR__ . '/../../config/db.php';

// 2. Requête directe pour récupérer toutes les personnes
$sql = "SELECT * FROM personne";
$persons = $connexion->query($sql)->fetchAll();
