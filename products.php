<?php
require_once 'includes/header.php';
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Product Catalog</h4>
        <p class="text-muted small mb-0">Manage SKUs, pricing, and product categories</p>
    </div>
    <?php if (isAdmin()): ?>
        <a href="product-add.php" class="btn btn-teal">+ Add Product</a>
    <?php endif; ?>
</div>

<div class="content-card">
    <div class="mb-3" style="max-width: 340px;">
        <input type="text" id="liveTableSearch" class="form-control" placeholder="Instant search by SKU, name, or category...">
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <?php if (isAdmin()): ?>
                        <th class="text-end">Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = $products->fetch_assoc()): ?>
                <tr>
                    <td class="fw-semibold text-teal"><?= e($p['sku']) ?></td>
                    <td class="fw-medium"><?= e($p['name']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= e($p['category']) ?></span></td>
                    <td class="fw-semibold"><?= pkr($p['price']) ?></td>
                    <td>
                        <span class="fw-bold <?= $p['stock'] < 10 ? 'text-danger' : 'text-success' ?>">
                            <?= $p['stock'] ?> units
                        </span>
                    </td>
                    <?php if (isAdmin()): ?>
                        <td class="text-end">
                            <a href="product-edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <a href="product-delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')"><i class="bi bi-trash"></i></a>
                        </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>