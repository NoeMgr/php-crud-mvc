<?php

// 1. Inclusion de la connexion PDO
include __DIR__ . '/../../config/db.php';

// 2. Requête directe pour récupérer tous les rôles
$sql = "SELECT * FROM role";
$roles = $connexion->query($sql)->fetchAll();
