<?php
require_once __DIR__ . '/includes/functions.php';
require_student();
$studentId = (int)$_SESSION['student_id'];
$active = 'notifications';
$pageHeading = 'Notifications';
$pdo->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = ?')->execute([$studentId]);
$stmt = $pdo->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$studentId]);
$rows = $stmt->fetchAll();
$pageTitle = 'Notifications';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/student_nav.php';
?>
<section class="content-card page-transition">
    <h5 class="fw-bold mb-3">Reminders and Updates</h5>
    <div class="vstack gap-3">
        <?php foreach ($rows as $row): ?>
            <div class="p-3 rounded border" style="border-color:var(--line)!important">
                <div class="d-flex justify-content-between gap-3 flex-wrap">
                    <strong><i class="bi bi-bell text-primary"></i> <?= e($row['title']) ?></strong>
                    <small class="text-muted"><?= e(date('M d, Y g:i A', strtotime($row['created_at']))) ?></small>
                </div>
                <p class="mb-0 text-muted mt-1"><?= e($row['message']) ?></p>
            </div>
        <?php endforeach; ?>
        <?php if (!$rows): ?><p class="text-muted mb-0">No notifications yet.</p><?php endif; ?>
    </div>
</section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
