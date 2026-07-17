<?php
// ============================================================
// Database Configuration - Educational Lab
// NOTE: Credentials exposed intentionally for lab purposes
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // MariaDB default root (no password)
define('DB_NAME', 'admission_portal');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    // Intentionally verbose error - exposes DB details (bad practice for lab demo)
    die("Connection failed: " . mysqli_connect_error() . " | Host: " . DB_HOST . " | DB: " . DB_NAME);
}

// Session start (no secure flags set - intentional)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: get current logged-in user
function getCurrentUser($conn) {
    if (isset($_SESSION['user_id'])) {
        // Vulnerable: user_id taken directly from session without extra validation
        $uid = $_SESSION['user_id'];
        $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $uid");
        return mysqli_fetch_assoc($result);
    }
    return null;
}
?>
