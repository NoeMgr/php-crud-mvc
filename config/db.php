<?php

// Démarrage et chargement DRY de la session PHP
include_once __DIR__ . '/session.php';

// ============================================================
// CONFIGURATION — Chargement des variables d'environnement (.env)
// ============================================================
$env = parse_ini_file(__DIR__ . '/../.env');

$host     = $env['DB_HOST'] ?? 'localhost';
$dbname   = $env['DB_NAME'] ?? 'crud_mvc';
$user     = $env['DB_USER'] ?? 'root';
$password = $env['DB_PASSWORD'] ?? 'root';
$charset  = 'utf8mb4';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=$charset",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    // Alias pour compatibilité totale avec la syntaxe du professeur
    $connexion = $pdo;
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
