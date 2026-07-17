<?php
// ============================================================
// Student Dashboard
// VULNERABILITY: IDOR - application ID from GET with no ownership check
// ============================================================
require_once 'php/config.php';
$user = getCurrentUser($conn);

if (!$user) {
    header('Location: php/login.php');
    exit();
}

// Fetch applications - IDOR: no check that app belongs to this user if ?id= passed
$applications = [];
if (isset($_GET['id'])) {
    // IDOR - fetch any application by ID without authorization check
    $id = $_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM applications WHERE id = $id");
} else {
    $res = mysqli_query($conn, "SELECT * FROM applications WHERE user_id = " . $user['id']);
}
while ($row = mysqli_fetch_assoc($res)) {
    $applications[] = $row;
}

// Fetch announcements
$announcements = [];
$ann_res = mysqli_query($conn, "SELECT * FROM announcements ORDER BY posted_at DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($ann_res)) {
    $announcements[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — UniAdmit</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/nav.php'; ?>
<main class="main-content">
    <div class="container">
        <div class="page-header">
            <h1>Welcome back, <?= $user['full_name'] ?>!</h1>
            <p>Manage your admission applications from here.</p>
        </div>

        <div class="dashboard-grid">
            <!-- Left: Applications -->
            <div class="dashboard-main">
                <div class="card">
                    <div class="card-header">
                        <h3>My Applications</h3>
                        <a href="php/apply.php" class="btn btn-primary btn-sm">+ New Application</a>
                    </div>

                    <div class="lab-hint">
                        🔬 <strong>IDOR Lab:</strong> Try <code>?id=1</code>, <code>?id=2</code> etc. to view other users' applications without authorization.
                    </div>

                    <?php if ($applications): ?>
                    <div class="table-responsive mt-20">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>App ID</th>
                                    <th>Program</th>
                                    <th>GPA</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Statement Preview</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td>#<?= $app['id'] ?></td>
                                    <td><?= $app['program'] ?></td>
                                    <td><?= $app['gpa'] ?></td>
                                    <td>
                                        <span class="status-badge status-<?= strtolower(str_replace(' ', '-', $app['status'])) ?>">
                                            <?= $app['status'] ?>
                                        </span>
                                    </td>
                                    <td><?= $app['submitted_at'] ?></td>
                                    <!-- XSS: statement echoed without escaping -->
                                    <td><?= substr($app['statement'], 0, 80) ?>...</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="empty-state">
                        <p>No applications yet.</p>
                        <a href="php/apply.php" class="btn btn-primary mt-10">Apply Now</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right: Announcements -->
            <div class="dashboard-sidebar">
                <div class="card">
                    <h3>📢 Announcements</h3>
                    <?php foreach ($announcements as $ann): ?>
                    <div class="announcement-item">
                        <h4><?= $ann['title'] ?></h4>
                        <!-- Stored XSS: content rendered without escaping -->
                        <p><?= $ann['content'] ?></p>
                        <small><?= $ann['posted_at'] ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="card mt-20">
                    <h3>Quick Links</h3>
                    <ul class="quick-links">
                        <li><a href="php/apply.php">📝 New Application</a></li>
                        <li><a href="php/profile.php">👤 Edit Profile</a></li>
                        <li><a href="php/search.php">🔍 Search Applications</a></li>
                        <li><a href="php/contact.php">✉️ Contact Us</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
