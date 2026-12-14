<?php
require_once 'includes/header.php';

$ord_res  = $conn->query("SELECT COUNT(*) AS val FROM orders")->fetch_assoc();
$comp_res = $conn->query("SELECT COUNT(*) AS val FROM orders WHERE status = 'Completed'")->fetch_assoc();
$rev_res  = $conn->query("SELECT COALESCE(SUM(total_amount),0) AS val FROM orders WHERE status != 'Cancelled'")->fetch_assoc();
$low_res  = $conn->query("SELECT COUNT(*) AS val FROM products WHERE stock < 10")->fetch_assoc();
$prod_res = $conn->query("SELECT COUNT(*) AS val FROM products")->fetch_assoc();
$emp_res  = $conn->query("SELECT COUNT(*) AS val FROM employees WHERE status = 'Active'")->fetch_assoc();

$recent_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
$top_products  = $conn->query("SELECT * FROM products ORDER BY stock ASC LIMIT 4");
?>

<div class="hero-banner mb-4">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <span class="badge bg-white bg-opacity-15 text-white mb-2 px-3 py-1 rounded-pill">
                <?= isAdmin() ? 'Admin Command Center' : 'Employee Operations Desk' ?>
            </span>
            <h2 class="fw-bold text-white mb-2">Welcome back, <?= e($_SESSION['user_name']) ?>!</h2>
            <p class="text-white text-opacity-75 mb-3">
                <?= isAdmin()
                    ? 'Full administrative access to orders, revenue analytics, warehouse inventory, and team management.'
                    : 'Process customer orders, monitor warehouse stock alerts, and update daily fulfillment tasks.' ?>
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="new-order.php" class="btn btn-light text-teal fw-semibold px-4">+ Create New Order</a>
                <a href="products.php" class="btn btn-outline-light fw-semibold px-4">Browse Catalog</a>
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-flex justify-content-end">
            <img src="assets/images/hero-banner.svg" alt="Dashboard Illustration" class="img-fluid">
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Total Orders</div>
                    <h3 class="fw-bold mb-0 mt-1"><?= $ord_res['val'] ?></h3>
                </div>
                <div class="stat-icon"><i class="bi bi-bag-check"></i></div>
            </div>
        </div>
    </div>

    <?php if (isAdmin()): ?>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">Gross Revenue</div>
                        <h3 class="fw-bold mb-0 mt-1"><?= pkr($rev_res['val']) ?></h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-currency-dollar"></i></div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">Completed Orders</div>
                        <h3 class="fw-bold mb-0 mt-1 text-success"><?= $comp_res['val'] ?></h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Low Stock Alerts</div>
                    <h3 class="fw-bold mb-0 mt-1 text-danger"><?= $low_res['val'] ?></h3>
                </div>
                <div class="stat-icon text-danger bg-danger bg-opacity-10"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
        </div>
    </div>

    <?php if (isAdmin()): ?>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">Active Staff</div>
                        <h3 class="fw-bold mb-0 mt-1"><?= $emp_res['val'] ?></h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold">Catalog Items</div>
                        <h3 class="fw-bold mb-0 mt-1"><?= $prod_res['val'] ?></h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Recent Orders</h5>
                <a href="orders.php" class="small text-teal fw-semibold text-decoration-none">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $recent_orders->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-semibold text-teal"><?= e($row['order_number']) ?></td>
                            <td><?= e($row['customer_name']) ?></td>
                            <td class="fw-semibold"><?= pkr($row['total_amount']) ?></td>
                            <td><?= statusBadge($row['status']) ?></td>
                            <td><a href="order-details.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light">Details</a></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Stock Priority</h5>
                <a href="inventory.php" class="small text-teal fw-semibold text-decoration-none">Manage</a>
            </div>
            <?php while ($prod = $top_products->fetch_assoc()): ?>
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <div>
                    <div class="fw-semibold small"><?= e($prod['name']) ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;">SKU: <?= e($prod['sku']) ?></div>
                </div>
                <span class="badge <?= $prod['stock'] < 10 ? 'bg-danger' : 'bg-success' ?> rounded-pill">
                    <?= $prod['stock'] ?> left
                </span>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>