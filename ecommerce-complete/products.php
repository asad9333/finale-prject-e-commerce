<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'includes/functions.php';
require 'includes/db.php';

$page_title = 'Products';

// Pagination, search, category
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$where = "WHERE 1=1";
$params = [];

if ($search) {
    $where .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category) {
    $where .= " AND category = ?";
    $params[] = $category;
}

// Count total
$count_sql = "SELECT COUNT(*) FROM products $where";
$total_stmt = $pdo->prepare($count_sql);
$total_stmt->execute($params);
$total = $total_stmt->fetchColumn();
$total_pages = ceil($total / $limit);

// Fetch products — LIMIT/OFFSET directly cast to int (PDO fix)
$sql = "SELECT * FROM products $where ORDER BY created_at DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories
$cat_stmt = $pdo->query("SELECT DISTINCT category FROM products WHERE category != '' ORDER BY category");
$categories = $cat_stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<!-- Search & Filter -->
<div class="row mb-4">
    <div class="col-md-5">
        <form method="GET" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Search products..." value="<?php echo sanitize($search); ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>
    <div class="col-md-7">
        <div class="d-flex justify-content-end">
            <form method="GET">
                <?php if ($search): ?>
                    <input type="hidden" name="search" value="<?php echo sanitize($search); ?>">
                <?php endif; ?>
                <select class="form-select w-auto me-2" onchange="this.form.submit()" name="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo sanitize($cat['category']); ?>" <?php echo $category == $cat['category'] ? 'selected' : ''; ?>>
                            <?php echo sanitize($cat['category']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
            <?php if ($search || $category): ?>
                <a href="products.php" class="btn btn-outline-secondary">Clear</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Products Grid -->
<div class="row g-4" id="product-grid">
    <?php if (empty($products)): ?>
        <div class="col-12 text-center py-5">
            <i class="bi bi-search display-1 text-muted"></i>
            <h4>No products found</h4>
            <p class="text-muted">Try different search or category</p>
        </div>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100 shadow-sm overflow-hidden">
                    <img src="<?php echo $product['image'] ?: 'https://via.placeholder.com/300x200/ddd/888?text=No+Image'; ?>"
                         class="card-img-top"
                         alt="<?php echo sanitize($product['name']); ?>"
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted"><?php echo sanitize($product['category']); ?></small>
                        <h6 class="card-title mt-1"><?php echo sanitize($product['name']); ?></h6>
                        <p class="flex-grow-1"><?php echo substr(sanitize($product['description'] ?? ''), 0, 80); ?>...</p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 mb-0 text-primary"><?php echo format_price($product['price']); ?></span>
                                <?php if ($product['stock'] > 0): ?>
                                    <form method="POST" action="cart.php" class="d-inline">
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" class="btn btn-primary btn-sm">Add to Cart</button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-danger">Out of Stock</span>
                                <?php endif; ?>
                            </div>
                            <small class="text-success">Stock: <?php echo $product['stock']; ?></small>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
<div class="d-flex justify-content-center mt-5">
    <nav>
        <ul class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>