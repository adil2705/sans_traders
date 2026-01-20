<?php
require_once __DIR__ . '/../../config/database.php';

echo "<h1>Admin Login Diagnostic</h1>";

// 1. Check Database Connection
echo "<h2>1. Database Connection</h2>";
if ($pdo) {
    echo "<p style='color:green'>✅ Database connection successful.</p>";
} else {
    echo "<p style='color:red'>❌ Database connection failed.</p>";
    exit;
}

// 2. Check Users Table
echo "<h2>2. Admin User Check</h2>";
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = 'admin'");
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "<p style='color:green'>✅ Admin user found.</p>";
        echo "<pre>";
        print_r($user);
        echo "</pre>";
        
        // 3. Test Passwords
        echo "<h2>3. Password Verification</h2>";
        $test_passwords = ['admin', 'admin123', 'password'];
        $match = false;
        
        foreach ($test_passwords as $pass) {
            if (password_verify($pass, $user['password'])) {
                echo "<p style='color:green'>✅ Password Match! The password is: <strong>$pass</strong></p>";
                $match = true;
                break;
            } else {
                echo "<p style='color:red'>❌ Password is NOT: $pass</p>";
            }
        }
        
        if (!$match) {
            echo "<p style='color:orange'>⚠️ Password did not match 'admin', 'admin123', or 'password'. Use the reset script.</p>";
        }
        
    } else {
        echo "<p style='color:red'>❌ Admin user NOT found in database.</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color:red'>❌ Error querying database: " . $e->getMessage() . "</p>";
}
?>
