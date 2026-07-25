<?php
// Admin session guard
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}
$admin_name = $_SESSION['admin_name'] ?? 'Admin';
$page_title = $page_title ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> — PG Life Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/admin/css/admin.css">
</head>
<body>

<!-- Sidebar -->
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <h4><i class="fa-solid fa-house-chimney-window me-2" style="color:#0066ff;"></i>PG Life</h4>
        <span>Admin Control Panel</span>
    </div>

    <ul class="sidebar-nav">
        <li><a href="/admin/dashboard.php" class="<?php echo ($page_title==='Dashboard')?'active':''; ?>">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a></li>
        <li><a href="/admin/properties.php" class="<?php echo ($page_title==='Properties')?'active':''; ?>">
            <i class="fa-solid fa-building"></i> Properties
        </a></li>
        <li><a href="/admin/add_property.php" class="<?php echo ($page_title==='Add Property')?'active':''; ?>">
            <i class="fa-solid fa-circle-plus"></i> Add Property
        </a></li>
        <li><a href="/admin/cities.php" class="<?php echo ($page_title==='Cities')?'active':''; ?>">
            <i class="fa-solid fa-city"></i> Cities
        </a></li>
        <li><a href="/admin/bookings.php" class="<?php echo ($page_title==='Bookings')?'active':''; ?>">
            <i class="fa-solid fa-calendar-check"></i> Bookings
        </a></li>
        <li><a href="/admin/users.php" class="<?php echo ($page_title==='Users')?'active':''; ?>">
            <i class="fa-solid fa-users"></i> Users
        </a></li>
        <li><a href="/admin/testimonials.php" class="<?php echo ($page_title==='Testimonials')?'active':''; ?>">
            <i class="fa-solid fa-star"></i> Testimonials
        </a></li>
        <li style="margin-top:auto;"><a href="/" target="_blank">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> View Website
        </a></li>
    </ul>

    <div class="sidebar-footer">
        <a href="/admin/logout.php">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>
</aside>

<!-- Main -->
<div class="admin-main">
    <div class="admin-topbar">
        <h1><?php echo htmlspecialchars($page_title); ?></h1>
        <div class="topbar-user">
            <div class="avatar"><?php echo strtoupper(substr($admin_name, 0, 1)); ?></div>
            <span><?php echo htmlspecialchars($admin_name); ?></span>
        </div>
    </div>
    <div class="admin-content">
