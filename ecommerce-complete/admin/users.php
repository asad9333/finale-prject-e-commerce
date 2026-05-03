<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../includes/functions.php';
require '../includes/db.php';
admin_required();

$page_title = 'Customers';
$active = 'users';

$users = $pdo->query("
    SELECT u.*, COUNT(o.id) as order_count 
    FROM users u 
    LEFT JOIN orders o ON u.id = o.user_id 
    GROUP BY u.id 
    HAVING order_count > 0 
    ORDER BY u.created_at DESC
")->fetchAll();

include('../includes/admin-header.php');
?>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
        <h5 class="mb-0"><i class="bi bi-people me-2"></i>Customers (<?php echo count($users); ?> with orders)</h5>
    </div>
    <div class="table-responsive">
        <table class="table mb-0" id="customersTable">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Total Orders</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No customers yet</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><strong><?php echo $user['id']; ?></strong></td>
                            <td><?php echo sanitize($user['name']); ?></td>
                            <td><?php echo sanitize($user['email']); ?></td>
                            <td><?php echo sanitize($user['phone'] ?? 'N/A'); ?></td>
                            <td><span class="badge bg-primary"><?php echo $user['order_count']; ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function () {
    if ($.fn.DataTable.isDataTable('#customersTable')) {
        $('#customersTable').DataTable().destroy();
    }
    $('#customersTable').DataTable({
        paging: true,
        searching: true,
        info: true,
        ordering: true,
        pageLength: 10,
        language: {
            search: "Search Customers:"
        }
    });
});
</script>

<?php include('../includes/admin-footer.php'); ?>