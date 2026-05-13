<?php
require_once __DIR__ . '/includes/functions.php';
if (is_student()) redirect('/dashboard.php');
if (is_admin()) redirect('/admin/dashboard.php');
$pageTitle = APP_NAME;
$bodyClass = 'auth-page';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-shell page-transition">
    <div class="auth-hero">
        <div>
            <span class="badge text-bg-light text-primary mb-3">Registrar Online Services</span>
            <h1>CDG Registrar Appointment Booking System</h1>
            <p class="lead mt-3 col-lg-10">Book registrar services, upload requirements, receive confirmations, and verify appointments with a modern student portal.</p>
        </div>
        <div class="row g-3">
            <div class="col-md-4"><div class="glass-panel p-3"><strong>Fast Booking</strong><br><small>Live slots and references</small></div></div>
            <div class="col-md-4"><div class="glass-panel p-3"><strong>Secure Uploads</strong><br><small>Validated documents</small></div></div>
            <div class="col-md-4"><div class="glass-panel p-3"><strong>Admin Control</strong><br><small>Reports and approvals</small></div></div>
        </div>
    </div>
    <div class="auth-card d-flex flex-column justify-content-center">
        <a class="brand mb-4" href="<?= BASE_URL ?>/index.php"><span class="brand-mark"><i class="bi bi-calendar2-check"></i></span><span>CDG Registrar</span></a>
        <h2 class="fw-bold">Welcome</h2>
        <p class="text-muted">Choose your portal to continue.</p>
        <div class="d-grid gap-3 mt-3">
            <a class="btn btn-gradient btn-lg" href="<?= BASE_URL ?>/login.php"><i class="bi bi-person"></i> Student Login</a>
            <a class="btn btn-outline-primary btn-lg" href="<?= BASE_URL ?>/register.php"><i class="bi bi-person-plus"></i> Create Student Account</a>
            <a class="btn btn-dark btn-lg" href="<?= BASE_URL ?>/admin/login.php"><i class="bi bi-shield-lock"></i> Admin Login</a>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
