<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php'); exit;
}
require_once __DIR__ . '/../includes/db_connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    try {
        $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            header('Location: dashboard.php'); exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } catch (Exception $e) {
        $error = 'Database error. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — PG Life</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="admin-login-page">

<div class="login-box">
    <div class="text-center mb-4">
        <div style="width:60px;height:60px;background:#0066ff;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:1.6rem;color:#fff;">
            <i class="fa-solid fa-house-chimney-window"></i>
        </div>
        <h4 class="fw-bold mb-1">PG Life Admin</h4>
        <p class="text-muted small mb-0">Sign in to the control panel</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger small"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label fw-semibold small">Email Address</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-envelope text-muted"></i></span>
                <input type="email" name="username" class="form-control" placeholder="admin@example.com" required>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold small">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock text-muted"></i></span>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>
        <button type="submit" class="btn w-100 py-2 fw-bold" style="background:#0066ff;color:#fff;border-radius:10px;">
            <i class="fa-solid fa-right-to-bracket me-2"></i> Sign In
        </button>
    </form>



    <div class="text-center mt-3">
        <a href="/" class="text-muted small text-decoration-none">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Website
        </a>
    </div>
</div>

</body>
</html>
