<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../includes/functions.php';
require '../includes/db.php';
admin_required();

$page_title = 'Orders';
$active = 'orders';

// Handle status update
if (isset($_POST['update_status'])) {
    $id     = (int)$_POST['id'];
    $status = sanitize($_POST['status']);
    $stmt   = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    header('Location: orders.php');
    exit;
}

$stmt = $pdo->query("
    SELECT o.*, u.name as user_name 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll();

include('../includes/admin-header.php');
?>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
        <h5 class="mb-0"><i class="bi bi-cart-check me-2"></i>All Orders (<?php echo count($orders); ?>)</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="ordersTable">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Shipping Address</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox display-6 d-block mb-2"></i>
                            No orders yet
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                            <td><?php echo sanitize($order['user_name'] ?? 'Guest'); ?></td>
                            <td><?php echo format_price($order['total_price']); ?></td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="id" value="<?php echo $order['id']; ?>">
                                    <input type="hidden" name="update_status" value="1">
                                    <select name="status" class="form-select form-select-sm" style="min-width:130px;" onchange="this.form.submit()">
                                        <option value="pending"    <?php echo $order['status']=='pending'    ? 'selected':''; ?>>⏳ Pending</option>
                                        <option value="processing" <?php echo $order['status']=='processing' ? 'selected':''; ?>>⚙️ Processing</option>
                                        <option value="shipped"    <?php echo $order['status']=='shipped'    ? 'selected':''; ?>>🚚 Shipped</option>
                                        <option value="delivered"  <?php echo $order['status']=='delivered'  ? 'selected':''; ?>>✅ Delivered</option>
                                        <option value="cancelled"  <?php echo $order['status']=='cancelled'  ? 'selected':''; ?>>❌ Cancelled</option>
                                    </select>
                                </form>
                            </td>
                            <td><small class="text-muted"><?php echo substr(sanitize($order['shipping_address'] ?? 'N/A'), 0, 40); ?>...</small></td>
                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            <td>
                                <a href="order-items.php?order_id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    <?php if (!empty($orders)): ?>
    $('#ordersTable').DataTable({
        responsive: true,
        pageLength: 25,
        columnDefs: [
            { orderable: false, targets: [3, 6] }
        ]
    });
    <?php endif; ?>
});
</script>

<?php include('../includes/admin-footer.php'); ?>