<?php
require_once 'includes/header.php';
requireAdmin();

$cat_stats = $conn->query("SELECT category, COUNT(*) as items, SUM(stock) as units, SUM(price * stock) as valuation FROM products GROUP BY category");
$status_stats = $conn->query("SELECT status, COUNT(*) as count, SUM(total_amount) as total FROM orders GROUP BY status");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Analytics & Reports</h4>
        <p class="text-muted small mb-0">Inventory valuation and order revenue breakdown</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-dark btn-sm"><i class="bi bi-printer me-1"></i> Print Report</button>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="content-card">
            <h5 class="fw-bold mb-3">Inventory Valuation by Category</h5>
            <table class="table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>SKUs</th>
                        <th>Units</th>
                        <th class="text-end">Total Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($c = $cat_stats->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($c['category']) ?></td>
                        <td><?= $c['items'] ?></td>
                        <td><?= $c['units'] ?></td>
                        <td class="text-end fw-bold text-teal"><?= pkr($c['valuation']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="content-card">
            <h5 class="fw-bold mb-3">Orders by Fulfillment Status</h5>
            <table class="table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Order Count</th>
                        <th class="text-end">Revenue Volume</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($s = $status_stats->fetch_assoc()): ?>
                    <tr>
                        <td><?= statusBadge($s['status']) ?></td>
                        <td><?= $s['count'] ?></td>
                        <td class="text-end fw-bold"><?= pkr($s['total']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>