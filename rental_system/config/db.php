<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // XAMPP default is empty
define('DB_NAME', 'rental_system');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

session_start();

// Auth guard — call this at top of every protected page
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /rental_system/auth/login.php");
        exit();
    }
}
?>