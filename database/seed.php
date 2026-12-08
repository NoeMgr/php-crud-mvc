<?php

// ============================================================
// CONFIGURATION — Valeurs paramétrables
// Modifier ces valeurs pour cibler un autre fichier de peuplement.
// ============================================================
const CONFIG = [
    'SQL_FILE'        => __DIR__ . '/seeders/001_seed_dbname.sql',                    // Script SQL de peuplement des données
    'SUCCESS_MESSAGE' => "Peuplement réussi : les 9 tables de 'dbname' ont été remplies.", // Message affiché en cas de succès
];

include __DIR__ . '/run_sql.php';
