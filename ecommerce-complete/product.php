<?php
session_start();
require 'includes/functions.php';
require 'includes/db.php';

$page_title = 'Product';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: products.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: products.php');
    exit;
}

// Related products same category, exclude self
$rel_sql = "SELECT * FROM products WHERE category = ? AND id != ? ORDER BY RAND() LIMIT 4";
$rel_stmt = $pdo->prepare($rel_sql);
$rel_stmt->execute([$product['category'], $id]);
$related = $rel_stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-lg-6">
        <img src="<?php echo $product['image'] ?: 'https://via.placeholder.com/500x500/eee/999?text=No+Image'; ?>" alt="<?php echo sanitize($product['name']); ?>" class="img-fluid rounded shadow mb-4" style="max-height: 500px; object-fit: cover;">
    </div>
    <div class="col-lg-6">
        <h1><?php echo sanitize($product['name']); ?></h1>
        <h2 class="text-primary mb-3"><?php echo format_price($product['price']); ?></h2>
        <p class="lead mb-4"><?php echo nl2br(sanitize($product['description'])); ?></p>
        
        <div class="mb-4">
            <strong>Category:</strong> <?php echo sanitize($product['category']); ?><br>
            <strong>Stock:</strong> <?php echo $product['stock'] > 0 ? $product['stock'] . ' available' : 'Out of stock'; ?>
        </div>

        <?php if ($product['stock'] > 0): ?>
            <form method="POST" action="cart.php" class="mb-4">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <div class="row align-items-end g-3">
                    <div class="col-auto">
                        <label>Quantity:</label>
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="form-control w-100" style="width: 80px;" required>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary btn-lg">Add to Cart</button>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> This product is currently out of stock.
            </div>
        <?php endif; ?>

        <a href="products.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Products</a>
    </div>
</div>

<!-- Related Products -->
<?php if (!empty($related)): ?>
<section class="mt-5">
    <h3 class="mb-4">Related Products</h3>
    <div class="row g-3">
        <?php foreach ($related as $rel): ?>
            <div class="col-md-3">
                <div class="card product-card h-100">
                    <img src="<?php echo $rel['image'] ?: 'https://via.placeholder.com/250x150'; ?>" class="card-img-top" alt="<?php echo sanitize($rel['name']); ?>">
                    <div class="card-body">
                        <h6><?php echo sanitize($rel['name']); ?></h6>
                        <div class="d-flex justify-content-between">
                            <span><?php echo format_price($rel['price']); ?></span>
                            <a href="product.php?id=<?php echo $rel['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
