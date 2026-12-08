<?php

// ============================================================
// CONFIGURATION — Valeurs paramétrables
// Modifier ces valeurs pour cibler un autre fichier de migration.
// ============================================================
const CONFIG = [
    'SQL_FILE'        => __DIR__ . '/migrations/001_create_tables_crud_mvc.sql',    // Script SQL de création des tables
    'SUCCESS_MESSAGE' => "Migration réussie : base 'crud_mvc' et ses 9 tables créées.", // Message affiché en cas de succès
];

include __DIR__ . '/run_sql.php';
