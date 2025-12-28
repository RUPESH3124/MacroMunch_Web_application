<?php
require_once __DIR__ . '/database/database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Get the structure of users table
    $stmt = $conn->query("DESCRIBE users");
    echo "Users table structure:\n";
    echo "======================\n";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "Field: " . $row['Field'] . " | Type: " . $row['Type'] . " | Null: " . $row['Null'] . " | Key: " . $row['Key'] . " | Default: " . $row['Default'] . "\n";
    }
    echo "\n";
    
    // Check if admin role values exist
    $stmt = $conn->query("SELECT DISTINCT role FROM users");
    echo "Existing user roles in database:\n";
    echo "=================================\n";
    $roles = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo implode(", ", $roles) . "\n";
    
    echo "\nDatabase connection successful!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
