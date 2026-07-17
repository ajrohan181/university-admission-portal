<?php
require_once 'php/config.php';
$user = getCurrentUser($conn);

// Fetch latest announcements
$announcements = [];
$res = mysqli_query($conn, "SELECT * FROM announcements ORDER BY posted_at DESC LIMIT 3");
while ($row = mysqli_fetch_assoc($res)) {
    $announcements[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniAdmit — University Admission Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/nav.php'; ?>

<!-- Hero -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-eyebrow">Admissions 2024–25</div>
        <h1 class="hero-title">Your Future<br>Starts Here</h1>
        <p class="hero-sub">Apply to Bangladesh's leading university programs. Check your status, receive decisions, and begin your academic journey.</p>
        <div class="hero-actions">
            <?php if ($user): ?>
                <a href="dashboard.php" class="btn btn-primary btn-lg">Go to Dashboard</a>
            <?php else: ?>
                <a href="php/apply.php" class="btn btn-primary btn-lg">Apply Now</a>
                <a href="php/login.php" class="btn btn-ghost btn-lg">Sign In</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero-visual">
        <div class="hero-card-stack">
            <div class="hero-card hc-1">Computer Science</div>
            <div class="hero-card hc-2">Engineering</div>
            <div class="hero-card hc-3">Business</div>
            <div class="hero-card hc-4">Medicine</div>
        </div>
    </div>
</section>

<!-- Stats bar -->
<section class="stats-bar">
    <div class="stats-bar-inner">
        <div class="stats-bar-item"><span class="stats-num">12,000+</span><span class="stats-lbl">Students Enrolled</span></div>
        <div class="stats-bar-item"><span class="stats-num">40+</span><span class="stats-lbl">Programs</span></div>
        <div class="stats-bar-item"><span class="stats-num">98%</span><span class="stats-lbl">Placement Rate</span></div>
        <div class="stats-bar-item"><span class="stats-num">2024</span><span class="stats-lbl">Intake Open</span></div>
    </div>
</section>

<!-- Programs -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Featured Programs</h2>
        <div class="programs-grid">
            <?php
            $programs = [
                ['Computer Science', '💻', '4 years', 'Morning / Evening'],
                ['Electrical Engineering', '⚡', '4 years', 'Morning'],
                ['Business Administration', '📊', '4 years', 'Morning / Evening'],
                ['Medicine (MBBS)', '🩺', '5 years', 'Morning'],
                ['Architecture', '🏛️', '5 years', 'Morning'],
                ['Law', '⚖️', '4 years', 'Evening'],
            ];
            foreach ($programs as $p): ?>
            <div class="program-card">
                <div class="program-icon"><?= $p[0] ?></div>
                <h4><?= $p[0] ?></h4>
                <div class="program-meta">
                    <span>⏱ <?= $p[1] ?></span>
                    <span>🕐 <?= $p[2] ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Announcements -->
<section class="section section-alt">
    <div class="container">
        <h2 class="section-title">Latest Announcements</h2>
        <div class="announcements-list">
            <?php foreach ($announcements as $ann): ?>
            <div class="ann-card">
                <!-- XSS: displayed without escaping -->
                <h4><?= $ann['title'] ?></h4>
                <p><?= $ann['content'] ?></p>
                <small class="ann-date"><?= $ann['posted_at'] ?></small>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section cta-section">
    <div class="container cta-inner">
        <h2>Ready to Apply?</h2>
        <p>Applications close December 31, 2024. Don't miss your chance.</p>
        <a href="php/register.php" class="btn btn-primary btn-lg">Create Account & Apply</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
