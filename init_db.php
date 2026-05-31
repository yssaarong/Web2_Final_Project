<?php

/**
 * Database initialization script
 * Creates the SQLite database and tables
 */

$dbPath = __DIR__ . '/database.sqlite';

try {
    // Create or open database
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create tasks table
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS tasks (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT,
            status TEXT DEFAULT "pending",
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ');

    echo "Database initialized successfully at: $dbPath\n";
    echo "Tasks table created.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
