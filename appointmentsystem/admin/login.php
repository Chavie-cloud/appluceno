<?php
require_once __DIR__ . '/../includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ?');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        audit($pdo, 'admin', (int)$admin['id'], 'Admin login');
        redirect('/admin/dashboard.php');
    }
    flash('danger', 'Invalid admin credentials.');
}
$pageTitle = 'Admin Login';
$bodyClass = 'auth-page';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="auth-shell page-transition">
    <div class="auth-hero">
        <div>
            <span class="badge text-bg-light text-primary mb-3">Registrar Console</span>
            <h1>Professional appointment management for the registrar team.</h1>
            <p class="lead">Approve requests, manage slots, track attendance, and export reports.</p>
        </div>
    </div>
    <div class="auth-card d-flex flex-column justify-content-center">
        <a class="brand mb-4" href="<?= BASE_URL ?>/index.php"><span class="brand-mark"><i class="bi bi-shield-lock"></i></span><span>Registrar Admin</span></a>
        <h2 class="fw-bold">Admin Login</h2>
        <p class="text-muted">Default: admin@cdg.edu / admin123</p>
        <form method="post" class="mt-3">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control mb-3" required>
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control mb-3" required>
            <button class="btn btn-gradient btn-lg w-100"><i class="bi bi-box-arrow-in-right"></i> Login</button>
        </form>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
