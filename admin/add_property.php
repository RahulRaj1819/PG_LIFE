<?php
$page_title = 'Add Property';
require_once __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/includes/header.php';

$cities = $conn->query("SELECT * FROM cities ORDER BY name")->fetchAll();
$amenities = $conn->query("SELECT * FROM amenities ORDER BY name")->fetchAll();

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $city_id     = intval($_POST['city_id'] ?? 0);
    $address     = trim($_POST['address'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $gender      = $_POST['gender'] ?? 'unisex';
    $rent        = intval($_POST['rent'] ?? 0);
    $rating      = floatval($_POST['rating'] ?? 4.0);
    $cleans      = floatval($_POST['cleans_rating'] ?? 4.0);
    $food        = floatval($_POST['food_rating'] ?? 4.0);
    $safety      = floatval($_POST['safety_rating'] ?? 4.0);
    $image_url   = trim($_POST['image_url'] ?? '');
    $selected_amenities = $_POST['amenities'] ?? [];

    if (!$name || !$city_id || !$address || !$description || !$rent) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $stmt = $conn->prepare("
                INSERT INTO properties (city_id, name, address, description, gender, rent, rating, cleans_rating, food_rating, safety_rating)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$city_id, $name, $address, $description, $gender, $rent, $rating, $cleans, $food, $safety]);
            $prop_id = $conn->lastInsertId();

            if ($image_url) {
                $conn->prepare("INSERT INTO property_images (property_id, image_url) VALUES (?, ?)")->execute([$prop_id, $image_url]);
            }

            foreach ($selected_amenities as $aid) {
                $conn->prepare("INSERT INTO properties_amenities (property_id, amenity_id) VALUES (?, ?)")->execute([$prop_id, intval($aid)]);
            }

            $success = "Property \"$name\" added successfully! <a href='/property_detail.php?property_id=$prop_id' target='_blank'>View it →</a>";
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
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
                <input type="text" name="name" class="form-control" placeholder="e.g. Sunrise Premium PG" required>
            </div>
            <div class="col-md-4">
                <label>City *</label>
                <select name="city_id" class="form-select" required>
                    <option value="">— Select City —</option>
                    <?php foreach ($cities as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12">
                <label>Full Address *</label>
                <input type="text" name="address" class="form-control" placeholder="e.g. 14, MG Road, Sector 5, Pune" required>
            </div>

            <div class="col-12">
                <label>Description *</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Describe the PG accommodation in detail..." required></textarea>
            </div>

            <div class="col-md-3">
                <label>Gender *</label>
                <select name="gender" class="form-select">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="unisex" selected>Unisex</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>Monthly Rent (₹) *</label>
                <input type="number" name="rent" class="form-control" placeholder="12000" min="1000" required>
            </div>
            <div class="col-md-3">
                <label>Overall Rating (out of 5)</label>
                <input type="number" name="rating" class="form-control" step="0.1" min="1" max="5" value="4.0">
            </div>
            <div class="col-md-3">
                <label>Property Image URL</label>
                <input type="url" name="image_url" class="form-control" placeholder="https://images.unsplash.com/...">
            </div>

            <div class="col-md-4">
                <label>Cleanliness Rating</label>
                <input type="number" name="cleans_rating" class="form-control" step="0.1" min="1" max="5" value="4.0">
            </div>
            <div class="col-md-4">
                <label>Food Rating</label>
                <input type="number" name="food_rating" class="form-control" step="0.1" min="1" max="5" value="4.0">
            </div>
            <div class="col-md-4">
                <label>Safety Rating</label>
                <input type="number" name="safety_rating" class="form-control" step="0.1" min="1" max="5" value="4.0">
            </div>

            <div class="col-12">
                <label>Amenities</label>
                <div class="row g-2">
                    <?php foreach ($amenities as $a): ?>
                    <div class="col-md-3 col-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="amenities[]" value="<?php echo $a['id']; ?>" id="am_<?php echo $a['id']; ?>">
                            <label class="form-check-label small" for="am_<?php echo $a['id']; ?>">
                                <i class="fa-solid <?php echo $a['icon']; ?> me-1 text-primary"></i> <?php echo $a['name']; ?>
                            </label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-12">
                <button type="submit" class="btn-admin-primary">
                    <i class="fa-solid fa-circle-plus"></i> Add Property
                </button>
                <a href="properties.php" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
