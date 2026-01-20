<?php
$hash = '$2y$10$mFDpLQ6qtWmZC8onfegK/u9JtUoCrFDeGumQzD/slpJS0at9OEef6';
$password = 'admin123';

if (password_verify($password, $hash)) {
    echo "Match! Password is admin123\n";
} else {
    echo "No match. Password is NOT admin123\n";
    // Let's also check 'admin'
    if (password_verify('admin', $hash)) {
        echo "Match! Password is admin\n";
    } else {
        echo "Password is not 'admin' either.\n";
    }
}
?>
