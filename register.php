<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
<div class="container">
  <div class="row justify-content-center align-items-center min-vh-100 py-5">
    <div class="col-12 col-md-6 col-lg-5 col-xl-4">
      <!-- Register Card -->
      <div class="card shadow-lg border-0">
        <div class="card-body p-5">
          <!-- Logo/Icon Section -->
          <div class="text-center mb-4">
            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
              <i class="bi bi-person-plus-fill text-success" style="font-size: 2.5rem;"></i>
            </div>
            <h3 class="fw-bold mb-2">Create Account</h3>
            <p class="text-muted mb-0">Join us today and get started</p>
          </div>

          <!-- Register Form -->
          <form id="registerForm">
            <div class="mb-3">
              <label class="form-label fw-semibold small text-muted">USERNAME</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                  <i class="bi bi-person text-muted"></i>
                </span>
                <input class="form-control border-start-0 ps-0" name="username" placeholder="Choose a username" required>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-6">
                <label class="form-label fw-semibold small text-muted">FIRST NAME</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-file-person text-muted"></i>
                  </span>
                  <input class="form-control border-start-0 ps-0" name="firstname" placeholder="First name" required>
                </div>
              </div>
              <div class="col-6">
                <label class="form-label fw-semibold small text-muted">LAST NAME</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-file-person text-muted"></i>
                  </span>
                  <input class="form-control border-start-0 ps-0" name="lastname" placeholder="Last name" required>
                </div>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold small text-muted">PASSWORD</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                  <i class="bi bi-lock text-muted"></i>
                </span>
                <input class="form-control border-start-0 ps-0" type="password" name="password" placeholder="Create a password" required>
              </div>
              <small class="text-muted">Must be at least 8 characters</small>
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold small text-muted">CONFIRM PASSWORD</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                  <i class="bi bi-lock-fill text-muted"></i>
                </span>
                <input class="form-control border-start-0 ps-0" type="password" name="confirm" placeholder="Re-enter your password" required>
              </div>
            </div>

            <button class="btn btn-success btn-lg w-100 mb-3" type="submit">
              <i class="bi bi-check-circle me-2"></i>Create Account
            </button>
          </form>

          <!-- Divider -->
          <div class="position-relative my-4">
            <hr class="text-muted">
            <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small">OR</span>
          </div>

          <!-- Login Link -->
          <div class="text-center">
            <p class="text-muted mb-2">Already have an account?</p>
            <a href="login.php" class="btn btn-outline-secondary w-100">
              <i class="bi bi-arrow-left me-2"></i>Back to Login
            </a>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="text-center mt-4">
        <p class="text-muted small mb-0">
          <i class="bi bi-shield-check me-1"></i>Your information is secure
        </p>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelector('#registerForm').addEventListener('submit', async e => {
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target));
  const res = await fetch('api/api.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({action:'register', ...data})
  });
  const json = await res.json();
  if (json.success) Swal.fire('Success', json.message, 'success').then(()=>location.href='login.php');
  else Swal.fire('Error', json.message, 'error');
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>