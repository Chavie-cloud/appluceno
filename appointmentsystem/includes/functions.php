<?php
require_once __DIR__ . '/../config.php';

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function is_student(): bool
{
    return isset($_SESSION['student_id']);
}

function is_admin(): bool
{
    return isset($_SESSION['admin_id']);
}

function require_student(): void
{
    if (!is_student()) {
        redirect('/login.php');
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect('/admin/login.php');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            flash('danger', 'Security token expired. Please try again.');
            $referer = $_SERVER['HTTP_REFERER'] ?? '';
            redirect($referer ? str_replace(BASE_URL, '', parse_url($referer, PHP_URL_PATH)) : '/index.php');
        }
    }
}

function make_reference(): string
{
    return 'CDG-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
}

function notify(PDO $pdo, int $userId, string $title, string $message, string $type = 'info'): void
{
    $stmt = $pdo->prepare('INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, ?)');
    $stmt->execute([$userId, $title, $message, $type]);
}

function audit(PDO $pdo, string $actorType, int $actorId, string $action, string $details = ''): void
{
    $stmt = $pdo->prepare('INSERT INTO audit_logs (actor_type, actor_id, action, details, ip_address) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$actorType, $actorId, $action, $details, $_SERVER['REMOTE_ADDR'] ?? '']);
}

function upload_document(array $file): ?string
{
    if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Upload failed or file exceeds 5MB.');
    }

    $allowed = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
    ];

    $mime = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only PDF, JPG, PNG, and DOCX files are allowed.');
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }

    $name = uniqid('doc_', true) . '.' . $allowed[$mime];
    $target = UPLOAD_DIR . $name;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Unable to save uploaded file.');
    }

    return $name;
}

function appointment_badge(string $status): string
{
    return match ($status) {
        'Approved' => 'success',
        'Rejected' => 'danger',
        'Cancelled' => 'secondary',
        'Completed' => 'primary',
        default => 'warning',
    };
}

function count_rows(PDO $pdo, string $table, string $where = '1=1', array $params = []): int
{
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM {$table} WHERE {$where}");
    $stmt->execute($params);
    return (int)$stmt->fetchColumn();
}
?>
