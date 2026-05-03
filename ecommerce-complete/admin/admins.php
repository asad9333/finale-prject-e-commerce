<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../includes/functions.php';
require '../includes/db.php';
admin_required();

$page_title = 'Manage Admins';
$active = 'admins';

$error = '';
$success = '';

// Handle add
if (isset($_POST['add_admin'])) {
    $name     = sanitize($_POST['name']);
    $email    = sanitize($_POST['email']);
    $password = hash_password($_POST['password']);

    // Check duplicate email
    $check = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetch()) {
        $error = 'This email already exists!';
    } else {
        $stmt = $pdo->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $password]);
        $success = 'Admin added successfully!';
    }
}

// Handle delete (not self)
if (isset($_POST['delete_admin'])) {
    $id = (int)$_POST['id'];
    if ($id != $_SESSION['admin_id']) {
        $pdo->prepare("DELETE FROM admins WHERE id = ?")->execute([$id]);
        header('Location: admins.php');
        exit;
    }
}

$admins = $pdo->query("SELECT * FROM admins ORDER BY created_at DESC")->fetchAll();

include('../includes/admin-header.php');
?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Add Admin Modal -->
<div class="modal fade" id="addAdminModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-shield-plus me-2"></i>Add New Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                        <small class="text-muted">Minimum 6 characters</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="add_admin" value="1">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Add Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Admins Table -->
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
        <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Admin Accounts (<?php echo count($admins); ?>)</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal">
            <i class="bi bi-plus-lg me-1"></i>Add Admin
        </button>
    </div>
    <div class="table-responsive">
        <table class="table datatable mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($admins)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No admins found</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td><strong><?php echo $admin['id']; ?></strong></td>
                            <td><?php echo sanitize($admin['name']); ?></td>
                            <td><?php echo sanitize($admin['email']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($admin['created_at'])); ?></td>
                            <td>
                                <?php if ($admin['id'] != $_SESSION['admin_id']): ?>
                                    <form method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this admin?')">
                                        <input type="hidden" name="id" value="<?php echo $admin['id']; ?>">
                                        <input type="hidden" name="delete_admin" value="1">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-success px-3 py-2">
                                        <i class="bi bi-person-check me-1"></i>You
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/admin-footer.php'); ?>