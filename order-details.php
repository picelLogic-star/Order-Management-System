<?php
require_once 'includes/header.php';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    setFlash('success', 'Order status updated.');
}

$order = $conn->query("SELECT * FROM orders WHERE id = $id")->fetch_assoc();
if (!$order) { header("Location: orders.php"); exit; }

$items = $conn->query("SELECT oi.*, p.name, p.sku FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $id");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="orders.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Back to Orders</a>
        <h4 class="fw-bold mt-1 mb-0">Order <?= e($order['order_number']) ?></h4>
    </div>
    <form method="POST" class="d-flex gap-2">
        <select name="status" class="form-select form-select-sm">
            <?php foreach (['Pending', 'Processing', 'Completed', 'Cancelled'] as $st): ?>
                <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-sm btn-teal">Update</button>
    </form>
</div>

<div class="content-card">
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="text-muted small">Billed To:</div>
            <h6 class="fw-bold mb-0"><?= e($order['customer_name']) ?></h6>
            <div class="small text-muted"><?= e($order['customer_email']) ?></div>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="text-muted small">Order Date: <?= date('F d, Y', strtotime($order['created_at'])) ?></div>
            <div class="mt-1"><?= statusBadge($order['status']) ?></div>
        </div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Product</th>
                <th>Unit Price</th>
                <th>Qty</th>
                <th class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($it = $items->fetch_assoc()): ?>
            <tr>
                <td class="text-teal fw-semibold"><?= e($it['sku']) ?></td>
                <td><?= e($it['name']) ?></td>
                <td><?= pkr($it['unit_price']) ?></td>
                <td><?= $it['quantity'] ?></td>
                <td class="text-end fw-semibold"><?= pkr($it['unit_price'] * $it['quantity']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">Grand Total:</th>
                <th class="text-end fs-5 text-teal"><?= pkr($order['total_amount']) ?></th>
            </tr>
        </tfoot>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>