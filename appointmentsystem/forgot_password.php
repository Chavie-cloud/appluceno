<?php
require_once __DIR__ . '/includes/functions.php';
$resetToken = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user) {
        $resetToken = bin2hex(random_bytes(16));
        $stmt = $pdo->prepare('UPDATE users SET reset_token = ? WHERE id = ?');
        $stmt->execute([$resetToken, $user['id']]);
        flash('success', 'Password reset email simulated. Use the displayed token for demo recovery.');
    } else {
        flash('info', 'If the email exists, a simulated reset message has been prepared.');
    }
}
$pageTitle = 'Forgot Password';
$bodyClass = 'auth-page';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-card page-transition" style="width:min(520px,100%)">
    <a class="brand mb-4" href="<?= BASE_URL ?>/index.php"><span class="brand-mark"><i class="bi bi-key"></i></span><span>CDG Registrar</span></a>
    <h2 class="fw-bold">Forgot Password</h2>
    <p class="text-muted">This demo simulates sending a reset email to the student account.</p>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <label class="form-label">Registered Email</label>
        <input type="email" name="email" class="form-control mb-3" required>
        <button class="btn btn-gradient w-100">Send Reset Simulation</button>
    </form>
    <?php if ($resetToken): ?>
        <div class="alert alert-info mt-3 mb-0"><strong>Demo token:</strong> <?= e($resetToken) ?></div>
    <?php endif; ?>
    <a class="d-inline-block mt-3" href="<?= BASE_URL ?>/login.php">Back to login</a>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
