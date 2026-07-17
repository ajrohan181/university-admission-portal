<?php
// ============================================================
// Contact Form
// VULNERABILITY: Stored XSS - message stored and displayed unescaped
// VULNERABILITY: SQL Injection in INSERT
// VULNERABILITY: No CSRF protection
// ============================================================
require_once 'config.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];  // Stored XSS vector

    // SQLI VULNERABLE INSERT
    $query = "INSERT INTO contact_messages (name, email, subject, message)
              VALUES ('$name', '$email', '$subject', '$message')";

    if (mysqli_query($conn, $query)) {
        $success = "Message sent! We will reply to $email shortly.";
    } else {
        $error = "Failed: " . mysqli_error($conn);
    }
}

// Fetch all messages (admin view - demonstrates stored XSS)
$messages = [];
$res = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY sent_at DESC");
while ($row = mysqli_fetch_assoc($res)) {
    $messages[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact — UniAdmit</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include '../includes/nav.php'; ?>
<main class="main-content">
    <div class="container">
        <div class="page-header">
            <h1>Contact Us</h1>
            <p>Have questions? Send us a message.</p>
        </div>

        <div class="two-col-grid">
            <div class="card">
                <h3>Send a Message</h3>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?= $error ?></div>
                <?php endif; ?>
                <!-- No CSRF token -->
                <form method="POST" action="contact.php">
                    <div class="form-group">
                        <label>Your Name *</label>
                        <input type="text" name="name" placeholder="Full name">
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="text" name="email" placeholder="your@email.com">
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" placeholder="Message subject">
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" rows="5"
                            placeholder="Type your message...&#10;🔬 Lab: Try <script>alert('XSS')</script>"></textarea>
                        <small class="field-hint">🔬 Lab: Message is stored and displayed without escaping (Stored XSS)</small>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>

            <div class="card">
                <h3>University Contact Info</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <span class="contact-icon">📍</span>
                        <div>
                            <strong>Address</strong>
                            <p>123 University Avenue, Dhaka 1207, Bangladesh</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">📞</span>
                        <div>
                            <strong>Phone</strong>
                            <p>+880-2-9876543</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">✉️</span>
                        <div>
                            <strong>Email</strong>
                            <p>admissions@university.edu.bd</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">🕐</span>
                        <div>
                            <strong>Office Hours</strong>
                            <p>Sun–Thu: 9:00 AM – 5:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stored XSS demo: messages displayed without escaping -->
        <div class="card mt-20">
            <h3>Recent Messages (Admin View — Stored XSS Demo)</h3>
            <div class="lab-hint">
                🔬 Messages below are rendered without HTML escaping. Any XSS payload stored in the message field will execute here.
            </div>
            <div class="table-responsive mt-20">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Subject</th><th>Message</th><th>Sent</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $m): ?>
                        <tr>
                            <td><?= $m['id'] ?></td>
                            <td><?= $m['name'] ?></td>
                            <td><?= $m['subject'] ?></td>
                            <td><?= $m['message'] /* Stored XSS - no escaping */ ?></td>
                            <td><?= $m['sent_at'] ?></td>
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
