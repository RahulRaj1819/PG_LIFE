<?php
require_once __DIR__ . '/includes/db_connect.php';
include_once __DIR__ . '/includes/header.php';

// Fetch Cities from Database
$cities = [];
try {
    $stmt = $conn->query("SELECT * FROM cities ORDER BY id ASC");
    $cities = $stmt->fetchAll();
} catch (Exception $e) {
    // Fallback if query error
}
?>

<!-- Hero Search Section -->
<section class="hero-container">
    <div class="container">
        <h1 class="hero-title">Happiness happens under your roof</h1>
        <p class="hero-subtitle">Find best paying guest accommodations, co-living spaces & hostels across India</p>

        <div class="search-box">
            <form action="property_list.php" method="GET" class="search-input-group">
                <i class="fa-solid fa-location-dot text-primary fs-5 ms-3 me-2"></i>
                <input type="text" name="city" placeholder="Enter city name (e.g. Mumbai, Delhi, Bengaluru)..." required>
                <button type="submit" class="btn btn-primary-custom">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Search
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Major Cities Navigation Section -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-1">Major Cities</h2>
                <p class="text-muted mb-0">Explore properties in top student and tech destinations</p>
            </div>
            <a href="property_list.php" class="btn btn-outline-custom btn-sm fw-semibold">View All Properties</a>
        </div>

        <div class="row g-4">
            <?php if (!empty($cities)): ?>
                <?php foreach ($cities as $city): ?>
                    <div class="col-lg-3 col-md-6">
                        <a href="property_list.php?city=<?php echo urlencode($city['name']); ?>" class="city-card">
                            <img src="<?php echo htmlspecialchars($city['icon_url']); ?>" alt="PG in <?php echo htmlspecialchars($city['name']); ?>">
                            <div class="city-card-overlay">
                                <h3 class="city-card-title"><?php echo htmlspecialchars($city['name']); ?></h3>
                                <small class="text-light opacity-75">Click to explore PGs</small>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-4">
                    <p class="text-muted">No cities configured yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Why Choose PG Life Section -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose PG Life?</h2>
            <p class="text-muted">India's most trusted PG discovery platform — transparent, verified, and broker-free.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Zero Brokerage -->
            <div class="col-lg-4 col-md-6">
                <div class="why-card text-center p-4 rounded-4 border h-100">
                    <div class="why-icon-wrap mb-3" style="background:#fff3e0;">
                        <i class="fa-solid fa-Indian-rupee-sign" style="color:#e65100;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Zero Brokerage</h5>
                    <p class="text-muted small mb-0">Connect directly with PG owners at absolutely no brokerage or hidden charges. What you see is what you pay.</p>
                </div>
            </div>

            <!-- Verified Properties -->
            <div class="col-lg-4 col-md-6">
                <div class="why-card text-center p-4 rounded-4 border h-100">
                    <div class="why-icon-wrap mb-3" style="background:#e8f5e9;">
                        <i class="fa-solid fa-circle-check" style="color:#2e7d32;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Verified Properties</h5>
                    <p class="text-muted small mb-0">Every listing is physically verified with real photos. No fake listings, no surprises — the room you see is the room you get.</p>
                </div>
            </div>

            <!-- No Unwanted Calls -->
            <div class="col-lg-4 col-md-6">
                <div class="why-card text-center p-4 rounded-4 border h-100">
                    <div class="why-icon-wrap mb-3" style="background:#fce4ec;">
                        <i class="fa-solid fa-phone-slash" style="color:#c62828;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">No Unwanted Calls</h5>
                    <p class="text-muted small mb-0">Your contact details are safe with us. Connect only when you choose — no spam calls from brokers or unknown parties.</p>
                </div>
            </div>

            <!-- 24/7 Security -->
            <div class="col-lg-4 col-md-6">
                <div class="why-card text-center p-4 rounded-4 border h-100">
                    <div class="why-icon-wrap mb-3" style="background:#e0f2fe;">
                        <i class="fa-solid fa-shield-halved" style="color:#0277bd;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">24/7 Safety &amp; Security</h5>
                    <p class="text-muted small mb-0">All listed PGs undergo strict background checks with CCTV surveillance, biometric entry, and round-the-clock security guards.</p>
                </div>
            </div>

            <!-- Homely Meals -->
            <div class="col-lg-4 col-md-6">
                <div class="why-card text-center p-4 rounded-4 border h-100">
                    <div class="why-icon-wrap mb-3" style="background:#f3e8ff;">
                        <i class="fa-solid fa-utensils" style="color:#6a1b9a;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Nutritious Home Food</h5>
                    <p class="text-muted small mb-0">Enjoy fresh, hygienic, home-style 3-time meals daily. Customisable menus with veg &amp; non-veg options.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section (Text-Only Cards) -->
<section class="py-5" style="background: #f8fafc;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">What Our Tenants Say</h2>
            <p class="text-muted">Real stories from real people who found their perfect home.</p>
        </div>

        <div class="row g-4">
            <!-- Testimonial 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-text-card p-4 rounded-4 bg-white border h-100">
                    <div class="text-warning mb-3 fs-6">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="testimonial-quote mb-4">&ldquo;The search filters are spot on. I filtered by budget and Wi-Fi and got exactly what I needed near my office. Didn't have to call 10 brokers like I used to. Saved me so much time.&rdquo;</p>
                    <div class="d-flex align-items-center gap-3 mt-auto">
                        <div class="testimonial-avatar-initial" style="background:#ff7043;">V</div>
                        <div>
                            <div class="fw-bold small">Vivek Mishra</div>
                            <div class="text-muted" style="font-size:0.78rem;">Verified Tenant</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-text-card p-4 rounded-4 bg-white border h-100">
                    <div class="text-warning mb-3 fs-6">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="testimonial-quote mb-4">&ldquo;I was shifting cities for my MBA and was worried about finding a safe place. PG Life showed verified listings with real photos. The room I got matched exactly what was shown &mdash; no surprises.&rdquo;</p>
                    <div class="d-flex align-items-center gap-3 mt-auto">
                        <div class="testimonial-avatar-initial" style="background:#fb8c00;">S</div>
                        <div>
                            <div class="fw-bold small">Suraj Verma</div>
                            <div class="text-muted" style="font-size:0.78rem;">Verified Tenant</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-text-card p-4 rounded-4 bg-white border h-100">
                    <div class="text-warning mb-3 fs-6">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <p class="testimonial-quote mb-4">&ldquo;Been using PG Life for 2 years now &mdash; first for myself, then helped 3 of my colleagues find PGs too. The owner contact feature is direct and transparent. Genuinely the best platform out there.&rdquo;</p>
                    <div class="d-flex align-items-center gap-3 mt-auto">
                        <div class="testimonial-avatar-initial" style="background:#43a047;">S</div>
                        <div>
                            <div class="fw-bold small">Sachin Gupta</div>
                            <div class="text-muted" style="font-size:0.78rem;">Verified Tenant</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
