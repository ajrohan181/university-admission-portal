<?php
// ============================================================
// Login Handler
// VULNERABILITY: SQL Injection - user input directly in query
// VULNERABILITY: No brute-force protection
// VULNERABILITY: Verbose error messages leak DB info
// ============================================================
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];   // No sanitization
    $password = $_POST['password'];   // No sanitization

    // SQLI VULNERABLE QUERY - direct string interpolation
    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['role']      = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];

        if ($user['role'] === 'admin') {
            header('Location: ../admin/dashboard.php');
        } else {
            header('Location: ../dashboard.php');
        }
        exit();
    } else {
        // Verbose error exposes query logic
        $error = "Login failed. Query used: " . $query;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — UniAdmit</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-brand">
            <div class="auth-logo">🎓</div>
            <h1>UniAdmit</h1>
            <p>University Admission Portal</p>
        </div>
        <div class="auth-card">
            <h2>Sign In</h2>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success"><?= $_GET['msg'] ?></div>
            <?php endif; ?>
            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password">
                </div>
                <button type="submit" class="btn btn-primary btn-full">Sign In</button>
            </form>
            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
                <p><a href="../index.php">← Back to Home</a></p>
            </div>
            <!-- Lab hint -->
            <div class="lab-hint">
                <strong>🔬 Lab Note:</strong> Try SQL injection in the username field.<br>
                Example: <code>' OR '1'='1</code>
            </div>
        </div>
    </div>
</body>
</html>
