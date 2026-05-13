<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$active = 'dashboard';
$pageHeading = 'Admin Dashboard';
$stats = [
    'Students' => count_rows($pdo, 'users'),
    'Pending' => count_rows($pdo, 'appointments', 'status = "Pending"'),
    'Approved' => count_rows($pdo, 'appointments', 'status = "Approved"'),
    'Today' => count_rows($pdo, 'appointments a JOIN schedules s ON s.id = a.schedule_id', 's.schedule_date = CURDATE()'),
];
$statusRows = $pdo->query('SELECT status, COUNT(*) total FROM appointments GROUP BY status')->fetchAll();
$dayRows = $pdo->query('SELECT DATE(created_at) day, COUNT(*) total FROM appointments GROUP BY DATE(created_at) ORDER BY day DESC LIMIT 7')->fetchAll();
$latest = $pdo->query('SELECT a.*, u.full_name, t.name type_name, s.schedule_date, s.start_time
    FROM appointments a JOIN users u ON u.id = a.user_id JOIN appointment_types t ON t.id = a.appointment_type_id JOIN schedules s ON s.id = a.schedule_id
    ORDER BY a.created_at DESC LIMIT 8')->fetchAll();
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin_nav.php';
?>
<section class="page-transition">
    <div class="row g-3 mb-3">
        <?php foreach ($stats as $label => $value): ?>
            <div class="col-sm-6 col-xl-3"><div class="stat-card"><div><p><?= e($label) ?></p><h3 data-counter="<?= (int)$value ?>">0</h3></div><span class="stat-icon"><i class="bi bi-bar-chart"></i></span></div></div>
        <?php endforeach; ?>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-lg-7"><div class="content-card"><h5 class="fw-bold mb-3">Bookings Trend</h5><canvas data-chart="line" data-title="Bookings" data-labels='<?= json_encode(array_reverse(array_column($dayRows, 'day'))) ?>' data-values='<?= json_encode(array_reverse(array_map('intval', array_column($dayRows, 'total')))) ?>'></canvas></div></div>
        <div class="col-lg-5"><div class="content-card"><h5 class="fw-bold mb-3">Status Mix</h5><canvas data-chart="doughnut" data-labels='<?= json_encode(array_column($statusRows, 'status')) ?>' data-values='<?= json_encode(array_map('intval', array_column($statusRows, 'total'))) ?>'></canvas></div></div>
    </div>
    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0">Latest Requests</h5><a class="btn btn-sm btn-gradient" href="<?= BASE_URL ?>/admin/appointments.php">Manage</a></div>
        <div class="table-responsive"><table class="table"><thead><tr><th>Reference</th><th>Student</th><th>Service</th><th>Date</th><th>Status</th></tr></thead><tbody>
        <?php foreach ($latest as $row): ?><tr><td class="fw-semibold"><?= e($row['reference_no']) ?></td><td><?= e($row['full_name']) ?></td><td><?= e($row['type_name']) ?></td><td><?= e(date('M d, Y', strtotime($row['schedule_date']))) ?></td><td><span class="badge text-bg-<?= appointment_badge($row['status']) ?>"><?= e($row['status']) ?></span></td></tr><?php endforeach; ?>
        <?php if (!$latest): ?><tr><td colspan="5" class="text-center text-muted py-4">No requests yet.</td></tr><?php endif; ?>
        </tbody></table></div>
    </div>
</section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
