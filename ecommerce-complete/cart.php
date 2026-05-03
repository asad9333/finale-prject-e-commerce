<?php
session_start();
require 'includes/functions.php';
require 'includes/db.php';

$page_title = 'Shopping Cart';

// Handle POST actions
if ($_POST['action'] ?? '') {
    if ($_POST['action'] == 'add') {
        add_to_cart((int)$_POST['product_id'], (int)($_POST['quantity'] ?? 1));
    } elseif ($_POST['action'] == 'update') {
        update_cart((int)$_POST['product_id'], (int)$_POST['quantity']);
    } elseif ($_POST['action'] == 'remove') {
        $cart = get_cart();
        unset($cart[(int)$_POST['product_id']]);
        $_SESSION['cart'] = $cart;
    }
    header('Location: cart.php');
    exit;
}

$cart = get_cart();
$total = get_cart_total();
?>

<?php include 'includes/header.php'; ?>

<?php if (empty($cart)): ?>
<div class="alert alert-info text-center py-5">
    <i class="bi bi-cart-x display-1 mb-3"></i>
    <h3>Your cart is empty</h3>
    <p class="lead">Add some products to get started!</p>
    <a href="products.php" class="btn btn-primary btn-lg">Continue Shopping</a>
</div>
<?php else: ?>
<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cart as $id => $qty): 
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$id]);
                $product = $stmt->fetch();
                if (!$product) continue;
                $subtotal = $product['price'] * $qty;
            ?>
            <tr>
                <td><img src="<?php echo $product['image'] ?: 'https://via.placeholder.com/80'; ?>" alt="<?php echo sanitize($product['name']); ?>" class="cart-item-img rounded"></td>
                <td>
                    <h6><?php echo sanitize($product['name']); ?></h6>
                    <small><?php echo sanitize($product['category']); ?></small>
                </td>
                <td><?php echo format_price($product['price']); ?></td>
                <td>
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                        <input type="number" name="quantity" value="<?php echo $qty; ?>" min="0" class="form-control w-75 d-inline update-qty" style="width:80px">
                    </form>
                </td>
                <td><?php echo format_price($subtotal); ?></td>
                <td>
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                        <button type="submit" class="btn btn-sm btn-danger delete-btn">Remove</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot class="table-light">
            <tr>
                <td colspan="4"><strong>Total</strong></td>
                <td colspan="2"><strong><?php echo format_price($total); ?></strong></td>
            </tr>
        </tfoot>
    </table>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <a href="products.php" class="btn btn-secondary">Continue Shopping</a>
    </div>
    <div class="col-md-6 text-end">
        <a href="checkout.php" class="btn btn-success btn-lg">Proceed to Checkout</a>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
