<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$active = 'reports';
$pageHeading = 'Reports';
$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');
$stmt = $pdo->prepare('SELECT a.reference_no, u.full_name, u.student_no, t.name type_name, s.schedule_date, s.start_time, a.status, a.created_at
    FROM appointments a
    JOIN users u ON u.id = a.user_id
    JOIN appointment_types t ON t.id = a.appointment_type_id
    JOIN schedules s ON s.id = a.schedule_id
    WHERE s.schedule_date BETWEEN ? AND ?
    ORDER BY s.schedule_date DESC');
$stmt->execute([$from, $to]);
$rows = $stmt->fetchAll();
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="appointment-report.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Reference', 'Student', 'Student No', 'Service', 'Date', 'Time', 'Status', 'Booked At']);
    foreach ($rows as $row) fputcsv($out, [$row['reference_no'], $row['full_name'], $row['student_no'], $row['type_name'], $row['schedule_date'], $row['start_time'], $row['status'], $row['created_at']]);
    exit;
}
$pageTitle = 'Reports';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin_nav.php';
?>
<section class="content-card page-transition">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h5 class="fw-bold mb-0">Printable Appointment Report</h5>
        <div class="d-flex gap-2 no-print"><button class="btn btn-outline-primary" data-print><i class="bi bi-filetype-pdf"></i> Print/PDF</button><a class="btn btn-gradient" href="?from=<?= e($from) ?>&to=<?= e($to) ?>&export=csv"><i class="bi bi-file-earmark-spreadsheet"></i> Excel/CSV</a></div>
    </div>
    <form class="row g-2 mb-3 no-print"><div class="col-md-4"><input type="date" name="from" value="<?= e($from) ?>" class="form-control"></div><div class="col-md-4"><input type="date" name="to" value="<?= e($to) ?>" class="form-control"></div><div class="col-md-4"><button class="btn btn-gradient w-100">Filter</button></div></form>
    <div class="table-responsive"><table class="table"><thead><tr><th>Reference</th><th>Student</th><th>Service</th><th>Schedule</th><th>Status</th><th>Booked</th></tr></thead><tbody>
    <?php foreach ($rows as $row): ?><tr><td class="fw-semibold"><?= e($row['reference_no']) ?></td><td><?= e($row['full_name']) ?><br><small><?= e($row['student_no']) ?></small></td><td><?= e($row['type_name']) ?></td><td><?= e(date('M d, Y', strtotime($row['schedule_date']))) ?> <?= e(date('g:i A', strtotime($row['start_time']))) ?></td><td><?= e($row['status']) ?></td><td><?= e(date('M d, Y', strtotime($row['created_at']))) ?></td></tr><?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-muted py-4">No records in this date range.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
