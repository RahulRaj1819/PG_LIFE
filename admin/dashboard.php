<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/includes/header.php';

// Stats
try {
    $total_properties = $conn->query("SELECT COUNT(*) FROM properties")->fetchColumn();
    $total_users      = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $total_cities     = $conn->query("SELECT COUNT(*) FROM cities")->fetchColumn();
    $total_interests  = $conn->query("SELECT COUNT(*) FROM interested_users_properties")->fetchColumn();

    // Ensure prebookings table exists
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
    $total_bookings   = $conn->query("SELECT COUNT(*) FROM prebookings")->fetchColumn();

    // Recent properties
    $recent_props = $conn->query("
        SELECT p.id, p.name, p.rent, p.rating, p.gender, c.name as city_name
        FROM properties p JOIN cities c ON p.city_id = c.id
        ORDER BY p.id DESC LIMIT 5
    ")->fetchAll();

    // Recent bookings
    $recent_bookings = $conn->query("
        SELECT pb.*, u.full_name as user_name, u.phone as user_phone, p.name as property_name
        FROM prebookings pb
        JOIN users u ON pb.user_id = u.id
        JOIN properties p ON pb.property_id = p.id
        ORDER BY pb.id DESC LIMIT 5
    ")->fetchAll();

    // Recent users
    $recent_users = $conn->query("
        SELECT id, full_name, email, gender, created_at FROM users ORDER BY id DESC LIMIT 5
    ")->fetchAll();

    // Top properties by interest
    $top_props = $conn->query("
        SELECT p.name, p.gender, c.name as city_name, COUNT(iup.id) as cnt
        FROM interested_users_properties iup
        JOIN properties p ON iup.property_id = p.id
        JOIN cities c ON p.city_id = c.id
        GROUP BY iup.property_id ORDER BY cnt DESC LIMIT 5
    ")->fetchAll();

} catch (Exception $e) {
    $total_properties = $total_users = $total_cities = $total_interests = $total_bookings = 0;
    $recent_props = $recent_users = $top_props = $recent_bookings = [];
}
?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff; color:#0066ff;"><i class="fa-solid fa-building"></i></div>
            <div>
                <div class="stat-label">Total Properties</div>
                <div class="stat-value"><?php echo $total_properties; ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4; color:#16a34a;"><i class="fa-solid fa-calendar-check"></i></div>
            <div>
                <div class="stat-label">Pre-Bookings</div>
                <div class="stat-value"><?php echo $total_bookings; ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff7ed; color:#d97706;"><i class="fa-solid fa-users"></i></div>
            <div>
                <div class="stat-label">Registered Users</div>
                <div class="stat-value"><?php echo $total_users; ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fdf2f8; color:#be185d;"><i class="fa-solid fa-heart"></i></div>
            <div>
                <div class="stat-label">Total Interests</div>
                <div class="stat-value"><?php echo $total_interests; ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Pre-Bookings -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="admin-table-card">
            <div class="card-header">
                <h5>Recent Pre-Bookings</h5>
                <a href="bookings.php" class="btn-admin-primary" style="font-size:0.82rem; padding:8px 14px;">
                    <i class="fa-solid fa-calendar-check"></i> All Bookings
                </a>
            </div>
            <table class="admin-table">
                <thead><tr><th>#</th><th>User</th><th>Phone</th><th>Property</th><th>Move-In Date</th><th>Status</th></tr></thead>
                <tbody>
                    <?php if (empty($recent_bookings)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No pre-bookings yet</td></tr>
                    <?php else: ?>
                        <?php foreach ($recent_bookings as $b): ?>
                        <tr>
                            <td class="text-muted">#<?php echo $b['id']; ?></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($b['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($b['user_phone']); ?></td>
                            <td><?php echo htmlspecialchars($b['property_name']); ?></td>
                            <td class="text-primary fw-semibold"><?php echo date('d M Y', strtotime($b['move_in_date'])); ?></td>
                            <td>
                                <?php if ($b['status'] === 'confirmed'): ?>
                                    <span class="status-badge badge-active">Confirmed</span>
                                <?php elseif ($b['status'] === 'cancelled'): ?>
                                    <span class="status-badge badge-inactive">Cancelled</span>
                                <?php else: ?>
                                    <span class="status-badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Properties -->
    <div class="col-lg-7">
        <div class="admin-table-card">
            <div class="card-header">
                <h5>Recent Properties</h5>
                <a href="properties.php" class="btn-admin-primary" style="font-size:0.82rem; padding:8px 14px;">
                    <i class="fa-solid fa-list"></i> View All
                </a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th><th>Property Name</th><th>City</th><th>Rent</th><th>Rating</th><th>Gender</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_props as $p): ?>
                    <tr>
                        <td class="text-muted"><?php echo $p['id']; ?></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo htmlspecialchars($p['city_name']); ?></td>
                        <td>₹<?php echo number_format($p['rent']); ?></td>
                        <td><span class="text-warning">★</span> <?php echo $p['rating']; ?></td>
                        <td><span class="status-badge badge-<?php echo $p['gender']; ?>"><?php echo ucfirst($p['gender']); ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Liked Properties -->
    <div class="col-lg-5">
        <div class="admin-table-card">
            <div class="card-header">
                <h5>🏆 Most Interested Properties</h5>
            </div>
            <table class="admin-table">
                <thead><tr><th>Property</th><th>City</th><th>Interests</th></tr></thead>
                <tbody>
                    <?php if (empty($top_props)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-4">No interests yet</td></tr>
                    <?php else: ?>
                        <?php foreach ($top_props as $p): ?>
                        <tr>
                            <td class="fw-semibold"><?php echo htmlspecialchars($p['name']); ?></td>
                            <td><?php echo htmlspecialchars($p['city_name']); ?></td>
                            <td><span class="badge bg-danger text-white"><?php echo $p['cnt']; ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Users -->
<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="admin-table-card">
            <div class="card-header">
                <h5>Recent Registrations</h5>
                <a href="users.php" class="btn-admin-primary" style="font-size:0.82rem; padding:8px 14px;">
                    <i class="fa-solid fa-users"></i> All Users
                </a>
            </div>
            <table class="admin-table">
                <thead><tr><th>#</th><th>Full Name</th><th>Email</th><th>Gender</th><th>Joined</th></tr></thead>
                <tbody>
                    <?php foreach ($recent_users as $u): ?>
                    <tr>
                        <td class="text-muted"><?php echo $u['id']; ?></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($u['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td><span class="status-badge badge-<?php echo $u['gender']; ?>"><?php echo ucfirst($u['gender']); ?></span></td>
                        <td class="text-muted small"><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
