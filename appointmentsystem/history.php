<?php
require_once __DIR__ . '/includes/functions.php';
require_student();
$studentId = (int)$_SESSION['student_id'];
$active = 'history';
$pageHeading = 'Appointment History';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel') {
    verify_csrf();
    $id = (int)($_POST['appointment_id'] ?? 0);
    $stmt = $pdo->prepare('UPDATE appointments SET status = "Cancelled" WHERE id = ? AND user_id = ? AND status IN ("Pending","Approved")');
    $stmt->execute([$id, $studentId]);
    notify($pdo, $studentId, 'Appointment cancelled', 'Your appointment was cancelled successfully.', 'secondary');
    audit($pdo, 'student', $studentId, 'Cancelled appointment', (string)$id);
    flash('success', 'Appointment cancelled.');
    redirect('/history.php');
}

$stmt = $pdo->prepare('SELECT a.*, t.name type_name, s.schedule_date, s.start_time, s.end_time
    FROM appointments a
    JOIN appointment_types t ON t.id = a.appointment_type_id
    JOIN schedules s ON s.id = a.schedule_id
    WHERE a.user_id = ?
    ORDER BY a.created_at DESC');
$stmt->execute([$studentId]);
$rows = $stmt->fetchAll();

$pageTitle = 'Appointment History';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/student_nav.php';
?>
<section class="content-card page-transition">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="fw-bold mb-0">All Appointments</h5>
        <input class="form-control" style="max-width:320px" placeholder="Search appointments..." data-live-search="#historyTable">
    </div>
    <div class="table-responsive">
        <table class="table" id="historyTable">
            <thead><tr><th>Reference</th><th>Service</th><th>Schedule</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td class="fw-semibold"><?= e($row['reference_no']) ?></td>
                    <td><?= e($row['type_name']) ?></td>
                    <td><?= e(date('M d, Y', strtotime($row['schedule_date']))) ?> <?= e(date('g:i A', strtotime($row['start_time']))) ?></td>
                    <td><span class="badge text-bg-<?= appointment_badge($row['status']) ?>"><?= e($row['status']) ?></span></td>
                    <td class="d-flex gap-2 flex-wrap">
                        <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/slip.php?id=<?= (int)$row['id'] ?>"><i class="bi bi-download"></i></a>
                        <?php if (in_array($row['status'], ['Pending','Approved'], true)): ?>
                            <a class="btn btn-sm btn-outline-warning" href="<?= BASE_URL ?>/appointment.php?reschedule=<?= (int)$row['id'] ?>"><i class="bi bi-arrow-repeat"></i></a>
                            <form method="post" onsubmit="return confirm('Cancel this appointment?')">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                <input type="hidden" name="action" value="cancel">
                                <input type="hidden" name="appointment_id" value="<?= (int)$row['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="5" class="text-center text-muted py-4">No appointment history.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
