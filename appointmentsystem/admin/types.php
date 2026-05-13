<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$active = 'types';
$pageHeading = 'Appointment Categories';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';
    if ($action === 'toggle') {
        $pdo->prepare('UPDATE appointment_types SET status = IF(status = "Active", "Inactive", "Active") WHERE id = ?')->execute([(int)$_POST['type_id']]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO appointment_types (name, description, daily_limit, requirements) VALUES (?, ?, ?, ?)');
        $stmt->execute([trim($_POST['name']), trim($_POST['description']), (int)$_POST['daily_limit'], trim($_POST['requirements'])]);
    }
    audit($pdo, 'admin', (int)$_SESSION['admin_id'], 'Managed category');
    flash('success', 'Category saved.');
    redirect('/admin/types.php');
}
$rows = $pdo->query('SELECT * FROM appointment_types ORDER BY name')->fetchAll();
$pageTitle = 'Categories';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin_nav.php';
?>
<section class="row g-3 page-transition">
    <div class="col-lg-4"><div class="content-card">
        <h5 class="fw-bold mb-3">Add Category</h5>
        <form method="post" class="vstack gap-3">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input name="name" class="form-control" placeholder="Category name" required>
            <textarea name="description" class="form-control" rows="3" placeholder="Description"></textarea>
            <input type="number" name="daily_limit" class="form-control" min="1" value="20" required>
            <textarea name="requirements" class="form-control" rows="3" placeholder="Requirements"></textarea>
            <button class="btn btn-gradient"><i class="bi bi-plus-circle"></i> Save Category</button>
        </form>
    </div></div>
    <div class="col-lg-8"><div class="content-card">
        <h5 class="fw-bold mb-3">Registrar Services</h5>
        <div class="table-responsive"><table class="table"><thead><tr><th>Name</th><th>Daily Limit</th><th>Status</th><th></th></tr></thead><tbody>
        <?php foreach ($rows as $row): ?><tr><td><strong><?= e($row['name']) ?></strong><br><small class="text-muted"><?= e($row['requirements']) ?></small></td><td><?= (int)$row['daily_limit'] ?></td><td><span class="badge text-bg-<?= $row['status'] === 'Active' ? 'success' : 'secondary' ?>"><?= e($row['status']) ?></span></td><td><form method="post"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="type_id" value="<?= (int)$row['id'] ?>"><button class="btn btn-sm btn-outline-primary"><i class="bi bi-toggle-on"></i></button></form></td></tr><?php endforeach; ?>
        </tbody></table></div>
    </div></div>
</section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
