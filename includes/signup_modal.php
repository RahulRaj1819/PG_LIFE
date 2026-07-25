<!-- Signup Modal -->
<div class="modal fade" id="signup-modal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-header-title fw-bold" id="signupModalLabel">
            <i class="fa-solid fa-user-plus me-2 text-primary"></i>Signup with PG Life
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="signup-alert" class="alert alert-danger d-none" role="alert"></div>

        <form id="signup-form" method="POST" action="api/signup_submit.php">
          <div class="input-group mb-3">
            <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
            <input type="text" class="form-control" name="full_name" placeholder="Full Name" required>
          </div>

          <div class="input-group mb-3">
            <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
            <input type="text" class="form-control" name="phone" placeholder="Phone Number" maxlength="10" required>
          </div>

          <div class="input-group mb-3">
            <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
            <input type="email" class="form-control" name="email" placeholder="Email Address" required>
          </div>

          <div class="input-group mb-3">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" class="form-control" name="password" placeholder="Password (Min 6 chars)" minlength="6" required>
          </div>

          <div class="input-group mb-3">
            <span class="input-group-text"><i class="fa-solid fa-graduation-cap"></i></span>
            <input type="text" class="form-control" name="college" placeholder="College / University Name">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">I am a:</label>
            <div class="d-flex gap-4">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="male" id="gender-male" checked>
                <label class="form-check-label" for="gender-male">Male</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="female" id="gender-female">
                <label class="form-check-label" for="gender-female">Female</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="other" id="gender-other">
                <label class="form-check-label" for="gender-other">Other</label>
              </div>
            </div>
          </div>

          <button type="submit" class="btn btn-primary-custom w-100 py-2 mt-2">
            Create Account
          </button>
        </form>
      </div>
      <div class="modal-footer justify-content-center border-0 pb-4">
        <span class="text-muted">Already have an account? 
            <a href="#" data-bs-toggle="modal" data-bs-target="#login-modal" data-bs-dismiss="modal" class="fw-bold text-primary">Login</a>
        </span>
      </div>
    </div>
  </div>
</div>
