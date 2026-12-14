<?php
require_once 'includes/header.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sku = trim($_POST['sku']);
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];

    $stmt = $conn->prepare("INSERT INTO products (sku, name, category, price, stock) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdi", $sku, $name, $category, $price, $stock);
    if ($stmt->execute()) {
        setFlash('success', 'Product added successfully.');
        header("Location: products.php");
        exit;
    } else {
        setFlash('danger', 'Error: SKU already exists.');
    }
}
?>

<div class="mb-4">
    <a href="products.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Back to Products</a>
    <h4 class="fw-bold mt-1">Add New Product</h4>
</div>

<div class="content-card" style="max-width: 650px;">
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold small">SKU Code</label>
                <input type="text" name="sku" class="form-control" placeholder="e.g. PRD-1007" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Category</label>
                <input type="text" name="category" class="form-control" placeholder="e.g. Electronics" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold small">Product Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Unit Price (PKR)</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Initial Stock</label>
                <input type="number" name="stock" class="form-control" required>
            </div>
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-teal px-4">Save Product</button>
            </div>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>