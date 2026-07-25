<?php
$page_title = 'Users';
require_once __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/includes/header.php';

$users = $conn->query("
    SELECT u.*, 
           (SELECT COUNT(*) FROM interested_users_properties WHERE user_id = u.id) as fav_count
    FROM users u ORDER BY u.id DESC
")->fetchAll();
?>

<div class="admin-table-card">
    <div class="card-header">
        <h5>Registered Users <span class="badge bg-primary ms-2"><?php echo count($users); ?></span></h5>
    </div>
    <div style="overflow-x:auto;">
    <table class="admin-table">
        <thead>
            <tr><th>#</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>College</th><th>Favourites</th><th>Joined</th></tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="8" class="text-center text-muted py-5">No users registered yet.</td></tr>
            <?php else: ?>
            <?php foreach ($users as $u): ?>
            <tr>
                <td class="text-muted"><?php echo $u['id']; ?></td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:34px;height:34px;background:#0066ff;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.9rem;flex-shrink:0;">
                            <?php echo strtoupper(substr($u['full_name'],0,1)); ?>
                        </div>
                        <span class="fw-semibold"><?php echo htmlspecialchars($u['full_name']); ?></span>
                    </div>
                </td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><?php echo htmlspecialchars($u['phone']); ?></td>
                <td><span class="status-badge badge-<?php echo $u['gender']; ?>"><?php echo ucfirst($u['gender']); ?></span></td>
                <td class="text-muted small"><?php echo htmlspecialchars($u['college'] ?? '—'); ?></td>
                <td><span class="badge bg-danger text-white"><?php echo $u['fav_count']; ?></span></td>
                <td class="text-muted small"><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
