<?php if (isset($_SESSION['user'])) { header('Location: index.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
<div class="container">
  <div class="row justify-content-center align-items-center min-vh-100">
    <div class="col-12 col-md-6 col-lg-5 col-xl-4">

      <!-- Login Card -->
      <div class="card shadow-lg border-0">
        <div class="card-body p-5">
          
          <!-- Logo/Icon Section -->
          <div class="text-center mb-4">
            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
              <i class="bi bi-shield-lock-fill text-primary" style="font-size: 2.5rem;"></i>
            </div>
            <h3 class="fw-bold mb-2">Welcome Back</h3>
            <p class="text-muted mb-0">Sign in to your account</p>
          </div>

          <!-- Login Form -->
          <form id="loginForm">
            <div class="mb-3">
              <label class="form-label fw-semibold small text-muted">USERNAME</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                  <i class="bi bi-person text-muted"></i>
                </span>
                <input class="form-control border-start-0 ps-0" name="username" placeholder="Enter your username" required>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold small text-muted">PASSWORD</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                  <i class="bi bi-lock text-muted"></i>
                </span>
                <input class="form-control border-start-0 ps-0" type="password" name="password" placeholder="Enter your password" required>
              </div>
            </div>

            <button class="btn btn-primary btn-lg w-100 mb-3" type="submit">
              <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>
          </form>

          <!-- Divider -->
          <div class="position-relative my-4">
            <hr class="text-muted">
            <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small">OR</span>
          </div>

          <!-- Register Link -->
          <div class="text-center">
            <p class="text-muted mb-2">Don't have an account?</p>
            <a href="register.php" class="btn btn-outline-primary w-100">
              <i class="bi bi-person-plus me-2"></i>Create Account
            </a>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="text-center mt-4">
        <p class="text-muted small mb-0">
          <i class="bi bi-shield-check me-1"></i>Secure Login
        </p>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelector('#loginForm').addEventListener('submit', async e => {
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target));
  const res = await fetch('api/api.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({action:'login', ...data})
  });
  const json = await res.json();
  if (json.success) location.href = 'index.php';
  else Swal.fire('Error', json.message, 'error');
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>