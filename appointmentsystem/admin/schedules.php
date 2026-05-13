<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$active = 'schedules';
$pageHeading = 'Appointment Schedules';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';
    if ($action === 'toggle') {
        $pdo->prepare('UPDATE schedules SET status = IF(status = "Open", "Closed", "Open") WHERE id = ?')->execute([(int)$_POST['schedule_id']]);
        flash('success', 'Schedule status updated.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO schedules (appointment_type_id, schedule_date, start_time, end_time, slot_limit, status) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([(int)$_POST['appointment_type_id'], $_POST['schedule_date'], $_POST['start_time'], $_POST['end_time'], (int)$_POST['slot_limit'], $_POST['status']]);
        flash('success', 'Schedule added.');
    }
    audit($pdo, 'admin', (int)$_SESSION['admin_id'], 'Managed schedule');
    redirect('/admin/schedules.php');
}
$types = $pdo->query('SELECT * FROM appointment_types WHERE status = "Active" ORDER BY name')->fetchAll();
$rows = $pdo->query('SELECT s.*, t.name type_name, COUNT(a.id) booked FROM schedules s JOIN appointment_types t ON t.id = s.appointment_type_id LEFT JOIN appointments a ON a.schedule_id = s.id AND a.status IN ("Pending","Approved") GROUP BY s.id ORDER BY s.schedule_date DESC, s.start_time DESC')->fetchAll();
$pageTitle = 'Schedules';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin_nav.php';
?>
<section class="row g-3 page-transition">
    <div class="col-lg-4"><div class="content-card">
        <h5 class="fw-bold mb-3">Set Available Time Slot</h5>
        <form method="post" class="vstack gap-3">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <select name="appointment_type_id" class="form-select" required><option value="">Service category</option><?php foreach ($types as $type): ?><option value="<?= (int)$type['id'] ?>"><?= e($type['name']) ?></option><?php endforeach; ?></select>
            <input type="date" name="schedule_date" class="form-control" min="<?= date('Y-m-d') ?>" required>
            <div class="row g-2"><div class="col"><input type="time" name="start_time" class="form-control" required></div><div class="col"><input type="time" name="end_time" class="form-control" required></div></div>
            <input type="number" name="slot_limit" class="form-control" min="1" value="5" required>
            <select name="status" class="form-select"><option>Open</option><option>Closed</option></select>
            <button class="btn btn-gradient"><i class="bi bi-calendar-plus"></i> Add Schedule</button>
        </form>
    </div></div>
    <div class="col-lg-8"><div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0">Calendar Slots</h5><input class="form-control" style="max-width:300px" placeholder="Search..." data-live-search="#scheduleTable"></div>
        <div class="table-responsive"><table class="table" id="scheduleTable"><thead><tr><th>Service</th><th>Date</th><th>Time</th><th>Slots</th><th>Status</th><th></th></tr></thead><tbody>
        <?php foreach ($rows as $row): ?><tr><td><?= e($row['type_name']) ?></td><td><?= e(date('M d, Y', strtotime($row['schedule_date']))) ?></td><td><?= e(date('g:i A', strtotime($row['start_time']))) ?> - <?= e(date('g:i A', strtotime($row['end_time']))) ?></td><td><?= (int)$row['booked'] ?>/<?= (int)$row['slot_limit'] ?></td><td><span class="badge text-bg-<?= $row['status'] === 'Open' ? 'success' : 'secondary' ?>"><?= e($row['status']) ?></span></td><td><form method="post"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="schedule_id" value="<?= (int)$row['id'] ?>"><button class="btn btn-sm btn-outline-primary"><i class="bi bi-toggle-on"></i></button></form></td></tr><?php endforeach; ?>
        </tbody></table></div>
    </div></div>
</section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
