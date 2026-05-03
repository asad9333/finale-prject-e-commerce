<?php
session_start();
require 'includes/functions.php';
require 'includes/db.php';

$page_title = 'Order Success';

$order_id = (int)($_GET['order_id'] ?? 0);
if ($order_id <= 0) {
    header('Location: index.php');
    exit;
}

// Fetch order summary
$stmt = $pdo->prepare("SELECT o.*, u.name, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6 text-center py-5">
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill display-1 text-success mb-4 d-block"></i>
            <h1>Thank You!</h1>
            <h3 class="mb-4">Your order has been placed successfully</h3>
            <div class="bg-light p-4 rounded mb-4">
                <h5>Order #<?php echo $order_id; ?></h5>
                <p><strong>Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></p>
                <p><strong>Total:</strong> <?php echo format_price($order['total_price']); ?></p>
                <p><strong>Shipping to:</strong> <?php echo sanitize($order['name']); ?> (<?php echo sanitize($order['email']); ?>)</p>
                <p><strong>Status:</strong> <span class="badge bg-warning"><?php echo ucfirst($order['status']); ?></span></p>
            </div>
            <p class="lead">We'll send a confirmation email shortly. Track your order in your account or contact us if you have questions.</p>
            <a href="index.php" class="btn btn-primary btn-lg me-2">Continue Shopping</a>
            <a href="products.php" class="btn btn-outline-primary btn-lg">View Products</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
