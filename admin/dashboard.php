<?php
// ============================================================
// Admin Dashboard
// VULNERABILITY: Broken Access Control - only checks session role
//                (role stored in session can be tampered via SQLi)
// VULNERABILITY: XSS - all data echoed without escaping
// ============================================================
require_once '../php/config.php';
$user = getCurrentUser($conn);

// Weak access control: only checks session variable
if (!$user || $user['role'] !== 'admin') {
    // NOTE: if attacker logs in via SQLi as admin, this passes
    header('Location: ../php/login.php?error=unauthorized');
    exit();
}

// Stats
$total_apps   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM applications"))['c'];
$pending      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM applications WHERE status='Pending'"))['c'];
$accepted     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM applications WHERE status='Accepted'"))['c'];
$total_users  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users"))['c'];

// All applications
$applications = [];
$res = mysqli_query($conn, "SELECT a.*, u.username FROM applications a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.submitted_at DESC");
while ($row = mysqli_fetch_assoc($res)) {
    $applications[] = $row;
}

// Handle status update (CSRF vulnerable - no token)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['status'])) {
    $app_id = $_POST['app_id'];
    $status = $_POST['status'];
    // SQLI VULNERABLE UPDATE
    mysqli_query($conn, "UPDATE applications SET status='$status' WHERE id=$app_id");
    header('Location: dashboard.php?msg=Status+updated');
    exit();
}

$success_msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — UniAdmit</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include '../includes/nav.php'; ?>
<main class="main-content">
    <div class="container">
        <div class="page-header">
            <h1>Admin Dashboard</h1>
            <p>Manage all admission applications and users.</p>
        </div>

        <?php if ($success_msg): ?>
            <div class="alert alert-success"><?= $success_msg ?></div>
        <?php endif; ?>

        <!-- Stats Row -->
        <div class="stats-grid">
            <div class="stat-card stat-blue">
                <div class="stat-number"><?= $total_apps ?></div>
                <div class="stat-label">Total Applications</div>
            </div>
            <div class="stat-card stat-yellow">
                <div class="stat-number"><?= $pending ?></div>
                <div class="stat-label">Pending Review</div>
            </div>
            <div class="stat-card stat-green">
                <div class="stat-number"><?= $accepted ?></div>
                <div class="stat-label">Accepted</div>
            </div>
            <div class="stat-card stat-purple">
                <div class="stat-number"><?= $total_users ?></div>
                <div class="stat-label">Registered Users</div>
            </div>
        </div>

        <!-- Admin Actions -->
        <div class="admin-actions mt-20">
            <a href="users.php" class="btn btn-outline">👥 Manage Users</a>
            <a href="announcements.php" class="btn btn-outline">📢 Announcements</a>
            <a href="../php/search.php" class="btn btn-outline">🔍 Search Apps</a>
        </div>

        <!-- Applications Table -->
        <div class="card mt-20">
            <h3>All Applications</h3>
            <div class="lab-hint">
                🔬 Status update form below has <strong>no CSRF token</strong>. Try forging a cross-site request to change application statuses.
            </div>
            <div class="table-responsive mt-20">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Program</th>
                            <th>GPA</th>
                            <th>Statement</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                        <tr>
                            <td>#<?= $app['id'] ?></td>
                            <td><?= $app['applicant_name'] ?></td>
                            <td><?= $app['email'] ?></td>
                            <td><?= $app['program'] ?></td>
                            <td><?= $app['gpa'] ?></td>
                            <!-- XSS: statement echoed unescaped - executes stored payloads -->
                            <td class="statement-cell"><?= $app['statement'] ?></td>
                            <td>
                                <span class="status-badge status-<?= strtolower(str_replace(' ', '-', $app['status'])) ?>">
                                    <?= $app['status'] ?>
                                </span>
                            </td>
                            <td>
                                <!-- CSRF vulnerable form: no token -->
                                <form method="POST" action="dashboard.php" class="inline-form">
                                    <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                    <select name="status" class="select-sm">
                                        <option>Pending</option>
                                        <option>Under Review</option>
                                        <option>Accepted</option>
                                        <option>Rejected</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php include '../includes/footer.php'; ?>
</body>
</html>
