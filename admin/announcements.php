<?php
// ============================================================
// Announcements Management
// VULNERABILITY: Stored XSS - content stored & echoed unescaped
// VULNERABILITY: SQL Injection in INSERT
// VULNERABILITY: No CSRF token
// ============================================================
require_once '../php/config.php';
$user = getCurrentUser($conn);

if (!$user || $user['role'] !== 'admin') {
    header('Location: ../php/login.php');
    exit();
}

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = $_POST['title'];
    $content = $_POST['content'];  // Stored XSS vector
    $author  = $user['full_name'];

    // SQLI VULNERABLE
    $query = "INSERT INTO announcements (title, content, author) VALUES ('$title', '$content', '$author')";
    if (mysqli_query($conn, $query)) {
        $success = "Announcement posted!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Delete
if (isset($_GET['delete'])) {
    $did = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM announcements WHERE id = $did");
    header('Location: announcements.php');
    exit();
}

$anns = [];
$res = mysqli_query($conn, "SELECT * FROM announcements ORDER BY posted_at DESC");
while ($row = mysqli_fetch_assoc($res)) {
    $anns[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements — UniAdmit Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include '../includes/nav.php'; ?>
<main class="main-content">
    <div class="container">
        <div class="page-header">
            <h1>Announcements</h1>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <div class="card">
            <h3>Post New Announcement</h3>
            <div class="lab-hint">🔬 Content field is a Stored XSS vector. Try <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code> or <code>&lt;img src=x onerror=alert(1)&gt;</code></div>
            <!-- No CSRF token -->
            <form method="POST" action="announcements.php" class="mt-20">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" placeholder="Announcement title">
                </div>
                <div class="form-group">
                    <label>Content</label>
                    <textarea name="content" rows="5" placeholder="Announcement content..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Post Announcement</button>
            </form>
        </div>

        <div class="card mt-20">
            <h3>All Announcements</h3>
            <?php foreach ($anns as $ann): ?>
            <div class="announcement-admin-item">
                <div class="ann-header">
                    <!-- XSS: title echoed without escaping -->
                    <h4><?= $ann['title'] ?></h4>
                    <a href="?delete=<?= $ann['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
                </div>
                <!-- XSS: content echoed without escaping -->
                <p><?= $ann['content'] ?></p>
                <small>By <?= $ann['author'] ?> — <?= $ann['posted_at'] ?></small>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="mt-10"><a href="dashboard.php">← Back to Dashboard</a></p>
    </div>
</main>
<?php include '../includes/footer.php'; ?>
</body>
</html>
