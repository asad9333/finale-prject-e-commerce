<?php
session_start();
require 'includes/functions.php';
require 'includes/db.php';

$page_title = 'Checkout';

$cart = get_cart();
if (empty($cart)) {
    header('Location: cart.php');
    exit;
}
$total = get_cart_total();

$error = '';
$success = '';

if ($_POST) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);

    if (empty($name) || empty($email) || empty($phone) || empty($address) || !validate_email($email)) {
        $error = 'Please fill all fields correctly.';
    } else {
        // Insert user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $address]);
        $user_id = $pdo->lastInsertId();

        // Insert order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, shipping_address) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $total, $address]);
        $order_id = $pdo->lastInsertId();

        // Insert order items
        foreach ($cart as $product_id => $quantity) {
            $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $price = $stmt->fetch()['price'];

            $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $item_stmt->execute([$order_id, $product_id, $quantity, $price]);
        }

        clear_cart();
        $success = "Order placed successfully! Order ID: #$order_id";
        // Redirect to success
        header('Location: order-success.php?order_id=' . $order_id);
        exit;
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <h2>Billing & Shipping</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" required value="<?php echo $_POST['name'] ?? ''; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required value="<?php echo $_POST['email'] ?? ''; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="tel" name="phone" class="form-control" required value="<?php echo $_POST['phone'] ?? ''; ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Shipping Address</label>
                    <textarea name="address" class="form-control" rows="3" required><?php echo $_POST['address'] ?? ''; ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Place Order</button>
            <a href="cart.php" class="btn btn-secondary">Back to Cart</a>
        </form>
    </div>
    <div class="col-lg-4">
        <div class="card sticky-top" style="top:20px;">
            <div class="card-header">
                <h5>Order Summary</h5>
            </div>
            <div class="card-body">
                <?php foreach ($cart as $id => $qty): 
                    $stmt = $pdo->prepare("SELECT name, price FROM products WHERE id = ?");
                    $stmt->execute([$id]);
                    $p = $stmt->fetch();
                ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><?php echo sanitize($p['name']); ?> (x<?php echo $qty; ?>)</span>
                        <span><?php echo format_price($p['price'] * $qty); ?></span>
                    </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between h5 mb-0">
                    <span>Total:</span>
                    <span><?php echo format_price($total); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
