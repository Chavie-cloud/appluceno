<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$active = 'students';
$pageHeading = 'Manage Students';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('UPDATE users SET status = IF(status = "Active", "Inactive", "Active") WHERE id = ?');
    $stmt->execute([(int)($_POST['user_id'] ?? 0)]);
    audit($pdo, 'admin', (int)$_SESSION['admin_id'], 'Toggled student status');
    flash('success', 'Student status updated.');
    redirect('/admin/students.php');
}
$rows = $pdo->query('SELECT u.*, COUNT(a.id) total_appointments FROM users u LEFT JOIN appointments a ON a.user_id = u.id GROUP BY u.id ORDER BY u.created_at DESC')->fetchAll();
$pageTitle = 'Manage Students';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin_nav.php';
?>
<section class="content-card page-transition">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Student Accounts</h5>
        <input class="form-control" style="max-width:340px" placeholder="Search students..." data-live-search="#studentTable">
    </div>
    <div class="table-responsive"><table class="table" id="studentTable"><thead><tr><th>Student</th><th>Contact</th><th>Course</th><th>Appointments</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $row): ?><tr>
        <td><strong><?= e($row['full_name']) ?></strong><br><small class="text-muted"><?= e($row['student_no']) ?></small></td>
        <td><?= e($row['email']) ?><br><small><?= e($row['phone']) ?></small></td>
        <td><?= e($row['course']) ?><br><small><?= e($row['year_level']) ?></small></td>
        <td><?= (int)$row['total_appointments'] ?></td>
        <td><span class="badge text-bg-<?= $row['status'] === 'Active' ? 'success' : 'secondary' ?>"><?= e($row['status']) ?></span></td>
        <td><form method="post"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="user_id" value="<?= (int)$row['id'] ?>"><button class="btn btn-sm btn-outline-primary"><i class="bi bi-power"></i></button></form></td>
    </tr><?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-muted py-4">No students yet.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
