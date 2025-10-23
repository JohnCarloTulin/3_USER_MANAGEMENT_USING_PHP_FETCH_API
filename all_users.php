<?php
require_once 'core/dbConfig.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
if (!$_SESSION['user']['is_admin']) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
<div class="container-fluid py-4">
  <div class="row justify-content-center">
    <div class="col-12 col-xl-10">
      <!-- Header Card -->
      <div class="card shadow-sm border-0 mb-4">
        <div class="card-body py-3">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
              <h3 class="mb-1 fw-bold text-primary"><i class="bi bi-people-fill me-2"></i>User Management</h3>
              <p class="text-muted mb-0 small">Manage system users and permissions</p>
            </div>
            <div class="d-flex gap-2">
              <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
              <button id="logoutBtn" class="btn btn-danger"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content Card -->
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <!-- Search and Add Section -->
          <div class="row g-3 mb-4">
            <div class="col-md-8">
              <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Search by username, first name, or last name...">
              </div>
            </div>
            <div class="col-md-4 text-md-end">
              <button class="btn btn-primary w-100 w-md-auto" id="addUserBtn">
                <i class="bi bi-person-plus-fill me-1"></i>Add New User
              </button>
            </div>
          </div>

          <!-- Table Section -->
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-primary">
                <tr>
                  <th class="fw-semibold"><i class="bi bi-person me-1"></i>Username</th>
                  <th class="fw-semibold"><i class="bi bi-file-person me-1"></i>First Name</th>
                  <th class="fw-semibold"><i class="bi bi-file-person me-1"></i>Last Name</th>
                  <th class="fw-semibold text-center"><i class="bi bi-shield-check me-1"></i>Admin</th>
                  <th class="fw-semibold"><i class="bi bi-calendar-event me-1"></i>Date Added</th>
                </tr>
              </thead>
              <tbody id="userTableBody">
                <tr>
                  <td colspan="5" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                      <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mt-2 mb-0">Loading users...</p>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="addUserForm" class="modal-content shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-person-plus-fill me-2"></i>Add New User</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3">
          <label class="form-label fw-semibold small text-muted">USERNAME</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input class="form-control" name="username" placeholder="Enter username" required>
          </div>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted">FIRST NAME</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-file-person"></i></span>
              <input class="form-control" name="firstname" placeholder="First name" required>
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold small text-muted">LAST NAME</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-file-person"></i></span>
              <input class="form-control" name="lastname" placeholder="Last name" required>
            </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold small text-muted">PASSWORD</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input class="form-control" type="password" name="password" placeholder="Minimum 8 characters" required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold small text-muted">CONFIRM PASSWORD</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input class="form-control" type="password" name="confirm" placeholder="Re-enter password" required>
          </div>
        </div>
        <div class="alert alert-light border d-flex align-items-center">
          <input class="form-check-input mt-0 me-3" type="checkbox" name="is_admin" id="is_admin">
          <div>
            <label class="form-check-label fw-semibold mb-0" for="is_admin">
              <i class="bi bi-shield-check text-primary me-1"></i>Administrator Privileges
            </label>
            <small class="d-block text-muted">Grant full system access to this user</small>
          </div>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i>Cancel
        </button>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check-circle me-1"></i>Add User
        </button>
      </div>
    </form>
  </div>
</div>

<script type="text/javascript">
const userTableBody = document.querySelector('#userTableBody');
const searchInput = document.querySelector('#searchInput');
const addUserBtn = document.querySelector('#addUserBtn');
const addUserForm = document.querySelector('#addUserForm');

let userModal;

document.addEventListener('DOMContentLoaded', () => {
  const modalEl = document.getElementById('addUserModal');
  userModal = new bootstrap.Modal(modalEl);
  loadUsers();

  searchInput.addEventListener('input', () => loadUsers(searchInput.value));

  addUserBtn.addEventListener('click', () => {
    addUserForm.reset();
    userModal.show();
  });

  addUserForm.addEventListener('submit', async e => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(addUserForm));
    data.is_admin = data.is_admin ? 1 : 0;

    // Validation
    if (!data.username || !data.firstname || !data.lastname || !data.password || !data.confirm) {
      Swal.fire('Error', 'All fields are required', 'error');
      return;
    }
    if (data.password.length < 8) {
      Swal.fire('Error', 'Password must be at least 8 characters', 'error');
      return;
    }
    if (data.password !== data.confirm) {
      Swal.fire('Error', 'Passwords do not match', 'error');
      return;
    }

    const res = await fetch('api/api.php', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({ action: 'add_user', ...data })
    });
    const json = await res.json();

    if (json.success) {
      Swal.fire('Success', 'User added successfully', 'success');
      userModal.hide();
      loadUsers();
    } else {
      Swal.fire('Error', json.message || 'Failed to add user', 'error');
    }
  });

  document.querySelector('#logoutBtn').addEventListener('click', async () => {
    await fetch('api/api.php', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({action:'logout'})
    });
    location.href = 'login.php';
  });
});

async function loadUsers(search = '') {
  const res = await fetch('api/api.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({ action: 'get_users', search })
  });
  const json = await res.json();
  if (json.success && json.data.length > 0) {
    userTableBody.innerHTML = json.data.map(u => `
      <tr>
        <td><span class="fw-medium text-dark">${u.username}</span></td>
        <td>${u.firstname}</td>
        <td>${u.lastname}</td>
        <td class="text-center">
          ${u.is_admin ? '<span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Yes</span>' : '<span class="badge bg-secondary">No</span>'}
        </td>
        <td><small class="text-muted">${u.date_added}</small></td>
      </tr>
    `).join('');
  } else {
    userTableBody.innerHTML = `
      <tr>
        <td colspan="5" class="text-center py-5">
          <i class="bi bi-inbox display-4 text-muted d-block mb-2"></i>
          <p class="text-muted mb-0">No users found</p>
        </td>
      </tr>
    `;
  }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>