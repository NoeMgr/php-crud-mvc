<?php

// ============================================================
// CONFIGURATION — Paramètres techniques de connexion serveur
// Modifier ces valeurs pour ajuster la connexion d'administration.
// ============================================================
const RUNNER_CONFIG = [
    'ENV_FILE' => __DIR__ . '/../.env', // Chemin vers le fichier d'environnement (.env)
    'CHARSET'  => 'utf8mb4',            // Encodage de la connexion MySQL
];

header('Content-Type: text/plain; charset=UTF-8');

if (!defined('CONFIG') || empty(CONFIG['SQL_FILE'])) {
    die("Erreur : ce fichier technique doit être inclus depuis migrate.php ou seed.php." . PHP_EOL);
}

if (!file_exists(CONFIG['SQL_FILE'])) {
    die("Erreur : fichier SQL introuvable (" . CONFIG['SQL_FILE'] . ")." . PHP_EOL);
}

$env      = parse_ini_file(RUNNER_CONFIG['ENV_FILE']);
$host     = $env['DB_HOST'] ?? 'localhost';
$user     = $env['DB_USER'] ?? 'root';
$password = $env['DB_PASSWORD'] ?? 'root';

try {
    // Connexion au serveur MySQL sans dbname (car la base n'existe peut-être pas encore)
    $connexion = new PDO(
        "mysql:host=$host;charset=" . RUNNER_CONFIG['CHARSET'],
        $user,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $sql = file_get_contents(CONFIG['SQL_FILE']);
    $connexion->exec($sql);

    echo CONFIG['SUCCESS_MESSAGE'] . PHP_EOL;
} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage() . PHP_EOL);
}
