<?php
require_once __DIR__ . '/includes/functions.php';
require_student();
$studentId = (int)$_SESSION['student_id'];
$active = 'history';
$pageHeading = 'Appointment Slip';
$stmt = $pdo->prepare('SELECT a.*, u.full_name, u.student_no, u.course, u.year_level, u.email, u.phone, t.name type_name, s.schedule_date, s.start_time, s.end_time
    FROM appointments a
    JOIN users u ON u.id = a.user_id
    JOIN appointment_types t ON t.id = a.appointment_type_id
    JOIN schedules s ON s.id = a.schedule_id
    WHERE a.id = ? AND a.user_id = ?');
$stmt->execute([(int)($_GET['id'] ?? 0), $studentId]);
$row = $stmt->fetch();
if (!$row) redirect('/history.php');
$verifyUrl = 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . BASE_URL . '/verify.php?ref=' . urlencode($row['reference_no']);
$pageTitle = 'Appointment Slip';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/student_nav.php';
?>
<section class="content-card appointment-slip page-transition">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">CDG Registrar Appointment Slip</h3>
            <p class="text-muted mb-0">Present this slip on your confirmed schedule.</p>
        </div>
        <button class="btn btn-gradient no-print" data-print><i class="bi bi-printer"></i> Print / Download</button>
    </div>
    <div class="row g-4 align-items-center">
        <div class="col-md-8">
            <div class="row g-3">
                <div class="col-sm-6"><small class="text-muted">Reference No.</small><h5 class="fw-bold"><?= e($row['reference_no']) ?></h5></div>
                <div class="col-sm-6"><small class="text-muted">Status</small><h5><span class="badge text-bg-<?= appointment_badge($row['status']) ?>"><?= e($row['status']) ?></span></h5></div>
                <div class="col-sm-6"><small class="text-muted">Student</small><p class="fw-semibold"><?= e($row['full_name']) ?> (<?= e($row['student_no']) ?>)</p></div>
                <div class="col-sm-6"><small class="text-muted">Course / Year</small><p class="fw-semibold"><?= e($row['course']) ?>, <?= e($row['year_level']) ?></p></div>
                <div class="col-sm-6"><small class="text-muted">Service</small><p class="fw-semibold"><?= e($row['type_name']) ?></p></div>
                <div class="col-sm-6"><small class="text-muted">Schedule</small><p class="fw-semibold"><?= e(date('F d, Y', strtotime($row['schedule_date']))) ?>, <?= e(date('g:i A', strtotime($row['start_time']))) ?> - <?= e(date('g:i A', strtotime($row['end_time']))) ?></p></div>
                <div class="col-12"><small class="text-muted">Purpose</small><p><?= e($row['purpose']) ?></p></div>
                <?php if ($row['admin_notes']): ?><div class="col-12"><small class="text-muted">Registrar Notes</small><p><?= e($row['admin_notes']) ?></p></div><?php endif; ?>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <img class="img-fluid rounded shadow-sm" alt="QR verification" src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=<?= urlencode($verifyUrl) ?>">
            <p class="small text-muted mt-2 mb-0">Scan to verify appointment</p>
        </div>
    </div>
</section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
