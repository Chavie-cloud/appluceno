<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$active = 'appointments';
$pageHeading = 'Manage Appointments';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['appointment_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $notes = trim($_POST['admin_notes'] ?? '');
    if (in_array($status, ['Approved','Rejected','Completed','Cancelled'], true)) {
        $stmt = $pdo->prepare('SELECT user_id, reference_no FROM appointments WHERE id = ?');
        $stmt->execute([$id]);
        $appt = $stmt->fetch();
        if ($appt) {
            $attended = $status === 'Completed' ? ', attended_at = NOW()' : '';
            $stmt = $pdo->prepare("UPDATE appointments SET status = ?, admin_notes = ? {$attended} WHERE id = ?");
            $stmt->execute([$status, $notes, $id]);
            notify($pdo, (int)$appt['user_id'], "Appointment {$status}", "Reference {$appt['reference_no']} was marked {$status}. {$notes}", $status === 'Approved' ? 'success' : 'info');
            audit($pdo, 'admin', (int)$_SESSION['admin_id'], 'Updated appointment', "{$appt['reference_no']} => {$status}");
            flash('success', 'Appointment updated.');
        }
    }
    redirect('/admin/appointments.php');
}

$statusFilter = $_GET['status'] ?? '';
$where = $statusFilter ? 'WHERE a.status = ?' : '';
$params = $statusFilter ? [$statusFilter] : [];
$stmt = $pdo->prepare("SELECT a.*, u.full_name, u.student_no, t.name type_name, s.schedule_date, s.start_time, d.file_name, d.original_name
    FROM appointments a
    JOIN users u ON u.id = a.user_id
    JOIN appointment_types t ON t.id = a.appointment_type_id
    JOIN schedules s ON s.id = a.schedule_id
    LEFT JOIN uploaded_documents d ON d.appointment_id = a.id
    {$where}
    ORDER BY s.schedule_date DESC, s.start_time DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll();
$pageTitle = 'Manage Appointments';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin_nav.php';
?>
<section class="content-card page-transition">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Appointment Queue</h5>
        <div class="d-flex gap-2 flex-wrap">
            <input class="form-control" placeholder="Live search..." data-live-search="#apptTable">
            <select class="form-select" onchange="location.href='?status='+this.value">
                <option value="">All Status</option>
                <?php foreach (['Pending','Approved','Rejected','Cancelled','Completed'] as $status): ?><option <?= $statusFilter === $status ? 'selected' : '' ?>><?= $status ?></option><?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="table-responsive"><table class="table" id="apptTable"><thead><tr><th>Reference</th><th>Student</th><th>Service</th><th>Schedule</th><th>Status</th><th>Document</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($rows as $row): ?>
        <tr>
            <td class="fw-semibold"><?= e($row['reference_no']) ?></td>
            <td><?= e($row['full_name']) ?><br><small class="text-muted"><?= e($row['student_no']) ?></small></td>
            <td><?= e($row['type_name']) ?></td>
            <td><?= e(date('M d, Y', strtotime($row['schedule_date']))) ?><br><small><?= e(date('g:i A', strtotime($row['start_time']))) ?></small></td>
            <td><span class="badge text-bg-<?= appointment_badge($row['status']) ?>"><?= e($row['status']) ?></span></td>
            <td><?php if ($row['file_name']): ?><a class="btn btn-sm btn-outline-secondary" href="<?= BASE_URL ?>/uploads/documents/<?= e($row['file_name']) ?>" target="_blank"><i class="bi bi-paperclip"></i></a><?php else: ?><span class="text-muted">None</span><?php endif; ?></td>
            <td><button class="btn btn-sm btn-gradient" data-bs-toggle="modal" data-bs-target="#modal<?= (int)$row['id'] ?>"><i class="bi bi-pencil-square"></i></button></td>
        </tr>
        <div class="modal fade" id="modal<?= (int)$row['id'] ?>" tabindex="-1"><div class="modal-dialog"><form method="post" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Update <?= e($row['reference_no']) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="appointment_id" value="<?= (int)$row['id'] ?>">
                <label class="form-label">Status</label>
                <select name="status" class="form-select mb-3"><?php foreach (['Approved','Rejected','Completed','Cancelled'] as $status): ?><option><?= $status ?></option><?php endforeach; ?></select>
                <label class="form-label">Registrar Notes</label>
                <textarea name="admin_notes" class="form-control" rows="4"><?= e($row['admin_notes']) ?></textarea>
            </div>
            <div class="modal-footer"><button class="btn btn-gradient">Save</button></div>
        </form></div></div>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="7" class="text-center text-muted py-4">No appointments found.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
