<?php
session_start();
require 'includes/functions.php';
require 'includes/db.php';

$page_title = 'Home';

// Get latest 8 products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
$products = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-4">Welcome to E-Shop</h1>
                <p class="lead mb-4">Discover amazing products at unbeatable prices. Fast shipping & secure checkout.</p>
                <a href="products.php" class="btn btn-light btn-lg px-5">Shop Now</a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=500" alt="Shopping" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="mb-5">
    <div class="container">
        <h2 class="text-center mb-5">Featured Products</h2>
        <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <i class="bi bi-shop display-1 text-muted"></i>
                <h4>No products available</h4>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col-md-3">
                        <div class="card product-card h-100 shadow-sm">
                            <img src="<?php echo $product['image'] ?: 'https://via.placeholder.com/300x250/eee/999?text=No+Image'; ?>" class="card-img-top" alt="<?php echo sanitize($product['name']); ?>" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h6 class="card-category text-muted"><?php echo sanitize($product['category']); ?></h6>
                                <h5 class="card-title"><?php echo sanitize($product['name']); ?></h5>
                                <p class="card-text"><?php echo substr(sanitize($product['description'] ?? ''), 0, 100); ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 text-primary"><?php echo format_price($product['price']); ?></span>
                                    <?php if ($product['stock'] > 0): ?>
                                        <form method="POST" action="cart.php" class="d-inline">
                                            <input type="hidden" name="action" value="add">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" class="btn btn-primary btn-sm">Add to Cart</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Out of Stock</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="text-center mt-4">
            <a href="products.php" class="btn btn-outline-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
