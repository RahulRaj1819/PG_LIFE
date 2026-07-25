<?php
require_once __DIR__ . '/includes/db_connect.php';

$search_city = trim($_GET['city'] ?? '');
$filter_gender = trim($_GET['gender'] ?? 'all');
$user_id = $_SESSION['user_id'] ?? 0;

// Fetch properties
$properties = [];
$city_name_display = 'All Cities';

try {
    $sql = "
        SELECT p.*, c.name as city_name,
               (SELECT image_url FROM property_images WHERE property_id = p.id LIMIT 1) as main_image,
               (SELECT COUNT(*) FROM interested_users_properties WHERE property_id = p.id) as interest_count
        FROM properties p
        JOIN cities c ON p.city_id = c.id
    ";

    $params = [];
    if (!empty($search_city)) {
        // Case-insensitive search on city name
        $sql .= " WHERE LOWER(c.name) LIKE LOWER(:city_search)";
        $params['city_search'] = '%' . strtolower($search_city) . '%';
        $city_name_display = ucfirst($search_city);
    }

    $sql .= " ORDER BY p.rating DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $properties = $stmt->fetchAll();

    // Fetch user's favorited property IDs
    $user_favourites = [];
    if ($user_id > 0) {
        $fav_stmt = $conn->prepare("SELECT property_id FROM interested_users_properties WHERE user_id = :user_id");
        $fav_stmt->execute(['user_id' => $user_id]);
        $user_favourites = $fav_stmt->fetchAll(PDO::FETCH_COLUMN);
    }

} catch (Exception $e) {
    // Handle exception
}

include_once __DIR__ . '/includes/header.php';
?>

<!-- Breadcrumb Header -->
<div class="bg-white border-bottom py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    PG Accommodations in <?php echo htmlspecialchars($city_name_display); ?>
                </li>
            </ol>
        </nav>
    </div>
</div>

<!-- Main Container -->
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                Paying Guests in <?php echo htmlspecialchars($city_name_display); ?>
            </h2>
            <p class="text-muted small mb-0">Found <?php echo count($properties); ?> verified properties</p>
        </div>

        <!-- Sort and Gender Filters Bar -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- Gender Filters -->
            <div class="btn-group btn-group-sm" role="group" aria-label="Gender filter">
                <button type="button" class="btn filter-gender-btn active btn-primary-custom" data-gender="all">All</button>
                <button type="button" class="btn filter-gender-btn btn-outline-secondary" data-gender="male">Boys</button>
                <button type="button" class="btn filter-gender-btn btn-outline-secondary" data-gender="female">Girls</button>
                <button type="button" class="btn filter-gender-btn btn-outline-secondary" data-gender="unisex">Unisex</button>
            </div>

            <!-- Rent / Rating Sorting -->
            <div class="dropdown">
                <button class="btn btn-outline-dark btn-sm dropdown-toggle fw-semibold" type="button" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-arrows-up-down me-1"></i> Sort By
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><button class="dropdown-item small" id="sort-rating-desc"><i class="fa-solid fa-star text-warning me-2"></i>Highest Rated</button></li>
                    <li><button class="dropdown-item small" id="sort-rent-asc"><i class="fa-solid fa-arrow-down-short-wide me-2"></i>Rent: Low to High</button></li>
                    <li><button class="dropdown-item small" id="sort-rent-desc"><i class="fa-solid fa-arrow-up-wide-short me-2"></i>Rent: High to Low</button></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Properties Grid -->
    <div class="row g-4" id="properties-container">
        <?php if (!empty($properties)): ?>
            <?php foreach ($properties as $property): ?>
                <?php
                    $is_liked = in_array($property['id'], $user_favourites);
                    $img_url = $property['main_image'] ?? 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80';
                ?>
                <div class="col-lg-4 col-md-6" 
                     data-rent="<?php echo $property['rent']; ?>" 
                     data-rating="<?php echo $property['rating']; ?>" 
                     data-gender="<?php echo $property['gender']; ?>">
                    <div class="property-card">
                        <div class="property-img-wrapper">
                            <img src="<?php echo htmlspecialchars($img_url); ?>" alt="<?php echo htmlspecialchars($property['name']); ?>">
                            
                            <!-- Gender Badge -->
                            <span class="gender-badge <?php echo htmlspecialchars($property['gender']); ?>">
                                <?php echo ucfirst(htmlspecialchars($property['gender'])); ?>
                            </span>

                            <!-- Heart AJAX Button -->
                            <button class="heart-btn <?php echo $is_liked ? 'interested' : ''; ?>" data-property-id="<?php echo $property['id']; ?>" title="Add to Favourites">
                                <i class="<?php echo $is_liked ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
                            </button>
                        </div>

                        <div class="property-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="rating-badge">
                                    <i class="fa-solid fa-star"></i> <?php echo number_format($property['rating'], 1); ?>
                                </span>
                                <small class="text-muted">
                                    <i class="fa-solid fa-heart text-danger me-1"></i>
                                    <span id="interested-count-<?php echo $property['id']; ?>"><?php echo $property['interest_count']; ?></span> interested
                                </small>
                            </div>

                            <h3 class="property-title"><?php echo htmlspecialchars($property['name']); ?></h3>
                            <p class="property-address">
                                <i class="fa-solid fa-location-dot text-danger me-1"></i>
                                <?php echo htmlspecialchars($property['address']); ?>
                            </p>

                            <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                                <div class="property-price">
                                    ₹<?php echo number_format($property['rent']); ?> <span>/mo</span>
                                </div>
                                <a href="property_detail.php?property_id=<?php echo $property['id']; ?>" class="btn btn-primary-custom btn-sm fw-semibold">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="py-4">
                    <i class="fa-solid fa-building-circle-xmark text-muted fs-1 mb-3"></i>
                    <h4>No properties found</h4>
                    <p class="text-muted">We couldn't find any PGs matching your search query. Try searching another city!</p>
                    <a href="property_list.php" class="btn btn-outline-custom mt-2">View All Properties</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Hidden Empty Container Message -->
    <div id="no-properties-found" class="text-center py-5 d-none">
        <i class="fa-solid fa-filter-circle-xmark text-muted fs-1 mb-3"></i>
        <h4>No properties match selected filters</h4>
        <p class="text-muted">Try changing the gender filter or sorting option above.</p>
    </div>
</div>

<script src="js/property_list.js"></script>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
