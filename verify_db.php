<?php
// Database connection and verification script
require_once __DIR__ . '/database/database.php';

header('Content-Type: text/plain; charset=utf-8');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    echo "========================================\n";
    echo "MACROMUNCH DATABASE VERIFICATION\n";
    echo "========================================\n\n";
    
    // 1. Check users table structure
    echo "1. USERS TABLE STRUCTURE:\n";
    echo "-------------------------\n";
    $stmt = $conn->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($columns as $col) {
        echo sprintf(
            "  %-12s | %-20s | Null: %-3s | Key: %-3s | Default: %s\n",
            $col['Field'],
            $col['Type'],
            $col['Null'],
            $col['Key'],
            $col['Default'] ?? 'N/A'
        );
    }
    echo "\n";
    
    // 2. Check existing users and their roles
    echo "2. EXISTING USERS IN DATABASE:\n";
    echo "------------------------------\n";
    $stmt = $conn->query("SELECT id, name, email, role FROM users ORDER BY id");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($users)) {
        echo "  (No users found)\n";
    } else {
        echo "  ID | Name                    | Email                     | Role\n";
        echo "  " . str_repeat("-", 70) . "\n";
        foreach ($users as $user) {
            echo sprintf(
                "  %-2s | %-23s | %-26s | %s\n",
                $user['id'],
                substr($user['name'], 0, 23),
                substr($user['email'], 0, 26),
                $user['role']
            );
        }
    }
    echo "\n";
    
    // 3. Check role distribution
    echo "3. ROLE DISTRIBUTION:\n";
    echo "--------------------\n";
    $stmt = $conn->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
    $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($roles)) {
        echo "  (No data)\n";
    } else {
        foreach ($roles as $role) {
            echo "  " . ucfirst($role['role']) . " accounts: " . $role['count'] . "\n";
        }
    }
    echo "\n";
    
    // 4. Verify admin role is supported
    echo "4. ADMIN ROLE SUPPORT:\n";
    echo "---------------------\n";
    $stmt = $conn->query("SHOW COLUMNS FROM users WHERE Field = 'role'");
    $roleColumn = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($roleColumn) {
        echo "  Column 'role' Type: " . $roleColumn['Type'] . "\n";
        if (strpos($roleColumn['Type'], 'admin') !== false) {
            echo "  ✓ Admin role is SUPPORTED\n";
        } else {
            echo "  ✗ Admin role may not be supported\n";
        }
    }
    echo "\n";
    
    echo "========================================\n";
    echo "DATABASE STATUS: ✓ CONNECTED AND VERIFIED\n";
    echo "========================================\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Make sure the database server is running and credentials are correct.\n";
}
?>
