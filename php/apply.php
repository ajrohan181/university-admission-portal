<?php
// ============================================================
// Application Submission Handler
// VULNERABILITY: SQL Injection in INSERT
// VULNERABILITY: XSS - statement/name echoed without escaping
// VULNERABILITY: No CSRF token validation
// VULNERABILITY: No file upload validation (if extended)
// ============================================================
require_once 'config.php';

$user = getCurrentUser($conn);
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $applicant_name = $_POST['applicant_name'];
    $email          = $_POST['email'];
    $phone          = $_POST['phone'];
    $dob            = $_POST['date_of_birth'];
    $gender         = $_POST['gender'];
    $address        = $_POST['address'];
    $program        = $_POST['program'];
    $gpa            = $_POST['gpa'];
    $statement      = $_POST['statement'];   // XSS vector - stored in DB unescaped
    $user_id        = $user ? $user['id'] : 'NULL';

    // SQLI VULNERABLE INSERT
    $query = "INSERT INTO applications
              (user_id, applicant_name, email, phone, date_of_birth, gender, address, program, gpa, statement)
              VALUES
              ($user_id, '$applicant_name', '$email', '$phone', '$dob', '$gender', '$address', '$program', '$gpa', '$statement')";

    if (mysqli_query($conn, $query)) {
        $success = "Application submitted successfully! Your application ID is: " . mysqli_insert_id($conn);
    } else {
        $error = "Submission failed: " . mysqli_error($conn);
    }
}

$programs = ['Computer Science', 'Electrical Engineering', 'Mechanical Engineering',
             'Business Administration', 'Pharmacy', 'Medicine', 'Architecture',
             'Civil Engineering', 'Law', 'Economics'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply — UniAdmit</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include '../includes/nav.php'; ?>
<main class="main-content">
    <div class="container">
        <div class="page-header">
            <h1>Admission Application</h1>
            <p>Fill in your details carefully. All fields are required.</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <div class="card form-card">
            <!-- No CSRF token in this form - intentional vulnerability -->
            <form method="POST" action="apply.php" class="application-form">
                <div class="form-section">
                    <h3>Personal Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="applicant_name"
                                   value="<?= $user ? $user['full_name'] : '' ?>"
                                   placeholder="As on national ID">
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="text" name="email"
                                   value="<?= $user ? $user['email'] : '' ?>"
                                   placeholder="your@email.com">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="text" name="phone" placeholder="01XXXXXXXXX">
                        </div>
                        <div class="form-group">
                            <label>Date of Birth *</label>
                            <input type="date" name="date_of_birth">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Gender *</label>
                            <select name="gender">
                                <option value="">Select</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>GPA (out of 5.00) *</label>
                            <input type="text" name="gpa" placeholder="e.g. 4.50">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Home Address *</label>
                        <textarea name="address" rows="2" placeholder="Full mailing address"></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Academic Preferences</h3>
                    <div class="form-group">
                        <label>Preferred Program *</label>
                        <select name="program">
                            <option value="">Select a program</option>
                            <?php foreach ($programs as $p): ?>
                                <option value="<?= $p ?>"><?= $p ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Personal Statement *</label>
                        <!-- XSS Lab hint -->
                        <textarea name="statement" rows="6"
                            placeholder="Tell us about yourself, your goals, and why you want to join this program...
&#10;🔬 Lab: Try injecting <script>alert('XSS')</script> here"></textarea>
                        <small class="field-hint">🔬 Lab: This field is stored and displayed without sanitization (Stored XSS vector)</small>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-lg">Submit Application</button>
                    <a href="../dashboard.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>
<?php include '../includes/footer.php'; ?>
</body>
</html>
