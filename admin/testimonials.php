<?php
$page_title = 'Testimonials';
require_once __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/includes/header.php';

$success = $error = '';

// Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $conn->prepare("DELETE FROM testimonials WHERE id=?")->execute([$_GET['delete']]);
    $success = 'Testimonial deleted.';
}

// Add
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $conn->prepare("
            INSERT INTO testimonials (property_id, user_name, content, rating, user_image)
            VALUES (?, ?, ?, ?, ?)
        ")->execute([
            intval($_POST['property_id']),
            trim($_POST['user_name']),
            trim($_POST['content']),
            floatval($_POST['rating']),
            trim($_POST['user_image'] ?? '')
        ]);
        $success = 'Testimonial added!';
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

$testimonials = $conn->query("
    SELECT t.*, p.name as prop_name FROM testimonials t
    JOIN properties p ON t.property_id = p.id ORDER BY t.id DESC
")->fetchAll();
$properties = $conn->query("SELECT id, name FROM properties ORDER BY name")->fetchAll();
?>

<?php if ($success): ?><div class="alert alert-success small"><?php echo $success; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger small"><?php echo $error; ?></div><?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-table-card">
            <div class="card-header"><h5>All Testimonials <span class="badge bg-primary ms-2"><?php echo count($testimonials); ?></span></h5></div>
            <table class="admin-table">
                <thead><tr><th>Reviewer</th><th>Property</th><th>Rating</th><th>Review</th><th></th></tr></thead>
                <tbody>
                    <?php foreach ($testimonials as $t): ?>
                    <tr>
                        <td class="fw-semibold small"><?php echo htmlspecialchars($t['user_name']); ?></td>
                        <td class="text-muted small"><?php echo htmlspecialchars($t['prop_name']); ?></td>
                        <td><span class="text-warning">★</span> <?php echo $t['rating']; ?></td>
                        <td class="text-muted small" style="max-width:280px;"><?php echo htmlspecialchars(substr($t['content'],0,80)); ?>...</td>
                        <td>
                            <a href="?delete=<?php echo $t['id']; ?>" class="btn-icon btn-icon-delete" onclick="return confirm('Delete?');" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-form-card">
            <h5 class="fw-bold mb-4">Add Testimonial</h5>
            <form method="POST">
                <div class="mb-3">
                    <label>Property *</label>
                    <select name="property_id" class="form-select" required>
                        <option value="">— Select Property —</option>
                        <?php foreach ($properties as $p): ?>
                            <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Reviewer Name *</label>
                    <input type="text" name="user_name" class="form-control" required placeholder="e.g. Amit Sharma">
                </div>
                <div class="mb-3">
                    <label>Review Text *</label>
                    <textarea name="content" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Rating (1–5)</label>
                    <input type="number" name="rating" class="form-control" min="1" max="5" step="0.1" value="5.0">
                </div>
                <div class="mb-4">
                    <label>Avatar Image URL</label>
                    <input type="url" name="user_image" class="form-control" placeholder="https://i.pravatar.cc/150?img=1">
                </div>
                <button type="submit" class="btn-admin-primary w-100"><i class="fa-solid fa-plus"></i> Add</button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
