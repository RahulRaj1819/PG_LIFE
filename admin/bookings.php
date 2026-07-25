<?php
$page_title = 'Bookings';
require_once __DIR__ . '/../includes/db_connect.php';

// Ensure table exists
$conn->exec("
    CREATE TABLE IF NOT EXISTS prebookings (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        property_id INTEGER NOT NULL,
        move_in_date TEXT NOT NULL,
        duration_months INTEGER NOT NULL DEFAULT 1,
        message TEXT,
        status TEXT NOT NULL DEFAULT 'pending',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
    )
");

$success = $error = '';

// Update booking status
if (isset($_GET['action']) && isset($_GET['id'])) {
    $booking_id = intval($_GET['id']);
    $action     = $_GET['action'];

    if (in_array($action, ['confirm', 'cancel', 'pending', 'delete'])) {
        try {
            if ($action === 'delete') {
                $conn->prepare("DELETE FROM prebookings WHERE id = ?")->execute([$booking_id]);
                $success = "Booking #$booking_id deleted.";
            } else {
                $new_status = ($action === 'confirm') ? 'confirmed' : (($action === 'cancel') ? 'cancelled' : 'pending');
                $conn->prepare("UPDATE prebookings SET status = ? WHERE id = ?")->execute([$new_status, $booking_id]);
                $success = "Booking #$booking_id status updated to " . ucfirst($new_status) . ".";
            }
        } catch (Exception $e) {
            $error = "Failed to update booking: " . $e->getMessage();
        }
    }
}

// Filter
$status_filter = $_GET['status'] ?? '';
$search = trim($_GET['search'] ?? '');

$sql = "
    SELECT pb.*, u.full_name as user_name, u.email as user_email, u.phone as user_phone,
           p.name as property_name, p.rent, c.name as city_name
    FROM prebookings pb
    JOIN users u ON pb.user_id = u.id
    JOIN properties p ON pb.property_id = p.id
    JOIN cities c ON p.city_id = c.id
    WHERE 1=1
";
$params = [];

if ($status_filter) {
    $sql .= " AND pb.status = ?";
    $params[] = $status_filter;
}
if ($search) {
    $sql .= " AND (u.full_name LIKE ? OR u.phone LIKE ? OR p.name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY pb.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- Toolbar -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <form method="GET" class="d-flex gap-2 flex-wrap align-items-center">
        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control form-control-sm" placeholder="Search user or property..." style="width:220px;">
        <select name="status" class="form-select form-select-sm" style="width:160px;">
            <option value="">All Statuses</option>
            <option value="pending" <?php echo $status_filter==='pending'?'selected':''; ?>>Pending</option>
            <option value="confirmed" <?php echo $status_filter==='confirmed'?'selected':''; ?>>Confirmed</option>
            <option value="cancelled" <?php echo $status_filter==='cancelled'?'selected':''; ?>>Cancelled</option>
        </select>
        <button type="submit" class="btn-admin-primary" style="padding:7px 14px;"><i class="fa-solid fa-filter"></i> Filter</button>
        <a href="bookings.php" class="btn btn-outline-secondary btn-sm">Clear</a>
    </form>
</div>

<?php if ($success): ?><div class="alert alert-success small"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger small"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

<div class="admin-table-card">
    <div class="card-header">
        <h5>Pre-Bookings List <span class="badge bg-primary ms-2"><?php echo count($bookings); ?></span></h5>
    </div>
    <div style="overflow-x:auto;">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>User Details</th>
                <th>Property</th>
                <th>Move-In Date</th>
                <th>Duration</th>
                <th>Status</th>
                <th>Booked On</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($bookings)): ?>
                <tr><td colspan="8" class="text-center text-muted py-5">No pre-bookings found.</td></tr>
            <?php else: ?>
            <?php foreach ($bookings as $b): ?>
            <tr>
                <td class="text-muted">#<?php echo $b['id']; ?></td>
                <td>
                    <div class="fw-semibold"><?php echo htmlspecialchars($b['user_name']); ?></div>
                    <div class="text-muted small"><i class="fa-solid fa-phone me-1"></i><?php echo htmlspecialchars($b['user_phone']); ?></div>
                    <div class="text-muted small"><i class="fa-solid fa-envelope me-1"></i><?php echo htmlspecialchars($b['user_email']); ?></div>
                </td>
                <td>
                    <div class="fw-semibold"><?php echo htmlspecialchars($b['property_name']); ?></div>
                    <div class="text-muted small"><?php echo htmlspecialchars($b['city_name']); ?> &bull; ₹<?php echo number_format($b['rent']); ?>/mo</div>
                </td>
                <td><span class="fw-semibold text-primary"><?php echo date('d M Y', strtotime($b['move_in_date'])); ?></span></td>
                <td><?php echo $b['duration_months']; ?> Months</td>
                <td>
                    <?php if ($b['status'] === 'confirmed'): ?>
                        <span class="status-badge badge-active">Confirmed</span>
                    <?php elseif ($b['status'] === 'cancelled'): ?>
                        <span class="status-badge badge-inactive">Cancelled</span>
                    <?php else: ?>
                        <span class="status-badge bg-warning text-dark">Pending</span>
                    <?php endif; ?>
                </td>
                <td class="text-muted small"><?php echo date('d M Y, h:i A', strtotime($b['created_at'])); ?></td>
                <td>
                    <div class="d-flex gap-1">
                        <?php if ($b['status'] !== 'confirmed'): ?>
                            <a href="bookings.php?action=confirm&id=<?php echo $b['id']; ?>" class="btn-icon btn-icon-view" title="Confirm Booking"><i class="fa-solid fa-check"></i></a>
                        <?php endif; ?>
                        <?php if ($b['status'] !== 'cancelled'): ?>
                            <a href="bookings.php?action=cancel&id=<?php echo $b['id']; ?>" class="btn-icon btn-icon-delete" title="Cancel Booking"><i class="fa-solid fa-xmark"></i></a>
                        <?php endif; ?>
                        <a href="bookings.php?action=delete&id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete booking record?');" title="Delete"><i class="fa-solid fa-trash"></i></a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
