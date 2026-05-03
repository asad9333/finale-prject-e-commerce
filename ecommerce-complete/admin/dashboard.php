<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../includes/functions.php';
require '../includes/db.php';
admin_required();

$page_title = 'Dashboard';
$active = 'dashboard';

// Stats
$stats = [
    'products' => $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    'orders'   => $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'users'    => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'messages' => $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn()
];

// Recent orders
$recent_orders = $pdo->query("
    SELECT o.id, o.total_price, o.status, o.created_at, u.name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC LIMIT 5
")->fetchAll();

// Recent messages
$recent_messages = $pdo->query("
    SELECT name, email, subject, created_at 
    FROM contacts 
    ORDER BY created_at DESC LIMIT 5
")->fetchAll();

include('../includes/admin-header.php');
?>

<div class="row g-4 mb-5">
    <div class="col-xl-3 col-md-6">
        <div class="card text-white shadow" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="bi bi-box-seam fs-1 me-3 opacity-75"></i>
                    <div>
                        <h2 class="mb-0"><?php echo $stats['products']; ?></h2>
                        <small>Total Products</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card text-white shadow" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="bi bi-cart-check fs-1 me-3 opacity-75"></i>
                    <div>
                        <h2 class="mb-0"><?php echo $stats['orders']; ?></h2>
                        <small>Total Orders</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card text-white shadow" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="bi bi-people fs-1 me-3 opacity-75"></i>
                    <div>
                        <h2 class="mb-0"><?php echo $stats['users']; ?></h2>
                        <small>Total Customers</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card text-white shadow" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <i class="bi bi-envelope fs-1 me-3 opacity-75"></i>
                    <div>
                        <h2 class="mb-0"><?php echo $stats['messages']; ?></h2>
                        <small>Contact Messages</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card mb-5">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-cart-check me-2"></i>Recent Orders</h5>
    </div>
    <div class="table-responsive">
        <table class="table mb-0" id="ordersTable">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_orders)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">No orders yet</td></tr>
                <?php else: ?>
                    <?php foreach ($recent_orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo sanitize($order['name']); ?></td>
                            <td><?php echo format_price($order['total_price']); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $order['status'] == 'delivered' ? 'success' : 
                                        ($order['status'] == 'pending' ? 'warning' : 
                                        ($order['status'] == 'cancelled' ? 'danger' : 'info')); 
                                ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Recent Messages -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-envelope me-2"></i>Recent Contact Messages</h5>
    </div>
    <div class="table-responsive">
        <table class="table mb-0" id="messagesTable">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_messages)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">No messages yet</td></tr>
                <?php else: ?>
                    <?php foreach ($recent_messages as $msg): ?>
                        <tr>
                            <td><?php echo sanitize($msg['name']); ?></td>
                            <td><?php echo sanitize($msg['email']); ?></td>
                            <td><?php echo sanitize(substr($msg['subject'], 0, 40)); ?>...</td>
                            <td><?php echo date('M d, Y', strtotime($msg['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- DataTables Fix: Initialize each table separately with unique IDs -->
<script>
$(document).ready(function () {
    if ($.fn.DataTable.isDataTable('#ordersTable')) {
        $('#ordersTable').DataTable().destroy();
    }
    $('#ordersTable').DataTable({
        paging: false,
        searching: false,
        info: false,
        ordering: true,
        columnDefs: [{ orderable: false, targets: '_all' }]
    });

    if ($.fn.DataTable.isDataTable('#messagesTable')) {
        $('#messagesTable').DataTable().destroy();
    }
    $('#messagesTable').DataTable({
        paging: false,
        searching: false,
        info: false,
        ordering: true,
        columnDefs: [{ orderable: false, targets: '_all' }]
    });
});
</script>

<?php include('../includes/admin-footer.php'); ?>