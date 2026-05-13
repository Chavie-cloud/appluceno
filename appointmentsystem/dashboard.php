<?php
require_once __DIR__ . '/includes/functions.php';
require_student();
$studentId = (int)$_SESSION['student_id'];
$active = 'dashboard';
$pageHeading = 'Student Dashboard';

$studentStmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$studentStmt->execute([$studentId]);
$student = $studentStmt->fetch();

$stats = [
    'Total' => count_rows($pdo, 'appointments', 'user_id = ?', [$studentId]),
    'Pending' => count_rows($pdo, 'appointments', 'user_id = ? AND status = "Pending"', [$studentId]),
    'Approved' => count_rows($pdo, 'appointments', 'user_id = ? AND status = "Approved"', [$studentId]),
    'Unread' => count_rows($pdo, 'notifications', 'user_id = ? AND is_read = 0', [$studentId]),
];
$stmt = $pdo->prepare('SELECT a.*, t.name type_name, s.schedule_date, s.start_time, s.end_time
    FROM appointments a
    JOIN appointment_types t ON t.id = a.appointment_type_id
    JOIN schedules s ON s.id = a.schedule_id
    WHERE a.user_id = ?
    ORDER BY a.created_at DESC LIMIT 5');
$stmt->execute([$studentId]);
$appointments = $stmt->fetchAll();

$pageTitle = 'Student Dashboard';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/student_nav.php';
?>
<section class="page-transition">
    <div class="row g-3 mb-3">
        <?php foreach ($stats as $label => $value): ?>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div><p><?= e($label) ?></p><h3 data-counter="<?= (int)$value ?>">0</h3></div>
                    <span class="stat-icon"><i class="bi bi-<?= $label === 'Unread' ? 'bell' : 'calendar-check' ?>"></i></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Recent Appointments</h5>
                    <a class="btn btn-sm btn-gradient" href="<?= BASE_URL ?>/appointment.php"><i class="bi bi-plus-lg"></i> Book</a>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Reference</th><th>Service</th><th>Date</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($appointments as $row): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($row['reference_no']) ?></td>
                                <td><?= e($row['type_name']) ?></td>
                                <td><?= e(date('M d, Y', strtotime($row['schedule_date']))) ?> <?= e(date('g:i A', strtotime($row['start_time']))) ?></td>
                                <td><span class="badge text-bg-<?= appointment_badge($row['status']) ?>"><?= e($row['status']) ?></span></td>
                                <td><a href="<?= BASE_URL ?>/slip.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-receipt"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$appointments): ?><tr><td colspan="5" class="text-center text-muted py-4">No appointments yet.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="content-card h-100">
                <h5 class="fw-bold">Profile Snapshot</h5>
                <p class="text-muted mb-4">Keep your contact number updated for reminders.</p>
                <div class="d-flex gap-3 align-items-center mb-3"><i class="bi bi-person-circle fs-1 text-primary"></i><div><strong><?= e($student['full_name']) ?></strong><br><small class="text-muted"><?= e($student['student_no']) ?></small></div></div>
                <p class="mb-1"><i class="bi bi-envelope"></i> <?= e($student['email']) ?></p>
                <p class="mb-1"><i class="bi bi-phone"></i> <?= e($student['phone']) ?></p>
                <p class="mb-0"><i class="bi bi-journal"></i> <?= e($student['course']) ?>, <?= e($student['year_level']) ?></p>
            </div>
        </div>
    </div>
</section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
