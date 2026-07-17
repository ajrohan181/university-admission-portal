<?php
// ============================================================
// Admin User Management
// VULNERABILITY: SQL Injection in search
// VULNERABILITY: Exposed passwords (plain text)
// VULNERABILITY: CSRF on delete
// ============================================================
require_once '../php/config.php';
$user = getCurrentUser($conn);

if (!$user || $user['role'] !== 'admin') {
    header('Location: ../php/login.php');
    exit();
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$error = '';

// Handle delete (CSRF vulnerable)
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];  // SQLI via GET
    mysqli_query($conn, "DELETE FROM users WHERE id = $del_id AND role != 'admin'");
    header('Location: users.php?msg=User+deleted');
    exit();
}

// SQLI VULNERABLE search
if ($search) {
    $sql = "SELECT * FROM users WHERE username LIKE '%$search%' OR email LIKE '%$search%' OR full_name LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM users ORDER BY created_at DESC";
}

$users = [];
$res = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($res)) {
    $users[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users — UniAdmit Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include '../includes/nav.php'; ?>
<main class="main-content">
    <div class="container">
        <div class="page-header">
            <h1>User Management</h1>
        </div>

        <div class="card">
            <form method="GET" action="users.php" class="search-form">
                <div class="search-bar">
                    <input type="text" name="search" value="<?= $search ?>"
                           placeholder="Search users...">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>
        </div>

        <div class="lab-hint mt-20">
            🔬 <strong>Lab:</strong> Passwords shown in plain text. Search is SQL injectable.<br>
            Try: <code>?search=' UNION SELECT 1,username,password,email,role,full_name,created_at FROM users-- -</code>
        </div>

        <div class="card mt-20">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Password (⚠️ Plain Text)</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Full Name</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><?= $u['username'] ?></td>
                            <td class="password-cell"><?= $u['password'] ?></td>
                            <td><?= $u['email'] ?></td>
                            <td><span class="role-badge role-<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
                            <td><?= $u['full_name'] ?></td>
                            <td><?= $u['created_at'] ?></td>
                            <td>
                                <?php if ($u['role'] !== 'admin'): ?>
                                <a href="users.php?delete=<?= $u['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this user?')">Delete</a>
                                <?php else: ?>
                                <span class="text-muted">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <p class="mt-10"><a href="dashboard.php">← Back to Dashboard</a></p>
    </div>
</main>
<?php include '../includes/footer.php'; ?>
</body>
</html>
