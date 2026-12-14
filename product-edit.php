<?php
require_once 'includes/header.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
if (!$product) { header("Location: products.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sku = trim($_POST['sku']);
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];

    $stmt = $conn->prepare("UPDATE products SET sku=?, name=?, category=?, price=?, stock=? WHERE id=?");
    $stmt->bind_param("sssdii", $sku, $name, $category, $price, $stock, $id);
    $stmt->execute();
    setFlash('success', 'Product updated.');
    header("Location: products.php");
    exit;
}
?>

<div class="mb-4">
    <a href="products.php" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Back to Products</a>
    <h4 class="fw-bold mt-1">Edit Product</h4>
</div>

<div class="content-card" style="max-width: 650px;">
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold small">SKU Code</label>
                <input type="text" name="sku" class="form-control" value="<?= e($product['sku']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Category</label>
                <input type="text" name="category" class="form-control" value="<?= e($product['category']) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold small">Product Name</label>
                <input type="text" name="name" class="form-control" value="<?= e($product['name']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Unit Price (PKR)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= e($product['price']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Current Stock</label>
                <input type="number" name="stock" class="form-control" value="<?= e($product['stock']) ?>" required>
            </div>
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-teal px-4">Update Product</button>
            </div>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>