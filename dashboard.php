<?php
require_once __DIR__ . '/includes/db_connect.php';

// Auth Protection
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_info = null;
$favourite_properties = [];
$prebookings = [];

try {
    // 1. Fetch User Profile Info
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute(['id' => $user_id]);
    $user_info = $stmt->fetch();

    // 2. Fetch User's Favourites
    $fav_stmt = $conn->prepare("
        SELECT p.*, c.name as city_name,
               (SELECT image_url FROM property_images WHERE property_id = p.id LIMIT 1) as main_image,
               (SELECT COUNT(*) FROM interested_users_properties WHERE property_id = p.id) as interest_count
        FROM interested_users_properties iup
        JOIN properties p ON iup.property_id = p.id
        JOIN cities c ON p.city_id = c.id
        WHERE iup.user_id = :user_id
        ORDER BY iup.created_at DESC
    ");
    $fav_stmt->execute(['user_id' => $user_id]);
    $favourite_properties = $fav_stmt->fetchAll();

    // 3. Fetch User's Pre-Bookings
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
    $book_stmt = $conn->prepare("
        SELECT pb.*, p.name as property_name, p.address, p.rent, p.gender, c.name as city_name,
               (SELECT image_url FROM property_images WHERE property_id = p.id LIMIT 1) as main_image
        FROM prebookings pb
        JOIN properties p ON pb.property_id = p.id
        JOIN cities c ON p.city_id = c.id
        WHERE pb.user_id = :user_id
        ORDER BY pb.created_at DESC
    ");
    $book_stmt->execute(['user_id' => $user_id]);
    $prebookings = $book_stmt->fetchAll();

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
                <li class="breadcrumb-item active" aria-current="page">My Dashboard</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5" id="dashboard-container">
    <div class="row g-4 mb-5">
        <!-- Profile Card -->
        <div class="col-lg-4">
            <div class="profile-card text-center sticky-top" style="top: 100px;">
                <div class="profile-avatar mx-auto">
                    <?php echo strtoupper(substr($user_info['full_name'] ?? 'U', 0, 1)); ?>
                </div>
                <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user_info['full_name'] ?? ''); ?></h4>
                <p class="text-muted small mb-4"><?php echo htmlspecialchars($user_info['email'] ?? ''); ?></p>

                <div class="text-start bg-light p-3 rounded-3 mb-3 small">
                    <div class="mb-2">
                        <i class="fa-solid fa-phone text-primary me-2"></i>
                        <span class="fw-semibold">Phone:</span> <?php echo htmlspecialchars($user_info['phone'] ?? 'N/A'); ?>
                    </div>
                    <div class="mb-2">
                        <i class="fa-solid fa-graduation-cap text-primary me-2"></i>
                        <span class="fw-semibold">College:</span> <?php echo htmlspecialchars($user_info['college'] ?? 'Not specified'); ?>
                    </div>
                    <div>
                        <i class="fa-solid fa-venus-mars text-primary me-2"></i>
                        <span class="fw-semibold">Gender:</span> <?php echo ucfirst(htmlspecialchars($user_info['gender'] ?? 'N/A')); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Pre-Bookings & Favourites -->
        <div class="col-lg-8">

            <!-- Pre-Bookings Section -->
            <div class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0"><i class="fa-solid fa-calendar-check text-primary me-2"></i>My Pre-Bookings</h3>
                    <span class="badge bg-primary fs-6 rounded-pill"><?php echo count($prebookings); ?> Bookings</span>
                </div>

                <?php if (!empty($prebookings)): ?>
                    <div class="row g-3">
                        <?php foreach ($prebookings as $b): ?>
                            <?php
                                $status_badge = 'bg-warning text-dark';
                                $status_text = 'Pending Confirmation';
                                if ($b['status'] === 'confirmed') {
                                    $status_badge = 'bg-success text-white';
                                    $status_text = 'Confirmed';
                                } elseif ($b['status'] === 'cancelled') {
                                    $status_badge = 'bg-danger text-white';
                                    $status_text = 'Cancelled';
                                }
                                $img_url = $b['main_image'] ?? 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80';
                            ?>
                            <div class="col-12">
                                <div class="bg-white rounded-4 border p-3 shadow-sm d-flex flex-column flex-md-row gap-3 align-items-center">
                                    <img src="<?php echo htmlspecialchars($img_url); ?>" alt="<?php echo htmlspecialchars($b['property_name']); ?>"
                                         style="width: 120px; height: 90px; object-fit: cover;" class="rounded-3 flex-shrink-0">
                                    
                                    <div class="flex-grow-1 w-100">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h5 class="fw-bold mb-0">
                                                <a href="property_detail.php?property_id=<?php echo $b['property_id']; ?>" class="text-dark text-decoration-none">
                                                    <?php echo htmlspecialchars($b['property_name']); ?>
                                                </a>
                                            </h5>
                                            <span class="badge <?php echo $status_badge; ?> px-3 py-2 rounded-pill small fw-bold">
                                                <?php echo $status_text; ?>
                                            </span>
                                        </div>

                                        <p class="text-muted small mb-2">
                                            <i class="fa-solid fa-location-dot text-danger me-1"></i>
                                            <?php echo htmlspecialchars($b['address']); ?>
                                        </p>

                                        <div class="d-flex flex-wrap gap-3 small text-muted">
                                            <div><i class="fa-solid fa-calendar me-1 text-primary"></i> <strong>Move-In:</strong> <?php echo date('d M Y', strtotime($b['move_in_date'])); ?></div>
                                            <div><i class="fa-solid fa-clock me-1 text-primary"></i> <strong>Duration:</strong> <?php echo $b['duration_months']; ?> Months</div>
                                            <div><i class="fa-solid fa-indian-rupee-sign me-1 text-primary"></i> <strong>Rent:</strong> ₹<?php echo number_format($b['rent']); ?>/mo</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 bg-white rounded-4 border p-4">
                        <i class="fa-solid fa-calendar-xmark text-muted fs-2 mb-2"></i>
                        <h6 class="fw-bold mb-1">No Pre-Bookings Yet</h6>
                        <p class="text-muted small mb-2">You haven't pre-booked any PG properties yet.</p>
                        <a href="property_list.php" class="btn btn-outline-primary btn-sm">Explore PGs to Pre-Book</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Favourites Section -->
            <div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0"><i class="fa-solid fa-heart text-danger me-2"></i>My Interested Properties</h3>
                    <span class="badge bg-primary fs-6 rounded-pill"><?php echo count($favourite_properties); ?> Saved</span>
                </div>

                <div class="row g-4" id="favourite-properties-grid">
                    <?php if (!empty($favourite_properties)): ?>
                        <?php foreach ($favourite_properties as $property): ?>
                            <?php
                                $img_url = $property['main_image'] ?? 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80';
                            ?>
                            <div class="col-md-6">
                                <div class="property-card">
                                    <div class="property-img-wrapper">
                                        <img src="<?php echo htmlspecialchars($img_url); ?>" alt="<?php echo htmlspecialchars($property['name']); ?>">
                                        
                                        <span class="gender-badge <?php echo htmlspecialchars($property['gender']); ?>">
                                            <?php echo ucfirst(htmlspecialchars($property['gender'])); ?>
                                        </span>

                                        <!-- Heart AJAX Button (Already Interested) -->
                                        <button class="heart-btn interested" data-property-id="<?php echo $property['id']; ?>" title="Remove from Favourites">
                                            <i class="fa-solid fa-heart"></i>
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
                    <?php endif; ?>
                </div>

                <!-- Empty Favourites State Message -->
                <div id="no-favourites-msg" class="text-center py-5 bg-white rounded-4 border p-4 <?php echo !empty($favourite_properties) ? 'd-none' : ''; ?>">
                    <i class="fa-solid fa-heart-crack text-muted fs-1 mb-3"></i>
                    <h5>No Interested Properties Yet</h5>
                    <p class="text-muted small">You haven't added any PG accommodations to your favourites list. Browse properties and click the heart icon to save them here!</p>
                    <a href="property_list.php" class="btn btn-primary-custom btn-sm mt-2">Explore Properties</a>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
