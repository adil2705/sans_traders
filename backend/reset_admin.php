<?php
require_once __DIR__ . '/config/database.php';

try {
    $username = 'admin';
    $new_password = 'admin'; 
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    // Check if user exists by username='admin' or id=1
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR id = 1 LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Update password for the found user
        $updateStmt = $pdo->prepare("UPDATE users SET password = ?, username = ? WHERE id = ?");
        $updateStmt->execute([$hashed_password, $username, $user['id']]);
        
        echo "<h1>Admin Password Reset Successful</h1>";
        echo "<p>User ID: " . htmlspecialchars($user['id']) . "</p>";
        echo "<p>Username: <strong>" . htmlspecialchars($username) . "</strong></p>";
        echo "<p>New Password: <strong>" . htmlspecialchars($new_password) . "</strong></p>";
        echo "<p style='color: red;'><strong>SECURITY WARNING: Please delete this file after use.</strong></p>";
    } else {
        // Option to create if not exists?
        // Let's create it if it doesn't exist
        $insertStmt = $pdo->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, 'admin@example.com', 'admin')");
        // Note: 'role' column guess, looking at admin-login it joins user_group. 
        // We'll stick to just reporting error to be safe, or just insert into users.
        // But table structure is unknown (firstname, lastname etc might be required).
        // Safest is to error out.
        echo "<h1>User Not Found</h1>";
        echo "<p>Could not find user with username 'admin' or ID 1.</p>"; 
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
