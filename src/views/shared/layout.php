<?php
/**
 * Shared Layout — sidebar + topbar
 * Include at top of every protected view:
 *   $pageTitle = 'Books';
 *   require VIEWS_PATH . '/shared/layout.php';
 */

$role     = Auth::currentRole();
$username = $_SESSION['user_username'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?> — <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/css/style.css" rel="stylesheet">
</head>
<body>

<!-- ── Sidebar ────────────────────────────────────────────── -->
<nav id="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-book-open text-white mb-1"></i>
        <h5><?= APP_NAME ?></h5>
        <small>AKTU | BCS-651</small>
    </div>

    <ul class="nav flex-column py-2 flex-grow-1">

        <!-- Dashboard -->
        <li class="nav-item">
            <a href="<?= APP_URL ?>/dashboard" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'dashboard')?'active':'' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>

        <!-- Books (all roles) -->
        <li class="nav-section mt-2">Catalog</li>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/books" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/books')?'active':'' ?>">
                <i class="fas fa-book"></i> Books
            </a>
        </li>

        <?php if (Auth::isLibrarian()): ?>
        <!-- Librarian / Admin -->
        <li class="nav-section mt-2">Transactions</li>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/issues" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/issues')?'active':'' ?>">
                <i class="fas fa-arrow-right-from-bracket"></i> Issue Book
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/returns" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/returns')?'active':'' ?>">
                <i class="fas fa-arrow-right-to-bracket"></i> Return Book
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/fines" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/fines')?'active':'' ?>">
                <i class="fas fa-money-bill-wave"></i> Fines
            </a>
        </li>

        <li class="nav-section mt-2">People</li>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/members" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/members')?'active':'' ?>">
                <i class="fas fa-users"></i> Members
            </a>
        </li>

        <li class="nav-section mt-2">Reports</li>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/reports" class="nav-link <?= str_contains($_SERVER['REQUEST_URI'],'/reports')?'active':'' ?>">
                <i class="fas fa-chart-bar"></i> Reports
            </a>
        </li>
        <?php endif; ?>

        <?php if ($role === ROLE_MEMBER): ?>
        <li class="nav-section mt-2">My Account</li>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/issues/memberHistory" class="nav-link">
                <i class="fas fa-history"></i> My Borrowings
            </a>
        </li>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/fines" class="nav-link">
                <i class="fas fa-receipt"></i> My Fines
            </a>
        </li>
        <?php endif; ?>

        <?php if (Auth::isAdmin()): ?>
        <li class="nav-section mt-2">Admin</li>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/settings" class="nav-link">
                <i class="fas fa-cog"></i> Settings
            </a>
        </li>
        <?php endif; ?>

    </ul>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white"
                 style="width:32px;height:32px;font-size:.8rem;">
                <?= strtoupper(substr($username, 0, 1)) ?>
            </div>
            <div>
                <div class="text-white small fw-semibold"><?= htmlspecialchars($username) ?></div>
                <div style="color:rgba(255,255,255,.5);font-size:.7rem;"><?= ucfirst($role) ?></div>
            </div>
        </div>
        <a href="<?= APP_URL ?>/logout" class="btn btn-sm btn-outline-light w-100 mt-2">
            <i class="fas fa-sign-out-alt me-1"></i> Logout
        </a>
    </div>
</nav>

<!-- ── Main content ────────────────────────────────────────── -->
<div id="main-content">
    <!-- Topbar -->
    <div class="top-navbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-light d-md-none" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <h6 class="mb-0 fw-bold"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h6>
        </div>
        <div class="text-muted small">
            <i class="fas fa-calendar-day me-1"></i><?= date('d M Y') ?>
        </div>
    </div>

    <!-- Flash message -->
    <?php if (!empty($_SESSION['flash'])): ?>
    <div class="flash-container">
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible shadow fade show">
            <?= htmlspecialchars($_SESSION['flash']['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php unset($_SESSION['flash']); endif; ?>

    <!-- Page content injected here -->
    <div class="p-4">
