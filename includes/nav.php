<?php
// Determine base path dynamically
$base = '';
$path = $_SERVER['PHP_SELF'];
if (strpos($path, '/admin/') !== false) {
    $base = '../';
} elseif (strpos($path, '/php/') !== false) {
    $base = '../';
}

$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$isLoggedIn = isset($_SESSION['user_id']);
?>
<nav class="navbar">
    <div class="nav-container">
        <a href="<?= $base ?>index.php" class="nav-brand">
            <span class="nav-logo">🎓</span>
            <span>UniAdmit</span>
        </a>
        <div class="nav-links">
            <a href="<?= $base ?>index.php">Home</a>
            <?php if ($isLoggedIn): ?>
                <?php if ($isAdmin): ?>
                    <a href="<?= $base ?>admin/dashboard.php">Admin Panel</a>
                    <a href="<?= $base ?>admin/users.php">Users</a>
                    <a href="<?= $base ?>admin/announcements.php">Announcements</a>
                <?php else: ?>
                    <a href="<?= $base ?>dashboard.php">Dashboard</a>
                    <a href="<?= $base ?>php/apply.php">Apply</a>
                <?php endif; ?>
                <a href="<?= $base ?>php/search.php">Search</a>
                <a href="<?= $base ?>php/contact.php">Contact</a>
                <a href="<?= $base ?>php/profile.php">👤 <?= htmlspecialchars($_SESSION['username'] ?? '') ?></a>
                <a href="<?= $base ?>php/logout.php" class="btn btn-outline btn-sm">Logout</a>
            <?php else: ?>
                <a href="<?= $base ?>php/contact.php">Contact</a>
                <a href="<?= $base ?>php/login.php" class="btn btn-outline btn-sm">Login</a>
                <a href="<?= $base ?>php/register.php" class="btn btn-primary btn-sm">Register</a>
            <?php endif; ?>
        </div>
        <button class="nav-toggle" onclick="document.querySelector('.nav-links').classList.toggle('open')">☰</button>
    </div>
</nav>
