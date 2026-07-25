<?php
$page_title = 'Cities';
require_once __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/includes/header.php';

$success = $error = '';

// Add city
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_city'])) {
    $name = trim($_POST['city_name'] ?? '');
    $icon_url = trim($_POST['city_icon'] ?? '');
    if ($name && $icon_url) {
        try {
            $conn->prepare("INSERT INTO cities (name, icon_url) VALUES (?, ?)")->execute([$name, $icon_url]);
            $success = "City \"$name\" added!";
        } catch (Exception $e) {
            $error = 'Could not add city: ' . $e->getMessage();
        }
    } else { $error = 'Name and Image URL are required.'; }
}

// Delete city
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $conn->prepare("DELETE FROM cities WHERE id=?")->execute([$_GET['delete']]);
        $success = 'City deleted.';
    } catch (Exception $e) {
        $error = 'Cannot delete city — it has properties associated.';
    }
}

$cities = $conn->query("
    SELECT c.*, (SELECT COUNT(*) FROM properties WHERE city_id = c.id) as prop_count
    FROM cities c ORDER BY c.id ASC
")->fetchAll();
?>

<?php if ($success): ?><div class="alert alert-success small"><?php echo $success; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger small"><?php echo $error; ?></div><?php endif; ?>

<div class="row g-4">
    <!-- Cities Table -->
    <div class="col-lg-8">
        <div class="admin-table-card">
            <div class="card-header"><h5>All Cities <span class="badge bg-primary ms-2"><?php echo count($cities); ?></span></h5></div>
            <table class="admin-table">
                <thead><tr><th>#</th><th>City Name</th><th>Cover Image</th><th>Properties</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($cities as $c): ?>
                    <tr>
                        <td class="text-muted"><?php echo $c['id']; ?></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($c['name']); ?></td>
                        <td>
                            <img src="<?php echo htmlspecialchars($c['icon_url']); ?>" alt="<?php echo $c['name']; ?>" 
                                 style="width:70px;height:45px;object-fit:cover;border-radius:8px;">
                        </td>
                        <td><span class="badge bg-primary"><?php echo $c['prop_count']; ?> PGs</span></td>
                        <td>
                            <a href="?delete=<?php echo $c['id']; ?>" class="btn-icon btn-icon-delete" 
                               onclick="return confirm('Delete <?php echo addslashes($c['name']); ?>?');" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add City Form -->
    <div class="col-lg-4">
        <div class="admin-form-card">
            <h5 class="fw-bold mb-4">Add New City</h5>
            <form method="POST">
                <div class="mb-3">
                    <label>City Name *</label>
                    <input type="text" name="city_name" class="form-control" placeholder="e.g. Kolkata" required>
                </div>
                <div class="mb-4">
                    <label>Cover Image URL *</label>
                    <input type="url" name="city_icon" class="form-control" placeholder="https://images.unsplash.com/..." required>
                    <div class="form-text">Use an Unsplash URL for best results.</div>
                </div>
                <button type="submit" name="add_city" class="btn-admin-primary w-100">
                    <i class="fa-solid fa-plus"></i> Add City
                </button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
