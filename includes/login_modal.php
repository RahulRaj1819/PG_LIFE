<!-- Login Modal -->
<div class="modal fade" id="login-modal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-header-title fw-bold" id="loginModalLabel">
            <i class="fa-solid fa-right-to-bracket me-2 text-primary"></i>Login to PG Life
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="login-alert" class="alert alert-danger d-none" role="alert"></div>

        <form id="login-form" method="POST" action="api/login_submit.php">
          <div class="input-group mb-3">
            <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
            <input type="email" class="form-control" name="email" placeholder="Email Address" required>
          </div>

          <div class="input-group mb-3">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" class="form-control" name="password" placeholder="Password" required>
          </div>

          <button type="submit" class="btn btn-primary-custom w-100 py-2 mt-2">
            Login
          </button>
        </form>
      </div>
      <div class="modal-footer justify-content-center border-0 pb-4">
        <span class="text-muted">Don't have an account? 
            <a href="#" data-bs-toggle="modal" data-bs-target="#signup-modal" data-bs-dismiss="modal" class="fw-bold text-primary">Register Now</a>
        </span>
      </div>
    </div>
  </div>
</div>
