<?php
// ============================================================
// Registration Handler
// VULNERABILITY: SQL Injection in INSERT
// VULNERABILITY: Passwords stored in plain text
// VULNERABILITY: No input validation
// ============================================================
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = $_POST['username'];   // No sanitization
    $password  = $_POST['password'];   // Stored plain text
    $email     = $_POST['email'];
    $full_name = $_POST['full_name'];

    // Check if username exists (also vulnerable to SQLi)
    $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");

    if (mysqli_num_rows($check) > 0) {
        $error = "Username already exists.";
    } else {
        // SQLI VULNERABLE INSERT - no prepared statements
        $query = "INSERT INTO users (username, password, email, full_name, role)
                  VALUES ('$username', '$password', '$email', '$full_name', 'student')";

        if (mysqli_query($conn, $query)) {
            header('Location: login.php?msg=Registration+successful!+Please+login.');
            exit();
        } else {
            $error = "Registration failed: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — UniAdmit</title>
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
            <h2>Create Account</h2>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST" action="register.php">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" placeholder="Your full name">
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Choose a username">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="your@email.com">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Create a password">
                </div>
                <button type="submit" class="btn btn-primary btn-full">Create Account</button>
            </form>
            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Sign in</a></p>
                <p><a href="../index.php">← Back to Home</a></p>
            </div>
        </div>
    </div>
</body>
</html>
