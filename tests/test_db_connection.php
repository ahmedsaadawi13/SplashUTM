<?php
// FILE: /tests/test_db_connection.php

require_once __DIR__ . '/../app/core/Database.php';

// Load environment variables
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        putenv(trim($name) . '=' . trim($value));
    }
}

echo "Testing database connection...\n";

try {
    $db = Database::getInstance();
    $result = $db->fetchOne("SELECT 1 as test");

    if ($result && $result['test'] == 1) {
        echo "✓ Database connection successful!\n";
        exit(0);
    } else {
        echo "✗ Database connection failed: unexpected result\n";
        exit(1);
    }
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
    exit(1);
}
