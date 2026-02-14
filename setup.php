<?php

/**
 * Database Setup & Seed Script
 * 
 * This script will:
 * 1. Create the todos table
 * 2. Insert dummy data
 *
 * Usage: php setup.php
 */

require_once __DIR__ . '/src/Database.php';

echo "=== PHP Todo App - Database Setup ===\n\n";

try {
    $db = Database::getConnection();
    echo "[OK] Connected to PostgreSQL successfully.\n";

    // Run schema
    echo "[..] Creating tables...\n";
    $schema = file_get_contents(__DIR__ . '/database/schema.sql');
    $db->exec($schema);
    echo "[OK] Tables created.\n";

    // Check if data exists
    $count = $db->query('SELECT COUNT(*) FROM todos')->fetchColumn();

    if ($count > 0) {
        echo "[!!] Table already has {$count} records.\n";
        echo "     Do you want to reset and re-seed? (y/N): ";
        $answer = trim(fgets(STDIN));

        if (strtolower($answer) !== 'y') {
            echo "[OK] Skipping seed. Setup complete!\n";
            exit(0);
        }

        $db->exec('TRUNCATE TABLE todos RESTART IDENTITY');
        echo "[OK] Table truncated.\n";
    }

    // Run seed
    echo "[..] Inserting dummy data...\n";
    $seed = file_get_contents(__DIR__ . '/database/seed.sql');
    $db->exec($seed);

    $newCount = $db->query('SELECT COUNT(*) FROM todos')->fetchColumn();
    echo "[OK] Inserted {$newCount} dummy todos.\n";

    echo "\n=== Setup Complete! ===\n";
    echo "Run the app with: php -S localhost:8000\n";
    echo "Then open: http://localhost:8000\n";

} catch (Exception $e) {
    echo "[ERROR] " . $e->getMessage() . "\n";
    exit(1);
}
