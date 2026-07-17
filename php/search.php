<?php
// ============================================================
// Application Search
// VULNERABILITY: SQL Injection via GET parameter
// VULNERABILITY: XSS - search term reflected without escaping
// ============================================================
require_once 'config.php';
$user = getCurrentUser($conn);

$results = [];
$search  = '';
$query_display = '';

if (isset($_GET['q'])) {
    $search = $_GET['q'];  // No sanitization

    // SQLI VULNERABLE - GET param directly in query
    $sql = "SELECT * FROM applications WHERE applicant_name LIKE '%$search%' OR email LIKE '%$search%' OR program LIKE '%$search%'";
    $query_display = $sql;  // Shown on page for lab purposes

    $result = mysqli_query($conn, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $results[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Applications — UniAdmit</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include '../includes/nav.php'; ?>
<main class="main-content">
    <div class="container">
        <div class="page-header">
            <h1>Search Applications</h1>
        </div>

        <div class="card">
            <form method="GET" action="search.php" class="search-form">
                <div class="search-bar">
                    <input type="text" name="q" value="<?= $search /* Reflected XSS */ ?>"
                           placeholder="Search by name, email, or program...">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>
        </div>

        <?php if (isset($_GET['q'])): ?>
        <div class="card mt-20">
            <!-- Reflected XSS: search term echoed directly -->
            <p class="search-meta">Results for: <strong><?= $search ?></strong> (<?= count($results) ?> found)</p>

            <!-- SQL Query shown for lab learning -->
            <div class="lab-hint">
                <strong>🔬 Query Executed:</strong><br>
                <code><?= $query_display ?></code>
            </div>

            <?php if ($results): ?>
            <div class="table-responsive mt-20">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Program</th>
                            <th>GPA</th>
                            <th>Status</th>
                            <th>Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $r): ?>
                        <tr>
                            <td><?= $r['id'] ?></td>
                            <td><?= $r['applicant_name'] ?></td>
                            <td><?= $r['email'] ?></td>
                            <td><?= $r['program'] ?></td>
                            <td><?= $r['gpa'] ?></td>
                            <td><span class="status-badge status-<?= strtolower(str_replace(' ', '-', $r['status'])) ?>"><?= $r['status'] ?></span></td>
                            <td><?= $r['submitted_at'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <p class="no-results">No applications found.</p>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="lab-hint mt-20">
            <strong>🔬 Lab Hints (SQLi via GET):</strong><br>
            <code>?q=' OR '1'='1</code> — Dump all records<br>
            <code>?q=' UNION SELECT 1,username,password,email,role,full_name,created_at FROM users-- -</code> — Extract users table<br>
            <code>?q=test' AND SLEEP(5)-- -</code> — Blind time-based SQLi
        </div>
    </div>
</main>
<?php include '../includes/footer.php'; ?>
</body>
</html>
