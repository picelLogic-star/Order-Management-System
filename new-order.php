<?php
require_once 'includes/header.php';
$products = $conn->query("SELECT * FROM products WHERE stock > 0 ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name']);
    $customer_email = trim($_POST['customer_email']);
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    $prod = $conn->query("SELECT * FROM products WHERE id = $product_id")->fetch_assoc();

    if ($prod && $prod['stock'] >= $quantity && $quantity > 0) {
        $total = $prod['price'] * $quantity;
        $order_num = 'ORD-' . date('Y') . '-' . rand(100, 999);

        $stmt = $conn->prepare("INSERT INTO orders (order_number, customer_name, customer_email, total_amount, status) VALUES (?, ?, ?, ?, 'Processing')");
        $stmt->bind_param("sssd", $order_num, $customer_name, $customer_email, $total);
        $stmt->execute();
        $order_id = $stmt->insert_id;

        $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
        $item_stmt->bind_param("iiid", $order_id, $product_id, $quantity, $prod['price']);
        $item_stmt->execute();

        $conn->query("UPDATE products SET stock = stock - $quantity WHERE id = $product_id");

        setFlash('success', "Order {$order_num} created and stock updated.");
        header("Location: orders.php");
        exit;
    } else {
        setFlash('danger', 'Insufficient stock for the selected quantity.');
    }
}
?>

<div class="mb-4">
    <a href="orders.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Back to Orders</a>
    <h4 class="fw-bold mt-1">Create New Order</h4>
</div>

<div class="content-card" style="max-width: 650px;">
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Customer / Company Name</label>
                <input type="text" name="customer_name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Customer Email</label>
                <input type="email" name="customer_email" class="form-control" required>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold small">Select Product</label>
                <select name="product_id" id="orderProductSelect" class="form-select" required>
                    <option value="" data-price="0" data-stock="1">-- Choose available item --</option>
                    <?php while ($p = $products->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>" data-stock="<?= $p['stock'] ?>">
             <?= e($p['name']) ?> (<?= pkr($p['price']) ?> — <?= $p['stock'] ?> in stock)
            </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Quantity</label>
                <input type="number" name="quantity" id="orderQtyInput" min="1" value="1" class="form-control" required>
            </div>
            <div class="col-12">
                <div class="p-3 bg-light rounded-3 d-flex justify-content-between align-items-center">
                    <span class="fw-semibold text-muted small">Estimated Order Total:</span>
                   <span class="fs-5 fw-bold text-teal" id="liveOrderTotal">PKR 0.00</span>
                </div>
            </div>
            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-teal px-4">Submit Order</button>
            </div>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>