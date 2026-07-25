<?php
$page_title = 'Properties';
require_once __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/includes/header.php';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $conn->prepare("DELETE FROM properties WHERE id = ?")->execute([$_GET['delete']]);
        $success = 'Property deleted successfully.';
    } catch (Exception $e) {
        $error = 'Could not delete property.';
    }
}

// Fetch all
$city_filter = isset($_GET['city']) ? intval($_GET['city']) : 0;
$gender_filter = $_GET['gender'] ?? '';
$search = trim($_GET['search'] ?? '');

$sql = "SELECT p.*, c.name as city_name FROM properties p JOIN cities c ON p.city_id = c.id WHERE 1=1";
$params = [];
if ($city_filter) { $sql .= " AND p.city_id = ?"; $params[] = $city_filter; }
if ($gender_filter) { $sql .= " AND p.gender = ?"; $params[] = $gender_filter; }
if ($search) { $sql .= " AND (p.name LIKE ? OR p.address LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
$sql .= " ORDER BY p.id DESC";

$properties = $conn->prepare($sql);
$properties->execute($params);
$properties = $properties->fetchAll();
$cities = $conn->query("SELECT * FROM cities ORDER BY name")->fetchAll();
?>

<!-- Toolbar -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <form method="GET" class="d-flex gap-2 flex-wrap align-items-center">
        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" class="form-control form-control-sm" placeholder="Search property..." style="width:200px;">
        <select name="city" class="form-select form-select-sm" style="width:150px;">
            <option value="">All Cities</option>
            <?php foreach ($cities as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo $city_filter==$c['id']?'selected':''; ?>><?php echo $c['name']; ?></option>
            <?php endforeach; ?>
        </select>
        <select name="gender" class="form-select form-select-sm" style="width:130px;">
            <option value="">All Genders</option>
            <option value="male" <?php echo $gender_filter==='male'?'selected':''; ?>>Male</option>
            <option value="female" <?php echo $gender_filter==='female'?'selected':''; ?>>Female</option>
            <option value="unisex" <?php echo $gender_filter==='unisex'?'selected':''; ?>>Unisex</option>
        </select>
        <button type="submit" class="btn-admin-primary" style="padding:7px 14px;"><i class="fa-solid fa-filter"></i> Filter</button>
        <a href="properties.php" class="btn btn-outline-secondary btn-sm">Clear</a>
    </form>
    <a href="add_property.php" class="btn-admin-primary"><i class="fa-solid fa-plus"></i> Add Property</a>
</div>

<?php if (isset($success)): ?><div class="alert alert-success small"><?php echo $success; ?></div><?php endif; ?>
<?php if (isset($error)): ?><div class="alert alert-danger small"><?php echo $error; ?></div><?php endif; ?>

<div class="admin-table-card">
    <div class="card-header">
        <h5>All Properties <span class="badge bg-primary ms-2"><?php echo count($properties); ?></span></h5>
    </div>
    <div style="overflow-x:auto;">
    <table class="admin-table">
        <thead>
            <tr><th>#</th><th>Property Name</th><th>City</th><th>Address</th><th>Gender</th><th>Rent/mo</th><th>Rating</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php if (empty($properties)): ?>
                <tr><td colspan="8" class="text-center text-muted py-5">No properties found.</td></tr>
            <?php else: ?>
            <?php foreach ($properties as $p): ?>
            <tr>
                <td class="text-muted"><?php echo $p['id']; ?></td>
                <td class="fw-semibold"><?php echo htmlspecialchars($p['name']); ?></td>
                <td><?php echo htmlspecialchars($p['city_name']); ?></td>
                <td class="text-muted small" style="max-width:220px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?php echo htmlspecialchars($p['address']); ?></td>
                <td><span class="status-badge badge-<?php echo $p['gender']; ?>"><?php echo ucfirst($p['gender']); ?></span></td>
                <td>₹<?php echo number_format($p['rent']); ?></td>
                <td><span class="text-warning">★</span> <?php echo $p['rating']; ?></td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="/property_detail.php?property_id=<?php echo $p['id']; ?>" target="_blank" class="btn-icon btn-icon-view" title="View"><i class="fa-solid fa-eye"></i></a>
                        <a href="edit_property.php?id=<?php echo $p['id']; ?>" class="btn-icon btn-icon-edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                        <a href="properties.php?delete=<?php echo $p['id']; ?>" class="btn-icon btn-icon-delete" title="Delete" onclick="return confirm('Delete this property?');"><i class="fa-solid fa-trash"></i></a>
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
