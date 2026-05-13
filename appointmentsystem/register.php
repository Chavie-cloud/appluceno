<?php
require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $studentNo = trim($_POST['student_no'] ?? '');
    $name = trim($_POST['full_name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $year = trim($_POST['year_level'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$studentNo || !$name || !$email || !$phone || !$course || !$year || strlen($password) < 8 || $password !== $confirm) {
        flash('danger', 'Please complete the form. Password must be 8 characters and match confirmation.');
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (student_no, full_name, email, phone, course, year_level, password) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$studentNo, $name, $email, $phone, $course, $year, password_hash($password, PASSWORD_DEFAULT)]);
            audit($pdo, 'system', 0, 'Student registered', $email);
            flash('success', 'Registration complete. You can now sign in.');
            redirect('/login.php');
        } catch (PDOException $e) {
            flash('danger', 'Student number or email is already registered.');
        }
    }
}
$pageTitle = 'Student Registration';
$bodyClass = 'auth-page';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-shell page-transition">
    <div class="auth-hero">
        <div>
            <span class="badge text-bg-light text-primary mb-3">New Student Access</span>
            <h1>Create your appointment portal account.</h1>
            <p class="lead">Track every registrar request from booking to completion.</p>
        </div>
    </div>
    <div class="auth-card">
        <a class="brand mb-4" href="<?= BASE_URL ?>/index.php"><span class="brand-mark"><i class="bi bi-calendar2-check"></i></span><span>CDG Registrar</span></a>
        <h2 class="fw-bold">Student Registration</h2>
        <form method="post" class="row g-3 mt-1">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div class="col-md-6"><label class="form-label">Student No.</label><input name="student_no" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Full Name</label><input name="full_name" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Course</label><input name="course" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Year Level</label><select name="year_level" class="form-select" required><option>1st Year</option><option>2nd Year</option><option>3rd Year</option><option>4th Year</option><option>Graduate</option></select></div>
            <div class="col-md-6"><label class="form-label">Password</label><input type="password" name="password" class="form-control" minlength="8" required></div>
            <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="confirm_password" class="form-control" minlength="8" required></div>
            <div class="col-12 d-grid"><button class="btn btn-gradient btn-lg"><i class="bi bi-person-plus"></i> Register</button></div>
        </form>
        <p class="mt-3 mb-0 text-muted">Already registered? <a href="<?= BASE_URL ?>/login.php">Sign in</a></p>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
