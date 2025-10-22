<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['user'])) {
  header('Location: login.php');
  exit;
}

$user = $_SESSION['user'];

if ($user['is_admin'] != 1) {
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
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg custom-navbar" style="background-color:#9B177E;">
  <div class="container-fluid">
    <a class="navbar-brand text-light fw-bold" href="index.php">User Management</a>
    <a class="navbar-brand text-light fw-bold" href="all_users.php">All Users</a>
    <div class="d-flex">
      <span class="text-light me-3">Bonjour! Hello there, <?= htmlspecialchars($user['firstname']); ?>!</span>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="card custom-card p-4" style="background-color:#FFEAD8; color:#2A1458;">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="fw-bold">User List</h4>
      <button class="btn" style="background-color:#E8988A; color:#2A1458;" data-bs-toggle="modal" data-bs-target="#addUserModal">Add User</button>
    </div>
    <input type="text" id="searchInput" class="form-control mb-3" placeholder="Search by username...">
    <table class="table table-striped table-bordered">
      <thead style="background-color:#9B177E; color:#FFEAD8;">
        <tr>
          <th>Username</th>
          <th>Firstname</th>
          <th>Lastname</th>
          <th>Is Admin</th>
          <th>Date Added</th>
        </tr>
      </thead>
      <tbody id="userTableBody"></tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="addUserModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content custom-modal" style="background-color:#FFEAD8; color:#2A1458;">
      <div class="modal-header" style="background-color:#9B177E; color:#FFEAD8;">
        <h5 class="modal-title">Add New User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="addUserForm">
          <input type="text" id="username" class="form-control mb-2" placeholder="Username">
          <input type="text" id="firstname" class="form-control mb-2" placeholder="Firstname">
          <input type="text" id="lastname" class="form-control mb-2" placeholder="Lastname">
          <input type="password" id="password" class="form-control mb-2" placeholder="Password">
          <input type="password" id="confirm_password" class="form-control mb-2" placeholder="Confirm Password">
          <select id="is_admin" class="form-control mb-3">
            <option value="0">Regular User</option>
            <option value="1">Admin</option>
          </select>
          <button type="submit" class="btn w-100" style="background-color:#E8988A; color:#2A1458;">Add User</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', loadUsers);

function loadUsers(query = '') {
  fetch('api.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({action: 'list_users', search: query})
  })
  .then(res => res.json())
  .then(data => {
    const tbody = document.getElementById('userTableBody');
    tbody.innerHTML = '';
    if (data.success && data.users && data.users.length > 0) {
      data.users.forEach(u => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${u.username}</td>
          <td>${u.firstname}</td>
          <td>${u.lastname}</td>
          <td>${u.is_admin == 1 ? 'Yes' : 'No'}</td>
          <td>${u.date_added}</td>
        `;
        tbody.appendChild(tr);
      });
    } else {
      tbody.innerHTML = '<tr><td colspan="5" class="text-center">No users found</td></tr>';
    }
  });
}

document.getElementById('searchInput').addEventListener('input', e => {
  loadUsers(e.target.value);
});

document.getElementById('addUserForm').addEventListener('submit', e => {
  e.preventDefault();
  const data = {
    action: 'add_user',
    username: document.getElementById('username').value.trim(),
    firstname: document.getElementById('firstname').value.trim(),
    lastname: document.getElementById('lastname').value.trim(),
    password: document.getElementById('password').value.trim(),
    confirm_password: document.getElementById('confirm_password').value.trim(),
    is_admin: document.getElementById('is_admin').value
  };

  if (!data.username || !data.firstname || !data.lastname || !data.password || !data.confirm_password) {
    return Swal.fire('Error', 'All fields are required.', 'error');
  }
  if (data.password.length < 8) {
    return Swal.fire('Error', 'Password must be at least 8 characters.', 'error');
  }
  if (data.password !== data.confirm_password) {
    return Swal.fire('Error', 'Passwords do not match.', 'error');
  }

  fetch('api.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(data)
  })
  .then(res => res.json())
  .then(result => {
    if (result.success) {
      Swal.fire('Success', result.message, 'success').then(() => location.reload());
    } else {
      Swal.fire('Error', result.message, 'error');
    }
  });
});
</script>
</body>
</html>
