<?php
require_once __DIR__ . '/includes/functions.php';
require_student();
$studentId = (int)$_SESSION['student_id'];
$active = 'appointment';
$pageHeading = 'Book Appointment';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $typeId = (int)($_POST['appointment_type_id'] ?? 0);
    $scheduleId = (int)($_POST['schedule_id'] ?? 0);
    $purpose = trim($_POST['purpose'] ?? '');
    $rescheduleId = (int)($_POST['reschedule_id'] ?? 0);

    try {
        if (!$typeId || !$scheduleId || strlen($purpose) < 8) {
            throw new RuntimeException('Please select a service, schedule, and write a clear purpose.');
        }

        $slotStmt = $pdo->prepare('SELECT s.*, t.daily_limit, t.name type_name,
            (SELECT COUNT(*) FROM appointments a WHERE a.schedule_id = s.id AND a.status IN ("Pending","Approved")) booked,
            (SELECT COUNT(*) FROM appointments a JOIN schedules ds ON ds.id = a.schedule_id WHERE a.appointment_type_id = s.appointment_type_id AND ds.schedule_date = s.schedule_date AND a.status IN ("Pending","Approved")) daily_booked
            FROM schedules s JOIN appointment_types t ON t.id = s.appointment_type_id
            WHERE s.id = ? AND s.appointment_type_id = ? AND s.status = "Open"');
        $slotStmt->execute([$scheduleId, $typeId]);
        $slot = $slotStmt->fetch();
        if (!$slot || $slot['booked'] >= $slot['slot_limit'] || $slot['daily_booked'] >= $slot['daily_limit']) {
            throw new RuntimeException('Selected slot is already full. Please choose another schedule.');
        }

        if ($rescheduleId) {
            $stmt = $pdo->prepare('UPDATE appointments SET appointment_type_id = ?, schedule_id = ?, purpose = ?, status = "Pending", admin_notes = NULL WHERE id = ? AND user_id = ? AND status IN ("Pending","Approved")');
            $stmt->execute([$typeId, $scheduleId, $purpose, $rescheduleId, $studentId]);
            notify($pdo, $studentId, 'Appointment rescheduled', 'Your appointment was moved and returned to pending review.', 'warning');
            audit($pdo, 'student', $studentId, 'Rescheduled appointment', (string)$rescheduleId);
            flash('success', 'Appointment rescheduled successfully.');
            redirect('/history.php');
        }

        $reference = make_reference();
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO appointments (reference_no, user_id, appointment_type_id, schedule_id, purpose, email_sent, sms_sent) VALUES (?, ?, ?, ?, ?, 1, 1)');
        $stmt->execute([$reference, $studentId, $typeId, $scheduleId, $purpose]);
        $appointmentId = (int)$pdo->lastInsertId();

        $fileName = upload_document($_FILES['document'] ?? []);
        if ($fileName) {
            $stmt = $pdo->prepare('INSERT INTO uploaded_documents (appointment_id, file_name, original_name) VALUES (?, ?, ?)');
            $stmt->execute([$appointmentId, $fileName, $_FILES['document']['name']]);
        }
        notify($pdo, $studentId, 'Booking received', "Reference {$reference} is pending registrar approval. Email and SMS confirmation simulated.", 'success');
        audit($pdo, 'student', $studentId, 'Booked appointment', $reference);
        $pdo->commit();
        flash('success', "Appointment booked. Reference: {$reference}");
        redirect('/slip.php?id=' . $appointmentId);
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        flash('danger', $e->getMessage());
    }
}

$types = $pdo->query('SELECT * FROM appointment_types WHERE status = "Active" ORDER BY name')->fetchAll();
$schedules = $pdo->query('SELECT s.*, t.name type_name,
    (SELECT COUNT(*) FROM appointments a WHERE a.schedule_id = s.id AND a.status IN ("Pending","Approved")) booked
    FROM schedules s JOIN appointment_types t ON t.id = s.appointment_type_id
    WHERE s.status = "Open" AND s.schedule_date >= CURDATE()
    ORDER BY s.schedule_date, s.start_time')->fetchAll();

$reschedule = null;
if (isset($_GET['reschedule'])) {
    $stmt = $pdo->prepare('SELECT * FROM appointments WHERE id = ? AND user_id = ? AND status IN ("Pending","Approved")');
    $stmt->execute([(int)$_GET['reschedule'], $studentId]);
    $reschedule = $stmt->fetch();
}

$pageTitle = 'Book Appointment';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/student_nav.php';
?>
<section class="content-card page-transition">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-1"><?= $reschedule ? 'Reschedule Appointment' : 'Online Appointment Form' ?></h5>
            <p class="text-muted mb-0">Slots automatically close when limits are reached.</p>
        </div>
        <span class="badge text-bg-info">Email and SMS simulation enabled</span>
    </div>
    <form method="post" enctype="multipart/form-data" class="row g-3">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="hidden" name="reschedule_id" value="<?= (int)($reschedule['id'] ?? 0) ?>">
        <div class="col-lg-6">
            <label class="form-label">Appointment Type</label>
            <select name="appointment_type_id" class="form-select" required>
                <option value="">Select registrar service</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?= (int)$type['id'] ?>" <?= ($reschedule && (int)$reschedule['appointment_type_id'] === (int)$type['id']) ? 'selected' : '' ?>><?= e($type['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-lg-6">
            <label class="form-label">Available Date and Time</label>
            <select name="schedule_id" class="form-select" required>
                <option value="">Choose available slot</option>
                <?php foreach ($schedules as $slot): ?>
                    <?php $left = max(0, (int)$slot['slot_limit'] - (int)$slot['booked']); ?>
                    <option value="<?= (int)$slot['id'] ?>" <?= $left === 0 ? 'disabled' : '' ?>>
                        <?= e($slot['type_name']) ?> - <?= e(date('M d, Y', strtotime($slot['schedule_date']))) ?>, <?= e(date('g:i A', strtotime($slot['start_time']))) ?> to <?= e(date('g:i A', strtotime($slot['end_time']))) ?> (<?= $left ?> left)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Purpose / Concern</label>
            <textarea name="purpose" rows="5" class="form-control" required><?= e($reschedule['purpose'] ?? '') ?></textarea>
        </div>
        <div class="col-lg-6">
            <label class="form-label">Upload Requirements</label>
            <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.docx">
            <small class="text-muted">PDF, JPG, PNG, or DOCX up to 5MB.</small>
        </div>
        <div class="col-lg-6 d-flex align-items-end">
            <button class="btn btn-gradient btn-lg w-100"><i class="bi bi-send-check"></i> <?= $reschedule ? 'Save Reschedule' : 'Submit Appointment' ?></button>
        </div>
    </form>
</section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
