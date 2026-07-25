<?php
require_once __DIR__ . '/includes/db_connect.php';

$property_id = isset($_GET['property_id']) ? intval($_GET['property_id']) : 0;
$user_id = $_SESSION['user_id'] ?? 0;

if ($property_id <= 0) {
    header('Location: property_list.php');
    exit;
}

$property = null;
$images = [];
$amenities = [];
$testimonials = [];
$is_liked = false;
$interest_count = 0;

try {
    // 1. Fetch Property Details
    $stmt = $conn->prepare("
        SELECT p.*, c.name as city_name 
        FROM properties p 
        JOIN cities c ON p.city_id = c.id 
        WHERE p.id = :id
    ");
    $stmt->execute(['id' => $property_id]);
    $property = $stmt->fetch();

    if (!$property) {
        header('Location: property_list.php');
        exit;
    }

    // 2. Fetch Images
    $img_stmt = $conn->prepare("SELECT image_url FROM property_images WHERE property_id = :id");
    $img_stmt->execute(['id' => $property_id]);
    $images = $img_stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($images)) {
        $images = ['https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80'];
    }

    // 3. Fetch Amenities
    $amen_stmt = $conn->prepare("
        SELECT a.* FROM amenities a 
        JOIN properties_amenities pa ON a.id = pa.amenity_id 
        WHERE pa.property_id = :id
    ");
    $amen_stmt->execute(['id' => $property_id]);
    $amenities = $amen_stmt->fetchAll();

    // 4. Fetch Testimonials
    $test_stmt = $conn->prepare("SELECT * FROM testimonials WHERE property_id = :id");
    $test_stmt->execute(['id' => $property_id]);
    $testimonials = $test_stmt->fetchAll();

    // 5. Fetch Interest status & count
    $count_stmt = $conn->prepare("SELECT COUNT(*) FROM interested_users_properties WHERE property_id = :id");
    $count_stmt->execute(['id' => $property_id]);
    $interest_count = intval($count_stmt->fetchColumn());

    if ($user_id > 0) {
        $fav_stmt = $conn->prepare("SELECT id FROM interested_users_properties WHERE user_id = :user_id AND property_id = :property_id");
        $fav_stmt->execute(['user_id' => $user_id, 'property_id' => $property_id]);
        $is_liked = (bool) $fav_stmt->fetch();
    }

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

include_once __DIR__ . '/includes/header.php';
?>

<!-- Breadcrumb Header -->
<div class="bg-white border-bottom py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="property_list.php?city=<?php echo urlencode($property['city_name']); ?>" class="text-decoration-none"><?php echo htmlspecialchars($property['city_name']); ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($property['name']); ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">
        <!-- Left Column: Carousel & Details -->
        <div class="col-lg-8">
            <!-- Image Gallery Carousel -->
            <div id="propertyDetailCarousel" class="carousel slide detail-gallery shadow-sm mb-4" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <?php foreach ($images as $index => $img): ?>
                        <button type="button" data-bs-target="#propertyDetailCarousel" data-bs-slide-to="<?php echo $index; ?>" class="<?php echo $index === 0 ? 'active' : ''; ?>" aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>"></button>
                    <?php endforeach; ?>
                </div>
                <div class="carousel-inner rounded-4">
                    <?php foreach ($images as $index => $img): ?>
                        <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                            <img src="<?php echo htmlspecialchars($img); ?>" class="d-block w-100" alt="<?php echo htmlspecialchars($property['name']); ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#propertyDetailCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#propertyDetailCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>

            <!-- Title & Address Header -->
            <div class="bg-white rounded-4 p-4 border mb-4 shadow-sm">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div>
                        <span class="gender-badge position-static d-inline-block mb-2 <?php echo htmlspecialchars($property['gender']); ?>">
                            <?php echo ucfirst(htmlspecialchars($property['gender'])); ?> PG
                        </span>
                        <h2 class="fw-bold mb-2"><?php echo htmlspecialchars($property['name']); ?></h2>
                        <p class="text-muted mb-0">
                            <i class="fa-solid fa-location-dot text-danger me-1"></i>
                            <?php echo htmlspecialchars($property['address']); ?>
                        </p>
                    </div>

                    <!-- Interest Toggle Button -->
                    <div class="text-center">
                        <button class="heart-btn position-static mb-1 mx-auto <?php echo $is_liked ? 'interested' : ''; ?>" data-property-id="<?php echo $property['id']; ?>" style="width: 48px; height: 48px; font-size: 1.5rem;">
                            <i class="<?php echo $is_liked ? 'fa-solid' : 'fa-regular'; ?> fa-heart"></i>
                        </button>
                        <small class="text-muted d-block">
                            <span id="interested-count-<?php echo $property['id']; ?>"><?php echo $interest_count; ?></span> interested
                        </small>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white rounded-4 p-4 border mb-4 shadow-sm">
                <h4 class="fw-bold mb-3">About the Property</h4>
                <p class="text-muted leading-relaxed mb-0">
                    <?php echo nl2br(htmlspecialchars($property['description'])); ?>
                </p>
            </div>

            <!-- Amenities -->
            <div class="bg-white rounded-4 p-4 border mb-4 shadow-sm">
                <h4 class="fw-bold mb-4">Amenities Offered</h4>
                <div class="row g-3">
                    <?php if (!empty($amenities)): ?>
                        <?php foreach ($amenities as $amenity): ?>
                            <div class="col-md-4 col-6">
                                <div class="amenities-icon-box">
                                    <i class="fa-solid <?php echo htmlspecialchars($amenity['icon']); ?>"></i>
                                    <span><?php echo htmlspecialchars($amenity['name']); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0">Standard PG amenities provided.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Customer Testimonials / Reviews -->
            <div class="bg-white rounded-4 p-4 border mb-4 shadow-sm">
                <h4 class="fw-bold mb-4">What Resident Students Say</h4>
                <?php if (!empty($testimonials)): ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($testimonials as $test): ?>
                            <div class="testimonial-card">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <img src="<?php echo htmlspecialchars($test['user_image'] ?? 'https://i.pravatar.cc/150'); ?>" class="testimonial-avatar" alt="<?php echo htmlspecialchars($test['user_name']); ?>">
                                    <div>
                                        <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($test['user_name']); ?></h6>
                                        <div class="text-warning small">
                                            <?php
                                                $r = round($test['rating']);
                                                for ($i = 1; $i <= 5; $i++) {
                                                    echo $i <= $r ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>';
                                                }
                                            ?>
                                            <span class="text-dark ms-1 fw-semibold"><?php echo number_format($test['rating'], 1); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-muted small mb-0 fs-6">"<?php echo htmlspecialchars($test['content']); ?>"</p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">No reviews submitted yet for this property.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right Column: Rent & Rating Metrics Box -->
        <div class="col-lg-4">
            <div class="bg-white rounded-4 p-4 border shadow-sm sticky-top" style="top: 100px;">
                <div class="mb-4">
                    <small class="text-muted text-uppercase fw-bold letter-spacing-1">Rent Starts From</small>
                    <div class="d-flex align-items-baseline gap-1 mt-1">
                        <span class="fs-2 fw-bold text-primary">₹<?php echo number_format($property['rent']); ?></span>
                        <span class="text-muted">/ month</span>
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Property Ratings</h5>

                <!-- Overall Rating -->
                <div class="d-flex align-items-center justify-content-between mb-3 bg-light p-3 rounded-3">
                    <div>
                        <div class="fw-bold">Overall Rating</div>
                        <small class="text-muted">Based on resident reviews</small>
                    </div>
                    <span class="rating-badge fs-5 px-3 py-2">
                        <i class="fa-solid fa-star"></i> <?php echo number_format($property['rating'], 1); ?>
                    </span>
                </div>

                <!-- Cleanliness Rating -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Cleanliness</span>
                        <span><?php echo number_format($property['cleans_rating'], 1); ?> / 5</span>
                    </div>
                    <div class="progress rating-progress-bar">
                        <div class="progress-bar bg-success" style="width: <?php echo ($property['cleans_rating'] / 5) * 100; ?>%"></div>
                    </div>
                </div>

                <!-- Food Rating -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Food Quality</span>
                        <span><?php echo number_format($property['food_rating'], 1); ?> / 5</span>
                    </div>
                    <div class="progress rating-progress-bar">
                        <div class="progress-bar bg-warning" style="width: <?php echo ($property['food_rating'] / 5) * 100; ?>%"></div>
                    </div>
                </div>

                <!-- Safety Rating -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Safety & Security</span>
                        <span><?php echo number_format($property['safety_rating'], 1); ?> / 5</span>
                    </div>
                    <div class="progress rating-progress-bar">
                        <div class="progress-bar bg-primary" style="width: <?php echo ($property['safety_rating'] / 5) * 100; ?>%"></div>
                    </div>
                </div>

                <!-- Pre-Book Now Button -->
                <button class="btn btn-primary-custom w-100 py-3 fw-bold shadow-sm mb-2" id="prebook-trigger-btn"
                    data-property-id="<?php echo $property['id']; ?>"
                    data-property-name="<?php echo htmlspecialchars($property['name']); ?>"
                    data-rent="<?php echo number_format($property['rent']); ?>">
                    <i class="fa-solid fa-calendar-check me-2"></i> Pre-Book Now
                </button>
                <button class="btn btn-outline-custom w-100 py-2 fw-semibold" data-bs-toggle="modal"
                    data-bs-target="<?php echo isset($_SESSION['user_id']) ? '#booking-success-modal' : '#login-modal'; ?>">
                    <i class="fa-solid fa-paper-plane me-2"></i> Book A Visit
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Pre-Book Modal -->
<div class="modal fade" id="prebook-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content rounded-4 overflow-hidden">

      <!-- Modal Header -->
      <div class="modal-header border-0 px-4 pt-4">
        <div>
          <h5 class="modal-title fw-bold mb-0"><i class="fa-solid fa-calendar-check text-primary me-2"></i> Pre-Book Your PG</h5>
          <p class="text-muted small mb-0" id="prebook-modal-subtitle">Secure your spot before it's gone</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Pre-book Form State -->
      <div class="modal-body px-4 pb-4" id="prebook-form-body">

        <!-- Property Summary Banner -->
        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 mb-4" id="prebook-property-banner">
          <div style="width:48px;height:48px;background:#0066ff;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.3rem;flex-shrink:0;">
            <i class="fa-solid fa-building"></i>
          </div>
          <div>
            <div class="fw-bold" id="prebook-prop-name"><?php echo htmlspecialchars($property['name']); ?></div>
            <div class="text-muted small">₹<span id="prebook-prop-rent"><?php echo number_format($property['rent']); ?></span>/month &bull; <?php echo ucfirst($property['gender']); ?> PG</div>
          </div>
        </div>

        <form id="prebook-form">
          <input type="hidden" name="property_id" value="<?php echo $property['id']; ?>">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Move-In Date <span class="text-danger">*</span></label>
              <input type="date" name="move_in_date" id="prebook-date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
              <div class="form-text">Choose your preferred move-in date</div>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Stay Duration <span class="text-danger">*</span></label>
              <select name="duration_months" class="form-select" required>
                <option value="1">1 Month</option>
                <option value="2">2 Months</option>
                <option value="3" selected>3 Months</option>
                <option value="6">6 Months</option>
                <option value="12">12 Months (1 Year)</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small">Special Requests / Message</label>
              <textarea name="message" class="form-control" rows="3" placeholder="Any dietary preferences, room type preference, or special requirements..."></textarea>
            </div>
            <div class="col-12">
              <div class="alert alert-info d-flex gap-2 align-items-start py-2 px-3 small mb-0">
                <i class="fa-solid fa-circle-info mt-1 flex-shrink-0"></i>
                <span>Your contact details (phone &amp; email) will be shared with the PG owner to confirm your booking. No upfront payment required.</span>
              </div>
            </div>
          </div>
        </form>

        <div id="prebook-error" class="alert alert-danger mt-3 d-none"></div>

        <div class="d-flex gap-2 mt-4">
          <button class="btn btn-primary-custom fw-bold px-4 py-2" id="prebook-submit-btn">
            <i class="fa-solid fa-calendar-check me-2"></i> Confirm Pre-Booking
          </button>
          <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>

      <!-- Success State -->
      <div class="modal-body px-4 pb-5 text-center d-none" id="prebook-success-body">
        <div style="width:72px;height:72px;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;color:#16a34a;margin:0 auto 16px;">
          <i class="fa-solid fa-circle-check"></i>
        </div>
        <h4 class="fw-bold mb-2">Pre-Booking Confirmed!</h4>
        <p class="text-muted mb-1">Your spot at <strong id="prebook-success-name"><?php echo htmlspecialchars($property['name']); ?></strong> has been reserved.</p>
        <p class="text-muted small">The property manager will call you on your registered number within 24 hours to confirm details.</p>
        <div class="d-flex gap-2 justify-content-center mt-4">
          <a href="dashboard.php" class="btn btn-primary-custom px-4"><i class="fa-solid fa-gauge me-2"></i>My Bookings</a>
          <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Book A Visit Success Modal (kept for backwards compat) -->
<div class="modal fade" id="booking-success-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4">
      <div class="modal-body">
        <i class="fa-solid fa-circle-check text-success fs-1 mb-3"></i>
        <h4 class="fw-bold mb-2">Visit Scheduled!</h4>
        <p class="text-muted">The property manager will contact you at your registered phone number shortly.</p>
        <button type="button" class="btn btn-primary-custom px-4 mt-2" data-bs-dismiss="modal">Got it</button>
      </div>
    </div>
  </div>
</div>

<script src="js/property_detail.js"></script>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
