<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
requireLogin();
$current_page = basename($_SERVER['PHP_SELF']);
$user_role =$_SESSION['user_role'] ?? 'Employee';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAILY — Order & Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<aside class="sidebar d-flex flex-column justify-content-between">
    <div>
        <a href="dashboard.php" class="brand-logo px-2 mb-4 d-flex">
            <i class="bi bi-disc-fill fs-3 text-teal"></i>
            <span>DAILY</span>
        </a>

        <div class="text-uppercase text-muted fw-bold px-3 mb-2" style="font-size: 0.72rem; letter-spacing: 0.8px;">Main Menu</div>
        <nav>
            <a href="dashboard.php" class="nav-link-custom <?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a href="orders.php" class="nav-link-custom <?= in_array($current_page, ['orders.php', 'new-order.php', 'order-details.php']) ? 'active' : '' ?>">
                <i class="bi bi-bag-check-fill"></i> Orders
            </a>
            <a href="products.php" class="nav-link-custom <?= in_array($current_page, ['products.php', 'product-add.php', 'product-edit.php']) ? 'active' : '' ?>">
                <i class="bi bi-box-seam-fill"></i> Products
            </a>
            <a href="inventory.php" class="nav-link-custom <?= $current_page == 'inventory.php' ? 'active' : '' ?>">
                <i class="bi bi-clipboard-data-fill"></i> Inventory
            </a>

            <?php if (isAdmin()): ?>
                <div class="text-uppercase text-muted fw-bold px-3 mt-3 mb-2" style="font-size: 0.72rem; letter-spacing: 0.8px;">Admin Controls</div>
                <a href="employees.php" class="nav-link-custom <?= in_array($current_page, ['employees.php', 'employee-add.php', 'employee-edit.php']) ? 'active' : '' ?>">
                    <i class="bi bi-people-fill"></i> Employees
                </a>
                <a href="reports.php" class="nav-link-custom <?= $current_page == 'reports.php' ? 'active' : '' ?>">
                    <i class="bi bi-bar-chart-line-fill"></i> Reports
                </a>
            <?php endif; ?>
        </nav>
    </div>

    <div class="border-top pt-3">
        <a href="profile.php" class="nav-link-custom <?= $current_page == 'profile.php' ? 'active' : '' ?>">
            <i class="bi bi-person-circle"></i>
            <div class="d-flex flex-column">
                <span class="lh-1"><?= e($_SESSION['user_name']) ?></span>
                <small class="mt-1 badge <?= isAdmin() ? 'bg-dark' : 'bg-secondary' ?>" style="width: fit-content; font-size: 0.65rem;">
                    <?= e($user_role) ?>
                </small>
            </div>
        </a>
        <a href="logout.php" class="nav-link-custom text-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</aside>

<main class="main-content">
    <?php displayFlash(); ?>