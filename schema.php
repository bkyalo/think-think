<?php
require __DIR__ . '/config/db.php';
try {
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "TABLES:\n" . implode(", ", $tables) . "\n\n";

    foreach (['sales', 'mpesa_transactions', 'transactions', 'users', 'suppliers'] as $t) {
        try {
            $stmt = $conn->query("DESCRIBE $t");
            echo "DESCRIBE $t:\n";
            print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
            echo "\n";
        } catch (Exception $e) {
            echo "Table $t not found.\n\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
