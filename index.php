<?php
require_once 'core/dbConfig.php';

if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-6">
      <!-- Welcome Card -->
      <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-5 text-center">
          <div class="mb-4">
            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
              <i class="bi bi-person-circle text-primary" style="font-size: 3rem;"></i>
            </div>
          </div>
          <h3 class="fw-bold mb-2">Hello there, <?= htmlspecialchars($user['username']) ?>!</h3>
          <p class="text-muted mb-4">Welcome back to your dashboard</p>
          
          <?php if ($user['is_admin']): ?>
          <div class="alert alert-success d-inline-flex align-items-center mb-0" role="alert">
            <i class="bi bi-shield-check-fill me-2"></i>
            <span class="fw-semibold">Administrator Access</span>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Navigation Card -->
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom py-3">
          <h5 class="mb-0 fw-semibold"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Navigation</h5>
        </div>
        <div class="card-body p-4">
          <div class="d-grid gap-3">
            <?php if ($user['is_admin']): ?>
            <a href="all_users.php" class="btn btn-lg btn-primary d-flex align-items-center justify-content-between">
              <span><i class="bi bi-people-fill me-2"></i>Manage Users</span>
              <i class="bi bi-arrow-right"></i>
            </a>
            <?php endif; ?>
            
            <button id="logoutBtn" class="btn btn-lg btn-outline-danger d-flex align-items-center justify-content-center">
              <i class="bi bi-box-arrow-right me-2"></i>Logout
            </button>
          </div>
        </div>
      </div>

      <!-- User Info Card -->
      <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-white border-bottom py-3">
          <h6 class="mb-0 fw-semibold"><i class="bi bi-info-circle-fill text-info me-2"></i>Account Information</h6>
        </div>
        <div class="card-body p-4">
          <div class="row g-3">
            <div class="col-6">
              <small class="text-muted d-block mb-1">Username</small>
              <p class="mb-0 fw-semibold"><?= htmlspecialchars($user['username']) ?></p>
            </div>
            <div class="col-6">
              <small class="text-muted d-block mb-1">Account Type</small>
              <p class="mb-0">
                <?php if ($user['is_admin']): ?>
                  <span class="badge bg-success">Administrator</span>
                <?php else: ?>
                  <span class="badge bg-secondary">Standard User</span>
                <?php endif; ?>
              </p>
            </div>
            <?php if (isset($user['firstname']) && isset($user['lastname'])): ?>
            <div class="col-12">
              <small class="text-muted d-block mb-1">Full Name</small>
              <p class="mb-0 fw-semibold"><?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?></p>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.querySelector('#logoutBtn').addEventListener('click', async ()=>{
  await fetch('api/api.php', {method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'logout'})});
  location.href = 'login.php';
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>