<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? sanitize($page_title) : 'Admin Panel'; ?> - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-dark text-white vh-100 p-3" style="width: 250px;">
        <h4 class="mb-4 pb-2 border-bottom">Admin Panel</h4>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link text-white <?php echo $active=='dashboard' ? 'active bg-secondary' : ''; ?>" href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link text-white <?php echo $active=='products' ? 'active bg-secondary' : ''; ?>" href="products.php"><i class="bi bi-box"></i> Products</a></li>
            <li class="nav-item"><a class="nav-link text-white <?php echo $active=='orders' ? 'active bg-secondary' : ''; ?>" href="orders.php"><i class="bi bi-truck"></i> Orders</a></li>
            <li class="nav-item"><a class="nav-link text-white <?php echo $active=='users' ? 'active bg-secondary' : ''; ?>" href="users.php"><i class="bi bi-people"></i> Users</a></li>
            <li class="nav-item"><a class="nav-link text-white <?php echo $active=='admins' ? 'active bg-secondary' : ''; ?>" href="admins.php"><i class="bi bi-person-gear"></i> Admins</a></li>
            <li class="nav-item"><a class="nav-link text-white <?php echo $active=='contacts' ? 'active bg-secondary' : ''; ?>" href="contacts.php"><i class="bi bi-envelope"></i> Contacts</a></li>
            <li class="nav-item mt-auto"><a class="nav-link text-white" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        </ul>
    </div>
    <!-- Main content -->
    <div class="flex-grow-1 p-4">
        <header class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
            <h2><?php echo isset($page_title) ? sanitize($page_title) : ''; ?></h2>
            <div>Welcome, <?php echo sanitize($_SESSION['admin_name'] ?? 'Admin'); ?></div>
        </header>
