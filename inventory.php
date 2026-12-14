<?php
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['adjust_qty'])) {
    $pid = (int)$_POST['product_id'];
    $qty = (int)$_POST['adjust_qty'];
    $stmt = $conn->prepare("UPDATE products SET stock = GREATEST(0, stock + ?) WHERE id = ?");
    $stmt->bind_param("ii", $qty, $pid);
    $stmt->execute();
    setFlash('success', 'Stock level updated.');
    header("Location: inventory.php");
    exit;
}

$items = $conn->query("SELECT * FROM products ORDER BY stock ASC");
?>

<div class="mb-4">
    <h4 class="fw-bold mb-0">Live Inventory Control</h4>
    <p class="text-muted small mb-0">Quickly restock or adjust warehouse quantities</p>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Item</th>
                    <th>Unit Value</th>
                    <th>Total Valuation</th>
                    <th>Stock Status</th>
                    <th>Quick Restock</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $items->fetch_assoc()): ?>
                <tr>
                    <td class="fw-semibold text-teal"><?= e($item['sku']) ?></td>
                    <td class="fw-medium"><?= e($item['name']) ?></td>
                   <td><?= pkr($item['price']) ?></td>
<td class="fw-semibold"><?= pkr($item['price'] * $item['stock']) ?></td>
                    <td>
                        <?php if ($item['stock'] < 10): ?>
                            <span class="status-badge badge-soft-danger">Low (<?= $item['stock'] ?>)</span>
                        <?php else: ?>
                            <span class="status-badge badge-soft-success">Healthy (<?= $item['stock'] ?>)</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="POST" class="d-flex gap-1" style="max-width: 170px;">
                            <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                            <input type="number" name="adjust_qty" class="form-control form-control-sm" placeholder="+/- qty" required>
                            <button type="submit" class="btn btn-sm btn-teal">Apply</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>