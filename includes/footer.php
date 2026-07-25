<?php
// Shared Footer Component
include_once __DIR__ . '/signup_modal.php';
include_once __DIR__ . '/login_modal.php';
?>

<footer>
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-4">
                <a class="navbar-brand text-white mb-3 d-inline-block" href="index.php">
                    <i class="fa-solid fa-house-chimney-window"></i> PG Life
                </a>
                <p class="text-secondary small">
                    PG Life is India's leading platform to discover comfortable, secure, and affordable Paying Guest accommodations for students and working professionals.
                </p>
            </div>
            <div class="col-lg-2 col-md-4">
                <h6 class="text-white fw-bold mb-3">Major Cities</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="property_list.php?city=Delhi">PG in Delhi</a></li>
                    <li><a href="property_list.php?city=Mumbai">PG in Mumbai</a></li>
                    <li><a href="property_list.php?city=Bengaluru">PG in Bengaluru</a></li>
                    <li><a href="property_list.php?city=Hyderabad">PG in Hyderabad</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4">
                <h6 class="text-white fw-bold mb-3">Popular Categories</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="property_list.php?city=Mumbai&gender=male">PG for Boys in Mumbai</a></li>
                    <li><a href="property_list.php?city=Delhi&gender=female">PG for Girls in Delhi</a></li>
                    <li><a href="property_list.php?city=Bengaluru&gender=unisex">Co-living in Bengaluru</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4">
                <h6 class="text-white fw-bold mb-3">Connect With Us</h6>
                <div class="d-flex gap-3 fs-5 text-secondary">
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                </div>
            </div>
        </div>
        <hr class="border-secondary opacity-25">
        <div class="row pt-2 text-center text-md-start">
            <div class="col-md-6 small text-secondary">
                © <?php echo date('Y'); ?> PG Life. All Rights Reserved. Built with PHP, MySQL & Bootstrap 5.
            </div>
            <div class="col-md-6 text-md-end small text-secondary">
                <a href="#" class="me-3">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<!-- Toast Notifications Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
  <div id="app-toast" class="toast align-items-center text-bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="toast-message">
        Notification message...
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Common App JS -->
<script src="js/common.js"></script>
</body>
</html>
