<?php
$adminName = $_SESSION['admin_name'] ?? 'Registrar';
$active = $active ?? '';
?>
<button class="mobile-menu btn btn-light shadow-sm" data-sidebar-toggle><i class="bi bi-list"></i></button>
<aside class="app-sidebar admin-sidebar glass-panel">
    <a class="brand" href="<?= BASE_URL ?>/admin/dashboard.php">
        <span class="brand-mark"><i class="bi bi-mortarboard"></i></span>
        <span>Registrar Admin</span>
    </a>
    <nav class="nav flex-column gap-1">
        <a class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/dashboard.php"><i class="bi bi-speedometer2"></i> Analytics</a>
        <a class="nav-link <?= $active === 'appointments' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/appointments.php"><i class="bi bi-calendar-check"></i> Appointments</a>
        <a class="nav-link <?= $active === 'students' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/students.php"><i class="bi bi-people"></i> Students</a>
        <a class="nav-link <?= $active === 'schedules' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/schedules.php"><i class="bi bi-calendar-range"></i> Schedules</a>
        <a class="nav-link <?= $active === 'types' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/types.php"><i class="bi bi-tags"></i> Categories</a>
        <a class="nav-link <?= $active === 'reports' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/reports.php"><i class="bi bi-file-earmark-bar-graph"></i> Reports</a>
        <a class="nav-link" href="<?= BASE_URL ?>/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
    <div class="sidebar-profile">
        <i class="bi bi-shield-lock"></i>
        <div>
            <strong><?= e($adminName) ?></strong>
            <small>Admin Console</small>
        </div>
    </div>
</aside>
<main class="app-main">
    <header class="topbar glass-panel">
        <div>
            <small class="text-muted">Registrar workspace</small>
            <h1><?= e($pageHeading ?? 'Admin Dashboard') ?></h1>
        </div>
        <div class="topbar-actions">
            <span class="live-clock" data-live-clock></span>
            <button class="icon-btn" data-theme-toggle title="Toggle dark mode"><i class="bi bi-moon-stars"></i></button>
        </div>
    </header>
