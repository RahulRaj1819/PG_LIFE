<?php
$page_title = 'Edit Property';
require_once __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) { header('Location: properties.php'); exit; }

$cities = $conn->query("SELECT * FROM cities ORDER BY name")->fetchAll();
$amenities = $conn->query("SELECT * FROM amenities ORDER BY name")->fetchAll();

// Current amenities for this property
$curr_amen = $conn->prepare("SELECT amenity_id FROM properties_amenities WHERE property_id = ?");
$curr_amen->execute([$id]);
$curr_amen_ids = $curr_amen->fetchAll(PDO::FETCH_COLUMN);

// Current image
$curr_img = $conn->prepare("SELECT image_url FROM property_images WHERE property_id = ? LIMIT 1");
$curr_img->execute([$id]);
$curr_img_url = $curr_img->fetchColumn();

$prop = $conn->prepare("SELECT * FROM properties WHERE id = ?");
$prop->execute([$id]);
$prop = $prop->fetch();
if (!$prop) { header('Location: properties.php'); exit; }

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $conn->prepare("
            UPDATE properties SET city_id=?, name=?, address=?, description=?, gender=?,
            rent=?, rating=?, cleans_rating=?, food_rating=?, safety_rating=? WHERE id=?
        ")->execute([
            intval($_POST['city_id']),
            trim($_POST['name']),
            trim($_POST['address']),
            trim($_POST['description']),
            $_POST['gender'],
            intval($_POST['rent']),
            floatval($_POST['rating']),
            floatval($_POST['cleans_rating']),
            floatval($_POST['food_rating']),
            floatval($_POST['safety_rating']),
            $id
        ]);

        // Update image if provided
        if (!empty($_POST['image_url'])) {
            if ($curr_img_url) {
                $conn->prepare("UPDATE property_images SET image_url=? WHERE property_id=? LIMIT 1")->execute([$_POST['image_url'], $id]);
            } else {
                $conn->prepare("INSERT INTO property_images (property_id, image_url) VALUES (?, ?)")->execute([$id, $_POST['image_url']]);
            }
            $curr_img_url = $_POST['image_url'];
        }

        // Update amenities
        $conn->prepare("DELETE FROM properties_amenities WHERE property_id=?")->execute([$id]);
        foreach ($_POST['amenities'] ?? [] as $aid) {
            $conn->prepare("INSERT INTO properties_amenities (property_id, amenity_id) VALUES (?, ?)")->execute([$id, intval($aid)]);
        }
        $curr_amen_ids = $_POST['amenities'] ?? [];

        // Re-fetch updated prop
        $prop = $conn->prepare("SELECT * FROM properties WHERE id=?");
        $prop->execute([$id]);
        $prop = $prop->fetch();

        $success = 'Property updated successfully!';
    } catch (Exception $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}
?>

<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

<div class="admin-form-card">
    <form method="POST">
        <div class="row g-4">
            <div class="col-md-8">
                <label>Property Name *</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($prop['name']); ?>" required>
            </div>
            <div class="col-md-4">
                <label>City *</label>
                <select name="city_id" class="form-select" required>
                    <?php foreach ($cities as $c): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo $c['id']==$prop['city_id']?'selected':''; ?>><?php echo $c['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label>Full Address *</label>
                <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($prop['address']); ?>" required>
            </div>
            <div class="col-12">
                <label>Description *</label>
                <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($prop['description']); ?></textarea>
            </div>
            <div class="col-md-3">
                <label>Gender</label>
                <select name="gender" class="form-select">
                    <?php foreach (['male','female','unisex'] as $g): ?>
                        <option value="<?php echo $g; ?>" <?php echo $prop['gender']===$g?'selected':''; ?>><?php echo ucfirst($g); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>Monthly Rent (₹)</label>
                <input type="number" name="rent" class="form-control" value="<?php echo $prop['rent']; ?>" required>
            </div>
            <div class="col-md-3">
                <label>Overall Rating</label>
                <input type="number" name="rating" class="form-control" step="0.1" min="1" max="5" value="<?php echo $prop['rating']; ?>">
            </div>
            <div class="col-md-3">
                <label>Property Image URL</label>
                <input type="url" name="image_url" class="form-control" value="<?php echo htmlspecialchars($curr_img_url ?? ''); ?>" placeholder="https://...">
            </div>
            <div class="col-md-4">
                <label>Cleanliness Rating</label>
                <input type="number" name="cleans_rating" class="form-control" step="0.1" min="1" max="5" value="<?php echo $prop['cleans_rating']; ?>">
            </div>
            <div class="col-md-4">
                <label>Food Rating</label>
                <input type="number" name="food_rating" class="form-control" step="0.1" min="1" max="5" value="<?php echo $prop['food_rating']; ?>">
            </div>
            <div class="col-md-4">
                <label>Safety Rating</label>
                <input type="number" name="safety_rating" class="form-control" step="0.1" min="1" max="5" value="<?php echo $prop['safety_rating']; ?>">
            </div>
            <div class="col-12">
                <label>Amenities</label>
                <div class="row g-2">
                    <?php foreach ($amenities as $a): ?>
                    <div class="col-md-3 col-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="amenities[]" value="<?php echo $a['id']; ?>" id="am_<?php echo $a['id']; ?>" <?php echo in_array($a['id'], $curr_amen_ids)?'checked':''; ?>>
                            <label class="form-check-label small" for="am_<?php echo $a['id']; ?>">
                                <i class="fa-solid <?php echo $a['icon']; ?> me-1 text-primary"></i> <?php echo $a['name']; ?>
                            </label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn-admin-primary"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                <a href="properties.php" class="btn btn-outline-secondary ms-2">Cancel</a>
                <a href="/property_detail.php?property_id=<?php echo $id; ?>" target="_blank" class="btn btn-outline-success ms-2">
                    <i class="fa-solid fa-eye"></i> View Live
                </a>
            </div>
        </div>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
