<?php
require_once __DIR__ . '/includes/functions.php';
$ref = trim($_GET['ref'] ?? '');
$stmt = $pdo->prepare('SELECT a.reference_no, a.status, u.full_name, t.name type_name, s.schedule_date, s.start_time
    FROM appointments a
    JOIN users u ON u.id = a.user_id
    JOIN appointment_types t ON t.id = a.appointment_type_id
    JOIN schedules s ON s.id = a.schedule_id
    WHERE a.reference_no = ?');
$stmt->execute([$ref]);
$row = $stmt->fetch();
$pageTitle = 'Verify Appointment';
$bodyClass = 'auth-page';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-card page-transition" style="width:min(620px,100%)">
    <a class="brand mb-4" href="<?= BASE_URL ?>/index.php"><span class="brand-mark"><i class="bi bi-qr-code-scan"></i></span><span>CDG Registrar</span></a>
    <?php if ($row): ?>
        <h2 class="fw-bold text-success"><i class="bi bi-patch-check"></i> Verified Appointment</h2>
        <p class="text-muted">Reference <?= e($row['reference_no']) ?> exists in the registrar booking system.</p>
        <div class="content-card shadow-none">
            <p><strong>Student:</strong> <?= e($row['full_name']) ?></p>
            <p><strong>Service:</strong> <?= e($row['type_name']) ?></p>
            <p><strong>Schedule:</strong> <?= e(date('M d, Y', strtotime($row['schedule_date']))) ?> <?= e(date('g:i A', strtotime($row['start_time']))) ?></p>
            <p class="mb-0"><strong>Status:</strong> <span class="badge text-bg-<?= appointment_badge($row['status']) ?>"><?= e($row['status']) ?></span></p>
        </div>
    <?php else: ?>
        <h2 class="fw-bold text-danger"><i class="bi bi-x-circle"></i> Not Found</h2>
        <p class="text-muted mb-0">No appointment matches that reference number.</p>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
