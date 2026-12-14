<?php
require_once 'includes/header.php';
$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Orders</h4>
        <p class="text-muted small mb-0">Track customer orders and fulfillment status</p>
    </div>
    <a href="new-order.php" class="btn btn-teal">+ Create New Order</a>
</div>

<div class="content-card">
    <div class="mb-3" style="max-width: 340px;">
        <input type="text" id="liveTableSearch" class="form-control" placeholder="Filter orders by number or customer...">
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($o = $orders->fetch_assoc()): ?>
                <tr>
                    <td class="fw-bold text-teal"><?= e($o['order_number']) ?></td>
                    <td>
                        <div class="fw-semibold"><?= e($o['customer_name']) ?></div>
                        <div class="small text-muted"><?= e($o['customer_email']) ?></div>
                    </td>
                    <td class="small text-muted"><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
                    <td class="fw-bold"><?= pkr($o['total_amount']) ?></td>
                    <td><?= statusBadge($o['status']) ?></td>
                    <td class="text-end">
                        <a href="order-details.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-dark">View Invoice</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>