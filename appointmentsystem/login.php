<?php
require_once __DIR__ . '/includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND status = "Active"');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['student_id'] = (int)$user['id'];
        $_SESSION['student_name'] = $user['full_name'];
        audit($pdo, 'student', (int)$user['id'], 'Student login');
        redirect('/dashboard.php');
    }
    flash('danger', 'Invalid student email or password.');
}
$pageTitle = 'Student Login';
$bodyClass = 'auth-page';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-shell page-transition">
    <div class="auth-hero">
        <div>
            <span class="badge text-bg-light text-primary mb-3">Student Portal</span>
            <h1>Book registrar appointments without the long line.</h1>
            <p class="lead">Upload requirements, get a reference number, and monitor your status in one place.</p>
        </div>
    </div>
    <div class="auth-card d-flex flex-column justify-content-center">
        <a class="brand mb-4" href="<?= BASE_URL ?>/index.php"><span class="brand-mark"><i class="bi bi-calendar2-check"></i></span><span>CDG Registrar</span></a>
        <h2 class="fw-bold">Student Login</h2>
        <form method="post" class="mt-3">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control mb-3" required>
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control mb-3" required>
            <div class="d-grid"><button class="btn btn-gradient btn-lg"><i class="bi bi-box-arrow-in-right"></i> Login</button></div>
        </form>
        <div class="d-flex flex-wrap justify-content-between mt-3 gap-2">
            <a href="<?= BASE_URL ?>/register.php">Create account</a>
            <a href="<?= BASE_URL ?>/forgot_password.php">Forgot password?</a>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
