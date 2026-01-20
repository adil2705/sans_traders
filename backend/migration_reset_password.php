<?php
require_once __DIR__ . '/config/database.php';

try {
    echo "Checking buyers table columns...\n";
    
    // Check if columns exist
    $stmt = $pdo->query("SHOW COLUMNS FROM buyers LIKE 'reset_token'");
    $tokenExists = $stmt->fetch();
    
    $stmt = $pdo->query("SHOW COLUMNS FROM buyers LIKE 'reset_expires'");
    $expiresExists = $stmt->fetch();
    
    if (!$tokenExists) {
        echo "Adding reset_token column...\n";
        $pdo->exec("ALTER TABLE buyers ADD COLUMN reset_token VARCHAR(255) DEFAULT NULL AFTER password");
    } else {
        echo "reset_token column already exists.\n";
    }
    
    if (!$expiresExists) {
        echo "Adding reset_expires column...\n";
        $pdo->exec("ALTER TABLE buyers ADD COLUMN reset_expires DATETIME DEFAULT NULL AFTER reset_token");
    } else {
        echo "reset_expires column already exists.\n";
    }
    
    echo "Migration completed successfully.\n";
    
} catch (PDOException $e) {
    die("Migration failed: " . $e->getMessage() . "\n");
}
?>
