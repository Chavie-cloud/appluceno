<?php
$studentName = $_SESSION['student_name'] ?? 'Student';
$active = $active ?? '';
?>
<button class="mobile-menu btn btn-light shadow-sm" data-sidebar-toggle><i class="bi bi-list"></i></button>
<aside class="app-sidebar glass-panel">
    <a class="brand" href="<?= BASE_URL ?>/dashboard.php">
        <span class="brand-mark"><i class="bi bi-calendar2-check"></i></span>
        <span>CDG Registrar</span>
    </a>
    <nav class="nav flex-column gap-1">
        <a class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>/dashboard.php"><i class="bi bi-grid-1x2"></i> Dashboard</a>
        <a class="nav-link <?= $active === 'appointment' ? 'active' : '' ?>" href="<?= BASE_URL ?>/appointment.php"><i class="bi bi-calendar-plus"></i> Book Appointment</a>
        <a class="nav-link <?= $active === 'history' ? 'active' : '' ?>" href="<?= BASE_URL ?>/history.php"><i class="bi bi-clock-history"></i> History</a>
        <a class="nav-link <?= $active === 'notifications' ? 'active' : '' ?>" href="<?= BASE_URL ?>/notifications.php"><i class="bi bi-bell"></i> Notifications</a>
        <a class="nav-link" href="<?= BASE_URL ?>/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </nav>
    <div class="sidebar-profile">
        <i class="bi bi-person-circle"></i>
        <div>
            <strong><?= e($studentName) ?></strong>
            <small>Student Portal</small>
        </div>
    </div>
</aside>
<main class="app-main">
    <header class="topbar glass-panel">
        <div>
            <small class="text-muted">Welcome back</small>
            <h1><?= e($pageHeading ?? 'Dashboard') ?></h1>
        </div>
        <div class="topbar-actions">
            <span class="live-clock" data-live-clock></span>
            <button class="icon-btn" data-theme-toggle title="Toggle dark mode"><i class="bi bi-moon-stars"></i></button>
        </div>
    </header>
