<?php
session_start();
require '../includes/functions.php';
require '../includes/db.php';
admin_required();

$page_title = 'Order Items';
$active = 'orders';

$order_id = (int)($_GET['order_id'] ?? 0);
if ($order_id <= 0) {
    header('Location: orders.php');
    exit;
}

$order_stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$order_stmt->execute([$order_id]);
$order = $order_stmt->fetch();

if (!$order) {
    header('Location: orders.php');
    exit;
}

$items = $pdo->query("
    SELECT oi.*, p.name, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = $order_id
")->fetchAll();
?>

<?php include 'admin-header.php'; ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Order #<?php echo $order_id; ?> Details</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Total:</strong> <?php echo format_price($order['total_price']); ?> | 
                    <strong>Status:</strong> <span class="badge bg-info"><?php echo ucfirst($order['status']); ?></span> | 
                    <strong>Date:</strong> <?php echo date('M d Y H:i', strtotime($order['created_at'])); ?>
                </div>
                <div class="mb-3">
                    <strong>Shipping Address:</strong><br>
                    <?php echo nl2br(sanitize($order['shipping_address'])); ?>
                </div>
                <a href="orders.php" class="btn btn-secondary mb-3">Back to Orders</a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Order Items (<?php echo count($items); ?>)</h5>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?php echo sanitize($item['name']); ?></td>
                        <td><img src="../<?php echo $item['image'] ?: 'https://via.placeholder.com/60'; ?>" class="img-thumbnail"></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo format_price($item['price']); ?></td>
                        <td><?php echo format_price($item['price'] * $item['quantity']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
