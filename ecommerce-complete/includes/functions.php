<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sanitize output
function sanitize($string) {
    return htmlspecialchars(trim($string), ENT_QUOTES, 'UTF-8');
}

// Format price
function format_price($price) {
    return '$' . number_format($price, 2);
}

// Cart functions using $_SESSION['cart']
function get_cart() {
    return isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
}

function add_to_cart($product_id, $quantity = 1) {
    $cart = get_cart();
    $cart[$product_id] = ($cart[$product_id] ?? 0) + $quantity;
    $_SESSION['cart'] = $cart;
}

function update_cart($product_id, $quantity) {
    $cart = get_cart();
    if ($quantity <= 0) {
        unset($cart[$product_id]);
    } else {
        $cart[$product_id] = $quantity;
    }
    $_SESSION['cart'] = $cart;
}

function get_cart_total() {
    $total = 0;
    $cart = get_cart();
    foreach ($cart as $id => $qty) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        if ($product) {
            $total += $product['price'] * $qty;
        }
    }
    return $total;
}

function clear_cart() {
    unset($_SESSION['cart']);
}

function get_cart_count() {
    return array_sum(get_cart());
}

// Admin session check
function admin_required() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Simple validation
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Password hash/verify
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}
?>